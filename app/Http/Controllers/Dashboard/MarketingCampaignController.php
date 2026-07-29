<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\MarketingCampaign;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class MarketingCampaignController extends Controller
{
        public static function middleware(): array
        {
            return [
                new Middleware('can:' . Permission::VIEW_MARKETING_CAMPAIGNS->value, only: ['index', 'show']),
                new Middleware('can:' . Permission::CREATE_MARKETING_CAMPAIGNS->value, only: ['create', 'store']),
                new Middleware('can:' . Permission::EDIT_MARKETING_CAMPAIGNS->value, only: ['edit', 'update']),
                new Middleware('can:' . Permission::DELETE_MARKETING_CAMPAIGNS->value, only: ['destroy']),
            ];
        }

    public function index(Request $request)
    {
        $currentLocale = app()->getLocale();
        $languagesToFetch = array_unique([$currentLocale, 'ar']);

        // ✅ 1. Eager Loading محسن لمنع N+1 Queries
        $query = MarketingCampaign::with([
                'course.translations' => fn($q) => $q->whereIn('language', $languagesToFetch),
                'branch.translations' => fn($q) => $q->whereIn('language', $languagesToFetch),
            ])
            // ✅ 2. حساب مجموع المصروفات وعدد المصروفات في استعلام واحد (بدون حلقات)
            ->withSum('expenses as total_spent', 'amount')
            ->withCount('expenses as expenses_count');

        // تطبيق الفلاتر
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name', 'like', "%{$search}%");
        }

        $campaigns = $query->latest('start_date')->paginate(15)->withQueryString();

        return view('dashboard.marketing-campaigns.index', compact('campaigns'));
    }


    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.marketing-campaigns.create', compact('courses', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'branch_id' => 'nullable|exists:branches,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'required|numeric|min:0',
            'status' => 'in:draft,active,completed,cancelled',
        ]);

        $validated['created_by'] = auth()->id();

        MarketingCampaign::create($validated);

        return redirect()->route('dashboard.marketing-campaigns.index')
            ->with('success', 'تم إنشاء الحملة التسويقية بنجاح');
    }

    // public function show(MarketingCampaign $marketingCampaign)
    // {
    //     $marketingCampaign->load(['course', 'branch', 'expenses' => fn($q) => $q->latest()]);

    //     $stats = [
    //         'total_spent' => $marketingCampaign->expenses()->sum('amount'),
    //         'remaining_budget' => max(0, $marketingCampaign->budget - $marketingCampaign->expenses()->sum('amount')),
    //         'students_count' => $marketingCampaign->students()->count(),
    //         'revenue' => \App\Models\Payment::whereHas('groupMember.student', fn($q) => 
    //             $q->where('campaign_id', $marketingCampaign->id)
    //         )->sum('amount'),
    //     ];

    //     $stats['roi_percentage'] = $stats['total_spent'] > 0 
    //         ? round((($stats['revenue'] - $stats['total_spent']) / $stats['total_spent']) * 100, 2) 
    //         : 0;

    //     return view('dashboard.marketing-campaigns.show', compact('marketingCampaign', 'stats'));
    // }

   
       public function show(MarketingCampaign $marketingCampaign)
    {
        $currentLocale = app()->getLocale();
        $languagesToFetch = array_unique([$currentLocale, 'ar']);

        // ✅ 1. تحميل العلاقات مع الترجمات، والمصروفات مرتبة بالأحدث
        $marketingCampaign->load([
            'course.translations' => fn($q) => $q->whereIn('language', $languagesToFetch),
            'branch.translations' => fn($q) => $q->whereIn('language', $languagesToFetch),
            'expenses' => fn($q) => $q->latest('expense_date'),
        ]);

        // ✅ 2. حساب الإحصائيات بكفاءة (بدون استعلامات مكررة)
        // نستخدم الـ Collection المحملة بالفعل لحساب المجموع لتجنب Query جديد
        $totalSpent = $marketingCampaign->expenses->sum('amount');
        
        $revenue = \App\Models\Payment::whereHas('groupMember.student', fn($q) => 
            $q->where('campaign_id', $marketingCampaign->id)
        )->sum('amount');

        $studentsCount = $marketingCampaign->students()->count();

        $stats = [
            'total_spent' => $totalSpent,
            'remaining_budget' => max(0, $marketingCampaign->budget - $totalSpent),
            'students_count' => $studentsCount,
            'revenue' => $revenue,
            'roi_percentage' => $totalSpent > 0 ? round((($revenue - $totalSpent) / $totalSpent) * 100, 2) : 0,
        ];

        return view('dashboard.marketing-campaigns.show', compact('marketingCampaign', 'stats'));
    }
    public function edit(MarketingCampaign $marketingCampaign)
    {
        $courses = Course::where('is_active', true)->get();
        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.marketing-campaigns.edit', compact('marketingCampaign', 'courses', 'branches'));
    }

    public function update(Request $request, MarketingCampaign $marketingCampaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'branch_id' => 'nullable|exists:branches,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'required|numeric|min:0',
            'status' => 'in:draft,active,completed,cancelled',
        ]);

        $marketingCampaign->update($validated);

        return redirect()->route('dashboard.marketing-campaigns.show', $marketingCampaign)
            ->with('success', 'تم تحديث الحملة بنجاح');
    }

    public function destroy(MarketingCampaign $marketingCampaign)
    {
        if ($marketingCampaign->expenses()->exists()) {
            return back()->with('error', 'لا يمكن حذف حملة لها مصروفات مرتبطة');
        }

        $marketingCampaign->delete();

        return redirect()->route('dashboard.marketing-campaigns.index')
            ->with('success', 'تم حذف الحملة بنجاح');
    }
}
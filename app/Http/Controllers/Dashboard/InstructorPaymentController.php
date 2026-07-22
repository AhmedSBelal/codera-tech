<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InstructorPayment;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class InstructorPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = InstructorPayment::with(['group.course', 'instructor', 'branch']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('instructor', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => $payments->total(),
            'pending_amount' => InstructorPayment::where('status', 'pending')->sum('amount'),
            'paid_amount' => InstructorPayment::where('status', 'paid')->sum('amount'),
        ];

        return view('dashboard.instructor-payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $groups = Group::with(['course', 'instructor', 'branch'])
            ->whereIn('status', ['active', 'planned'])
            ->whereNotNull('assigned_instructor_id')
            ->get();

        return view('dashboard.instructor-payments.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $group = Group::findOrFail($validated['group_id']);

        InstructorPayment::create([
            'group_id' => $group->id,
            'instructor_id' => $group->assigned_instructor_id,
            'branch_id' => $group->branch_id,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'] ?? null,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard.instructor-payments.index')
            ->with('success', 'تم إنشاء طلب الدفع بنجاح');
    }

    public function approve(InstructorPayment $instructorPayment)
    {
        if ($instructorPayment->status !== 'pending') {
            return back()->with('error', 'يمكن اعتماد المدفوعات المعلقة فقط');
        }

        $instructorPayment->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'تم اعتماد الدفع بنجاح');
    }

    public function pay(InstructorPayment $instructorPayment)
    {
        if ($instructorPayment->status !== 'approved') {
            return back()->with('error', 'يجب اعتماد الدفع أولاً');
        }

        $instructorPayment->update([
            'status' => 'paid',
            'paid_by' => auth()->id(),
        ]);

        return back()->with('success', 'تم تسجيل الدفع بنجاح');
    }

    public function destroy(InstructorPayment $instructorPayment)
    {
        if ($instructorPayment->status === 'paid') {
            return back()->with('error', 'لا يمكن حذف دفعة تم تنفيذها');
        }

        $instructorPayment->delete();

        return redirect()->route('dashboard.instructor-payments.index')
            ->with('success', 'تم حذف طلب الدفع بنجاح');
    }
}
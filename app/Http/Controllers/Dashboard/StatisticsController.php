<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Lead;
use App\Models\LectureAttendance;
use App\Models\Payment;
use App\Models\Student;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * NOTE / افتراضات لازم تتأكد منها:
 * 1) لازم يكون فيه علاقات (relations) في الموديلات:
 *    - Group::members()      -> hasMany(GroupMember::class)
 *    - Course::groups()      -> hasMany(Group::class)
 *    - Branch::groups()      -> hasMany(Group::class)
 *    - Branch::students()    -> belongsToMany(Student::class) (زي branch_student)
 * 2) "أكتر كورس بيكسب" اتحسب من مجموع group_members.total_paid
 *    (يعني الفلوس اللي اتحصلت فعليًا، مش total_cost المتوقع).
 *    لو انت عايزها بناءً على total_cost (المتوقع/المتفق عليه) بدل total_paid قولّي أغيرها.
 * 3) "متوسط عدد الجروبات في الشهر" = إجمالي الجروبات ÷ عدد الشهور من أول جروب لحد النهارده.
 * 4) القيم زي status / source عشان مش عارف كل الـ enum values بتاعتك،
 *    عملتها group by ديناميكي (بياخد أي قيمة موجودة فعليًا في الداتا) بدل ما اكتبها يدوي.
 */
class StatisticsController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_DASHBOARD->value), 403);

        return view('dashboard.index', [
            'groups'     => $this->groupsStats(),
            'courses'    => $this->coursesStats(),
            'students'   => $this->studentsStats(),
            'leads'      => $this->leadsStats(),
            'financial'  => $this->financialStats(),
            'attendance' => $this->attendanceStats(),
            'branches'   => $this->branchesStats(),
            'staff'      => $this->staffStats(),
        ]);
    }

    private function groupsStats(): array
    {
        $total = Group::count();

        $byDeliveryMode = Group::select('delivery_mode', DB::raw('count(*) as total'))
            ->groupBy('delivery_mode')
            ->pluck('total', 'delivery_mode');

        $byStatus = Group::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $firstGroupDate = Group::min('start_date');
        $monthsSinceStart = $firstGroupDate
            ? max(1, Carbon::parse($firstGroupDate)->diffInMonths(now()) + 1)
            : 1;
        $avgGroupsPerMonth = round($total / $monthsSinceStart, 1);

        $groupsWithActiveMembers = Group::withCount(['members' => function ($q) {
            $q->where('status', \App\Enums\GroupMemberStatus::Active->value);
        }])->get();

        $avgMembersPerGroup = $total > 0
            ? round($groupsWithActiveMembers->avg('members_count'), 1)
            : 0;

        $biggestGroup = $groupsWithActiveMembers->sortByDesc('members_count')->first();

        $capacityUtilization = $groupsWithActiveMembers->isEmpty()
            ? 0
            : round(
                $groupsWithActiveMembers->avg(fn ($g) => $g->capacity > 0
                    ? ($g->members_count / $g->capacity) * 100
                    : 0),
                1
            );

        $groupsPerMonth = Group::selectRaw("DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->pluck('total', 'month');

        return [
            'total'                 => $total,
            'online'                => (int) $byDeliveryMode->get('online', 0),
            'offline'               => (int) $byDeliveryMode->get('offline', 0),
            'hybrid'                => (int) $byDeliveryMode->get('hybrid', 0),
            'by_status'             => $byStatus,
            'avg_per_month'         => $avgGroupsPerMonth,
            'avg_members_per_group' => $avgMembersPerGroup,
            'biggest_group'         => $biggestGroup,
            'capacity_utilization'  => $capacityUtilization,
            'per_month_trend'       => $groupsPerMonth,
        ];
    }

    private function coursesStats(): array
    {
        $topEarning = Course::select('courses.id', 'courses.slug')
            ->join('groups', 'groups.course_id', '=', 'courses.id')
            ->join('group_members', 'group_members.group_id', '=', 'groups.id')
            ->selectRaw('SUM(group_members.total_paid) as revenue')
            ->groupBy('courses.id', 'courses.slug')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        $mostPopular = Course::select('courses.id', 'courses.slug')
            ->join('groups', 'groups.course_id', '=', 'courses.id')
            ->join('group_members', 'group_members.group_id', '=', 'groups.id')
            ->selectRaw('COUNT(group_members.id) as students_count')
            ->groupBy('courses.id', 'courses.slug')
            ->orderByDesc('students_count')
            ->take(5)
            ->get();

        return [
            'top_earning'   => $topEarning,
            'most_popular'  => $mostPopular,
            'total'         => Course::count(),
            'active'        => Course::where('is_active', true)->count(),
        ];
    }

    private function studentsStats(): array
    {
        $total = Student::count();
        $active = Student::where('is_active', true)->count();

        $ages = StudentProfile::whereNotNull('age')->pluck('age');
        $avgAge = $ages->avg();

        $ageBuckets = [
            'اقل من 18'  => $ages->filter(fn ($a) => $a < 18)->count(),
            '18 - 24'    => $ages->filter(fn ($a) => $a >= 18 && $a <= 24)->count(),
            '25 - 34'    => $ages->filter(fn ($a) => $a >= 25 && $a <= 34)->count(),
            '35 فأكثر'   => $ages->filter(fn ($a) => $a >= 35)->count(),
        ];

        $newPerMonth = Student::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->pluck('total', 'month');

        return [
            'total'        => $total,
            'active'       => $active,
            'avg_age'      => round($avgAge ?? 0, 1),
            'age_buckets'  => $ageBuckets,
            'new_per_month'=> $newPerMonth,
        ];
    }

    private function leadsStats(): array
    {
        $total = Lead::count();

        $byStatus = Lead::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $bySource = Lead::select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->pluck('total', 'source');

        $converted = Student::whereNotNull('lead_id')->count();
        $conversionRate = $total > 0 ? round(($converted / $total) * 100, 1) : 0;

        return [
            'total'            => $total,
            'by_status'        => $byStatus,
            'by_source'        => $bySource,
            'converted'        => $converted,
            'conversion_rate'  => $conversionRate,
        ];
    }

    private function financialStats(): array
    {
        $totalRevenue = (float) Payment::sum('amount');

        $revenueThisMonth = (float) Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $monthlyTrend = Payment::selectRaw("DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->pluck('total', 'month');

        $outstanding = (float) Installment::where('remaining_amount', '>', 0)->sum('remaining_amount');

        $overdueCount = Installment::where('remaining_amount', '>', 0)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now())
            ->count();

        return [
            'total_revenue'        => $totalRevenue,
            'revenue_this_month'   => $revenueThisMonth,
            'monthly_trend'        => $monthlyTrend,
            'outstanding'          => $outstanding,
            'overdue_installments' => $overdueCount,
        ];
    }

    private function attendanceStats(): array
    {
        $total = LectureAttendance::count();
        $present = LectureAttendance::where('status', 'present')->count();
        $late = LectureAttendance::where('status', 'late')->count();
        $absent = LectureAttendance::where('status', 'absent')->count();

        $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0;

        return [
            'total_records'   => $total,
            'present'         => $present,
            'late'            => $late,
            'absent'          => $absent,
            'attendance_rate' => $rate,
        ];
    }

    private function branchesStats(): array
    {
        return Branch::withCount('groups')
            ->get()
            ->map(fn ($b) => [
                'slug'         => $b->slug,
                'groups_count' => $b->groups_count,
            ])
            ->toArray();
    }

    private function staffStats(): array
    {
        // عدد المستخدمين اللي عندهم دور تدريسي (اختياري - غيّرها حسب الـ roles بتاعتك)
        return [
            'total_users'      => User::count(),
            'active_users'     => User::where('is_active', true)->count(),
            'instructors'      => Group::whereNotNull('assigned_instructor_id')
                ->distinct('assigned_instructor_id')
                ->count('assigned_instructor_id'),
        ];
    }
}
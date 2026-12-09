<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\TransactionDirection;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Enums\WalletDepositMethod;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\StudentAccountTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WalletReportController extends Controller
{
    /**
     * عرض تقرير المعاملات المالية للطلاب
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'student_id' => 'nullable|integer|exists:students,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'created_by' => 'nullable|integer|exists:users,id',
            'transaction_type' => ['nullable', Rule::in(array_column(TransactionType::cases(), 'value'))],
            'direction' => ['nullable', Rule::in(array_column(TransactionDirection::cases(), 'value'))],
            'status' => ['nullable', Rule::in(array_column(TransactionStatus::cases(), 'value'))],
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'per_page' => 'nullable|integer|min:10|max:100',
        ]);

        $query = StudentAccountTransaction::with([
            'account.student',
            'creator',
            'payments.installment.groupMember.group',
        ]);

        // ───── البحث الشامل ─────
        if (!empty($validated['search'])) {
            $term = trim($validated['search']);
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term) . '%';

            $query->where(function ($q) use ($like, $term) {
                $q->whereHas('account.student', function ($s) use ($like) {
                    $s->where('name', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('email', 'like', $like);
                })
                    ->orWhereHas('account.student.profile', fn($p) => $p->where('guardian_phone', 'like', $like))
                    ->orWhere('reference_number', 'like', $like)
                    ->orWhere('notes', 'like', $like)
                    ->orWhere('payment_method', 'like', $like)
                    ->orWhereHas('payments.installment.groupMember.group', fn($g) => $g->where('code', 'like', $like))
                    ->orWhereHas('creator', fn($u) => $u->where('name', 'like', $like));

                if (ctype_digit($term)) {
                    $q->orWhere('id', (int) $term);
                }
            });
        }

        // ───── فلتر الطالب ─────
        if (!empty($validated['student_id'])) {
            $query->whereHas('account', fn($q) => $q->where('student_id', $validated['student_id']));
        }

        // ───── فلتر الكورس (عبر القسط المسدد ← الجروب ← الكورس) ─────
        if (!empty($validated['course_id'])) {
            $query->whereHas(
                'payments.installment.groupMember.group',
                fn($g) => $g->where('course_id', $validated['course_id'])
            );
        }

        // ───── فلتر "أنشأها" ─────
        if (!empty($validated['created_by'])) {
            $query->where('created_by', $validated['created_by']);
        }

        // ───── باقي الفلاتر ─────
        if (!empty($validated['transaction_type'])) {
            $query->where('type', TransactionType::from($validated['transaction_type']));
        }
        if (!empty($validated['direction'])) {
            $query->where('direction', TransactionDirection::from($validated['direction']));
        }
        if (!empty($validated['status'])) {
            $query->where('status', TransactionStatus::from($validated['status']));
        }
        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }
        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $perPage = (int) $request->get('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;

        $transactions = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        // ───── الإحصائيات ─────
        $base = StudentAccountTransaction::where('status', 'posted')->where('type', '!=', 'reversal');

        $stats = [
            'total_credit' => (clone $base)->where('direction', 'credit')->sum('amount'),
            'total_debit' => (clone $base)->where('direction', 'debit')->sum('amount'),
            'count' => (clone $base)->count(),
        ];

        $stats['wallets_balance'] = StudentAccount::sum('balance');
        $stats['wallets_with_funds'] = StudentAccount::where('balance', '>', 0)->count();

        $allPosted = StudentAccountTransaction::where('status', '!=', 'pending');
        $net = (clone $allPosted)->where('direction', 'credit')->sum('amount')
            - (clone $allPosted)->where('direction', 'debit')->sum('amount');
        $stats['balance_mismatch'] = abs($net - $stats['wallets_balance']) >= 0.01;

        // ───── بيانات الفلاتر ─────
        $students = Student::orderBy('name')->get();

        $courses = Course::where('is_active', true)->orderBy('slug')->get();

        // المستخدمين اللي عملوا حركات فعلًا (مش كل اليوزرز)
        $creators = User::whereIn('id', StudentAccountTransaction::whereNotNull('created_by')->select('created_by')->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);

        $transactionTypes = TransactionType::cases();
        $transactionDirections = TransactionDirection::cases();
        $transactionStatuses = TransactionStatus::cases();

        return view('dashboard.reports.wallet.index', compact(
            'transactions',
            'students',
            'courses',
            'creators',
            'stats',
            'validated',
            'transactionTypes',
            'transactionDirections',
            'transactionStatuses',
        ));
    }

    /**
     * تنفيذ إيداع سريع في محفظة طالب
     */
    public function quickDeposit(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'payment_method' => ['required', Rule::in(array_column(WalletDepositMethod::cases(), 'value'))],
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'receipt_image' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $receiptPath = null;

        try {
            DB::beginTransaction();

            $student = Student::findOrFail($validated['student_id']);
            $account = $student->account()->firstOrCreate([], ['balance' => 0]);

            // رفع صورة الإيصال لو موجودة
            if ($request->hasFile('receipt_image')) {
                $receiptPath = $request->file('receipt_image')->store('receipts/wallet', 'public');
            }

            // تنفيذ الإيداع
            $account->credit((float) $validated['amount'], [
                'type' => TransactionType::Deposit->value,
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['transaction_id'] ?? null,
                'receipt_image' => $receiptPath,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.reports.wallet.deposit_success'),
                'new_balance' => $account->fresh()->balance,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            // مسح الإيصال لو الإيداع فشل عشان ميفضلش يتيم على الديسك
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }

            Log::error('Quick deposit failed', [
                'student_id' => $validated['student_id'] ?? null,
                'amount' => $validated['amount'] ?? null,
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('dashboard.reports.wallet.deposit_failed'),
            ], 500);
        }
    }
}
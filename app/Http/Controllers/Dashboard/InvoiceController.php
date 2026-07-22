<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\GroupMember;
use App\Models\Installment;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with([
            'groupMember.student',
            'groupMember.group.course',
            'groupMember.group.branch',
            'installment',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('groupMember.student', fn($q2) => 
                      $q2->where('name', 'like', "%{$search}%")
                  );
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('issued_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('issued_at', '<=', $request->date_to);
        }

        $invoices = $query->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => $invoices->total(),
            'pending' => Invoice::where('status', 'pending')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'overdue' => Invoice::where('status', 'overdue')->count(),
            'total_amount' => Invoice::sum('total_amount'),
            'paid_amount' => Invoice::sum('paid_amount'),
            'remaining_amount' => Invoice::sum('remaining_amount'),
        ];

        return view('dashboard.invoices.index', compact('invoices', 'stats'));
    }

    public function create(Request $request)
    {
        $groupMembers = GroupMember::with(['student', 'group.course', 'group.branch'])
            ->where('status', 'active')
            ->get();

        $selectedMember = $request->has('group_member_id') 
            ? GroupMember::with(['student', 'group.course'])->find($request->group_member_id) 
            : null;

        return view('dashboard.invoices.create', compact('groupMembers', 'selectedMember'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_member_id' => 'required|exists:group_members,id',
            'installment_id' => 'nullable|exists:installments,id',
            'subtotal' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'language' => 'in:ar,en',
        ]);

        // التحقق من أن القسط يخص العضو
        if ($validated['installment_id'] ?? false) {
            $installment = Installment::where('id', $validated['installment_id'])
                ->where('group_member_id', $validated['group_member_id'])
                ->first();
            
            if (!$installment) {
                return back()->with('error', 'القسط المحدد غير صحيح');
            }
        }

        $subtotal = $validated['subtotal'];
        $discount = $validated['discount_amount'] ?? 0;
        $total = max(0, $subtotal - $discount);

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'group_member_id' => $validated['group_member_id'],
            'installment_id' => $validated['installment_id'] ?? null,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_amount' => $total,
            'paid_amount' => 0,
            'remaining_amount' => $total,
            'status' => 'pending',
            'due_date' => $validated['due_date'] ?? null,
            'issued_at' => now(),
            'notes' => $validated['notes'] ?? null,
            'language' => $validated['language'] ?? 'ar',
            'issued_by' => auth()->id(),
        ]);

        return redirect()->route('dashboard.invoices.show', $invoice)
            ->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load([
            'groupMember.student',
            'groupMember.group.course',
            'groupMember.group.branch',
            'installment',
            'issuer',
        ]);

        $payments = $invoice->groupMember->payments()
            ->when($invoice->installment_id, fn($q) => 
                $q->where('installment_id', $invoice->installment_id)
            )
            ->latest('payment_date')
            ->get();

        return view('dashboard.invoices.show', compact('invoice', 'payments'));
    }

    public function edit(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'لا يمكن تعديل فاتورة مدفوعة بالكامل');
        }

        $groupMembers = GroupMember::with(['student', 'group.course'])->get();

        return view('dashboard.invoices.edit', compact('invoice', 'groupMembers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'لا يمكن تعديل فاتورة مدفوعة بالكامل');
        }

        $validated = $request->validate([
            'subtotal' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $subtotal = $validated['subtotal'];
        $discount = $validated['discount_amount'] ?? 0;
        $total = max(0, $subtotal - $discount);

        $invoice->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_amount' => $total,
            'remaining_amount' => max(0, $total - $invoice->paid_amount),
            'due_date' => $validated['due_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        $invoice->updateStatus();

        return redirect()->route('dashboard.invoices.show', $invoice)
            ->with('success', 'تم تحديث الفاتورة بنجاح');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->paid_amount > 0) {
            return back()->with('error', 'لا يمكن حذف فاتورة تم دفع جزء منها');
        }

        $invoice->update(['status' => 'cancelled']);
        $invoice->delete();

        return redirect()->route('dashboard.invoices.index')
            ->with('success', 'تم إلغاء الفاتورة بنجاح');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load([
            'groupMember.student',
            'groupMember.group.course',
            'groupMember.group.branch',
            'issuer',
        ]);

        $viewName = $invoice->language === 'ar' 
            ? 'dashboard.invoices.print-ar' 
            : 'dashboard.invoices.print-en';

        return view($viewName, compact('invoice'));
    }
}
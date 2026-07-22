{{-- resources/views/dashboard/invoices/print-ar.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 1cm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', 'Tahoma', sans-serif;
            direction: rtl;
            margin: 0;
            padding: 20px;
            color: #333;
            font-size: 14px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #206bc4;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .company-info h1 { margin: 0; color: #206bc4; font-size: 28px; }
        .company-info p { margin: 5px 0; color: #666; }
        .invoice-info { text-align: left; }
        .invoice-info h2 { margin: 0; color: #206bc4; font-size: 24px; }
        .invoice-info .invoice-number { font-size: 18px; font-weight: bold; margin-top: 10px; }
        
        .parties {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 20px;
        }
        .party-box {
            flex: 1;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-right: 4px solid #206bc4;
        }
        .party-box h3 { margin: 0 0 10px 0; color: #206bc4; font-size: 16px; }
        .party-box p { margin: 5px 0; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: right;
            border: 1px solid #dee2e6;
        }
        th {
            background: #206bc4;
            color: white;
            font-weight: 600;
        }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        
        .totals {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 30px;
        }
        .totals-table {
            width: 400px;
        }
        .totals-table tr td {
            border: none;
            padding: 8px 12px;
        }
        .totals-table .total-row {
            background: #206bc4;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
        .totals-table .paid-row { background: #d3f9d8; color: #2b8a3e; }
        .totals-table .remaining-row { background: #ffe3e3; color: #c92a2a; }
        
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: bold;
            color: white;
        }
        .status-pending { background: #fab005; }
        .status-partial { background: #228be6; }
        .status-paid { background: #40c057; }
        .status-overdue { background: #fa5252; }
        .status-cancelled { background: #868e96; }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .notes {
            background: #fff3bf;
            padding: 15px;
            border-radius: 8px;
            border-right: 4px solid #fab005;
            margin-bottom: 20px;
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background: #206bc4;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }
        .print-btn:hover { background: #1864ab; }
        
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ طباعة</button>

    <div class="invoice-header">
        <div class="company-info">
            <h1>مركز التعليم</h1>
            <p>للتدريب والتعليم</p>
            <p>هاتف: 0123456789</p>
            <p>البريد: info@example.com</p>
        </div>
        <div class="invoice-info">
            <h2>فاتورة</h2>
            <div class="invoice-number">#{{ $invoice->invoice_number }}</div>
            <p>تاريخ الإصدار: {{ $invoice->issued_at->format('Y-m-d') }}</p>
            @if($invoice->due_date)
                <p>تاريخ الاستحقاق: {{ $invoice->due_date->format('Y-m-d') }}</p>
            @endif
            <p>
                <span class="status-badge status-{{ $invoice->status }}">
                    @php
                        $statusLabels = [
                            'pending' => 'معلقة',
                            'partial' => 'مدفوعة جزئياً',
                            'paid' => 'مدفوعة',
                            'overdue' => 'متأخرة',
                            'cancelled' => 'ملغاة',
                        ];
                    @endphp
                    {{ $statusLabels[$invoice->status] }}
                </span>
            </p>
        </div>
    </div>

    <div class="parties">
        <div class="party-box">
            <h3>بيانات الطالب</h3>
            <p><strong>الاسم:</strong> {{ $invoice->groupMember->student->name }}</p>
            <p><strong>البريد:</strong> {{ $invoice->groupMember->student->email ?? '-' }}</p>
            <p><strong>الهاتف:</strong> {{ $invoice->groupMember->student->phone ?? '-' }}</p>
        </div>
        <div class="party-box">
            <h3>بيانات الكورس</h3>
            <p><strong>الكورس:</strong> {{ $invoice->groupMember->group->course->title }}</p>
            <p><strong>الفرع:</strong> {{ $invoice->groupMember->group->branch->name }}</p>
            <p><strong>المجموعة:</strong> {{ $invoice->groupMember->group->code }}</p>
            @if($invoice->installment)
                <p><strong>القسط:</strong> رقم {{ $invoice->installment->installment_number }}</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>البيان</th>
                <th>القيمة</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>رسوم الكورس - {{ $invoice->groupMember->group->course->title }}</td>
                <td>{{ number_format($invoice->subtotal, 2) }} جنيه</td>
            </tr>
            @if($invoice->discount_amount > 0)
                <tr>
                    <td>الخصم</td>
                    <td style="color: #c92a2a;">- {{ number_format($invoice->discount_amount, 2) }} جنيه</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="totals">
        <table class="totals-table">
            <tr>
                <td><strong>الإجمالي قبل الخصم:</strong></td>
                <td style="text-align: left;">{{ number_format($invoice->subtotal, 2) }} جنيه</td>
            </tr>
            <tr>
                <td><strong>الخصم:</strong></td>
                <td style="text-align: left; color: #c92a2a;">- {{ number_format($invoice->discount_amount, 2) }} جنيه</td>
            </tr>
            <tr class="total-row">
                <td><strong>الإجمالي النهائي:</strong></td>
                <td style="text-align: left;">{{ number_format($invoice->total_amount, 2) }} جنيه</td>
            </tr>
            <tr class="paid-row">
                <td><strong>المدفوع:</strong></td>
                <td style="text-align: left;">{{ number_format($invoice->paid_amount, 2) }} جنيه</td>
            </tr>
            <tr class="remaining-row">
                <td><strong>المتبقي:</strong></td>
                <td style="text-align: left;">{{ number_format($invoice->remaining_amount, 2) }} جنيه</td>
            </tr>
        </table>
    </div>

    @if($invoice->notes)
        <div class="notes">
            <strong>ملاحظات:</strong>
            <p style="margin: 5px 0 0 0;">{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>شكراً لثقتكم بنا - مركز التعليم للتدريب والتعليم</p>
        <p>تم إصدار هذه الفاتورة بواسطة: {{ $invoice->issuer->name ?? '-' }}</p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Bulk Fee Receipts</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 12px; padding: 15px; }
    .receipt { max-width: 650px; margin: 0 auto 25px; border: 1px solid #1a365d; padding: 20px; page-break-inside: avoid; }
    .header { text-align: center; border-bottom: 1px solid #1a365d; padding-bottom: 10px; margin-bottom: 10px; }
    .header h2 { font-size: 16px; color: #1a365d; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-bottom: 10px; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    th { background: #f1f5f9; padding: 5px; text-align: left; border: 1px solid #ddd; font-size: 11px; }
    td { padding: 5px; border: 1px solid #ddd; font-size: 11px; }
    .paid-row { background: #dbeafe; font-weight: bold; }
    .signature { display: flex; justify-content: space-between; margin-top: 25px; font-size: 10px; }
    .signature .line { border-top: 1px solid #333; margin-top: 30px; padding-top: 3px; width: 150px; text-align: center; }
    .no-print { text-align: center; margin-bottom: 15px; }
    @media print { .no-print { display: none; } body { padding: 0; } }
</style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:8px 20px;background:#1a365d;color:#fff;border:none;border-radius:4px;cursor:pointer">Print All ({{ $payments->count() }} receipts)</button>
    <button onclick="window.close()" style="padding:8px 20px;background:#e2e8f0;color:#333;border:none;border-radius:4px;cursor:pointer;margin-left:8px">Close</button>
</div>

@foreach($payments as $payment)
@php
    $student = $payment->student;
    $invoice = $payment->invoice;
@endphp
<div class="receipt">
    <div class="header">
        <h2>{{ $school->name ?? 'School' }}</h2>
        <div style="font-size:10px;color:#666">FEE RECEIPT</div>
    </div>
    <div class="info-grid">
        <div><strong>Receipt:</strong> {{ $payment->receipt_no }}</div>
        <div><strong>Date:</strong> {{ $payment->payment_date->format('d M Y') }}</div>
        <div><strong>Student:</strong> {{ $student->name ?? '-' }}</div>
        <div><strong>Adm No:</strong> {{ $student->admission_no ?? '-' }}</div>
        <div><strong>Class:</strong> {{ $student->class->name ?? '-' }} - {{ $student->section->name ?? '' }}</div>
        <div><strong>Mode:</strong> {{ ucfirst($payment->payment_mode) }}</div>
    </div>
    <table>
        <thead><tr><th>Description</th><th style="text-align:right">Amount</th></tr></thead>
        <tbody>
        @if($invoice && $invoice->items)
        @foreach($invoice->items as $item)
        <tr><td>{{ $item->fee_type }}</td><td style="text-align:right">₹{{ number_format($item->amount) }}</td></tr>
        @endforeach
        @endif
        <tr class="paid-row"><td style="text-align:right">Amount Paid:</td><td style="text-align:right">₹{{ number_format($payment->amount) }}</td></tr>
        </tbody>
    </table>
    <div class="signature">
        <div><div class="line">Parent/Guardian</div></div>
        <div><div class="line">Authorized Signatory</div></div>
    </div>
</div>
@endforeach
</body>
</html>

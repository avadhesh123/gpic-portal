<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Fee Receipt - {{ $payment->receipt_no }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 13px; color: #333; padding: 20px; }
    .receipt { max-width: 700px; margin: 0 auto; border: 2px solid #1a365d; padding: 25px; }
    .header { text-align: center; border-bottom: 2px solid #1a365d; padding-bottom: 15px; margin-bottom: 15px; }
    .header h1 { font-size: 20px; color: #1a365d; }
    .header p { font-size: 11px; color: #666; }
    .receipt-title { text-align: center; background: #1a365d; color: #fff; padding: 6px; font-size: 14px; font-weight: bold; margin-bottom: 15px; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 15px; }
    .info-item { font-size: 12px; }
    .info-item strong { color: #1a365d; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    th { background: #f1f5f9; color: #1a365d; padding: 8px; text-align: left; border: 1px solid #ddd; font-size: 12px; }
    td { padding: 8px; border: 1px solid #ddd; font-size: 12px; }
    .total-row { background: #f0fdf4; font-weight: bold; }
    .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    .signature { margin-top: 40px; display: flex; justify-content: space-between; }
    .signature div { text-align: center; width: 180px; }
    .signature .line { border-top: 1px solid #333; margin-top: 40px; padding-top: 5px; font-size: 11px; }
    .stamp { color: #059669; font-weight: bold; font-size: 16px; border: 2px solid #059669; padding: 4px 12px; display: inline-block; transform: rotate(-5deg); margin-top: 10px; }
    @media print { body { padding: 0; } .no-print { display: none; } }
</style>
</head>
<body>
<div class="no-print" style="text-align:center;margin-bottom:15px">
    <button onclick="window.print()" style="padding:8px 20px;background:#1a365d;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:14px"><i class="fas fa-print"></i> Print Receipt</button>
    <button onclick="window.close()" style="padding:8px 20px;background:#e2e8f0;color:#333;border:none;border-radius:4px;cursor:pointer;font-size:14px;margin-left:8px">Close</button>
</div>

<div class="receipt">
    <div class="header">
        <h1>{{ $school->name ?? 'School' }}</h1>
        <p>{{ $school->address ?? '' }} {{ $school->city ? '| ' . $school->city : '' }} {{ $school->phone ? '| Ph: ' . $school->phone : '' }}</p>
    </div>

    <div class="receipt-title">FEE RECEIPT</div>

    <div class="info-grid">
        <div class="info-item"><strong>Receipt No:</strong> {{ $payment->receipt_no }}</div>
        <div class="info-item"><strong>Date:</strong> {{ $payment->payment_date->format('d M Y') }}</div>
        <div class="info-item"><strong>Student:</strong> {{ $student->name }}</div>
        <div class="info-item"><strong>Admission No:</strong> {{ $student->admission_no }}</div>
        <div class="info-item"><strong>Class:</strong> {{ $student->class->name ?? '-' }} - {{ $student->section->name ?? '' }}</div>
        <div class="info-item"><strong>Father:</strong> {{ $student->father_name }}</div>
    </div>

    <table>
        <thead><tr><th>#</th><th>Description</th><th>Month</th><th style="text-align:right">Amount (₹)</th></tr></thead>
        <tbody>
        @foreach($invoice->items as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->fee_type }}</td>
            <td>{{ $item->month ?? '-' }}</td>
            <td style="text-align:right">{{ number_format($item->amount) }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3" style="text-align:right">Invoice Total:</td>
            <td style="text-align:right">₹{{ number_format($invoice->total_amount) }}</td>
        </tr>
        <tr style="background:#dbeafe">
            <td colspan="3" style="text-align:right"><strong>Amount Paid:</strong></td>
            <td style="text-align:right"><strong>₹{{ number_format($payment->amount) }}</strong></td>
        </tr>
        @php $balance = $invoice->total_amount - $invoice->paid_amount; @endphp
        @if($balance > 0)
        <tr>
            <td colspan="3" style="text-align:right;color:#dc2626">Balance Due:</td>
            <td style="text-align:right;color:#dc2626">₹{{ number_format($balance) }}</td>
        </tr>
        @endif
        </tbody>
    </table>

    <div class="info-item"><strong>Payment Mode:</strong> {{ ucfirst($payment->payment_mode) }}</div>

    @if($balance <= 0)
    <div style="text-align:center;margin-top:10px"><span class="stamp">PAID IN FULL</span></div>
    @endif

    <div class="signature">
        <div><div class="line">Parent/Guardian</div></div>
        <div><div class="line">Authorized Signatory</div></div>
    </div>

    <div class="footer">This is a computer-generated receipt. | {{ $school->name ?? 'School' }}</div>
</div>
</body>
</html>

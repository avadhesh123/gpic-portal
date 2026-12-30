@extends('layouts.app')
@section('title', 'Fee Collection')
@section('page-title', 'Fee Collection')

@section('content')
@if(session('success'))
<div style="background:#dcfce7;color:#166534;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div style="background:#fef2f2;color:#991b1b;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif
<div class="grid-kpi" style="margin-bottom:1rem">
    <div class="kpi-card red">
        <div class="kpi-label">Total Due</div>
        <div class="kpi-value">₹{{ number_format($totalDue) }}</div>
    </div>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap">
        <select name="status" class="form-control" style="width:auto" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="unpaid" {{ request('status')=='unpaid'?'selected':'' }}>Unpaid</option>
            <option value="partial" {{ request('status')=='partial'?'selected':'' }}>Partial</option>
            <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option>
        </select>
        <input type="text" name="search" class="form-control" style="width:200px" placeholder="Search student..." value="{{ request('search') }}">
        <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('fees.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Create Invoice</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead><tr><th>Invoice</th><th>Student</th><th>Class</th><th>Total</th><th>Paid</th><th>Due</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($invoices as $inv)
            <tr>
                <td><strong>{{ $inv->invoice_no }}</strong></td>
                <td>{{ $inv->student->name ?? '-' }}</td>
                <td>{{ $inv->student->class->name ?? '-' }}</td>
                <td>₹{{ number_format($inv->total_amount) }}</td>
                <td style="color:var(--green)">₹{{ number_format($inv->paid_amount) }}</td>
                <td style="color:var(--accent)">₹{{ number_format($inv->total_amount - $inv->paid_amount) }}</td>
                <td><span class="badge-status badge-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                <td>
                    @if($inv->status != 'paid')
                    <form method="POST" action="{{ route('fees.pay', $inv) }}" style="display:inline-flex;gap:.3rem">
                        @csrf
                        <input type="number" name="amount" class="form-control" style="width:80px;padding:.2rem .4rem;font-size:.75rem" placeholder="Amt" required min="1">
                        <select name="payment_mode" class="form-control" style="width:70px;padding:.2rem;font-size:.7rem"><option>cash</option><option>upi</option><option>bank</option></select>
                        <button class="btn btn-success btn-sm" style="padding:.2rem .5rem"><i class="fas fa-check"></i></button>
                    </form>
                    @else
                    <span style="color:var(--green);font-size:.75rem"><i class="fas fa-check-circle"></i> Paid</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted)">No invoices yet. <a href="{{ route('fees.create') }}">Create one</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:1rem">{{ $invoices->withQueryString()->links('pagination') }}</div>
@endsection

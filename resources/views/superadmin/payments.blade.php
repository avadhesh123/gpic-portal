@extends('superadmin.layout')
@section('title', 'Payments')

@section('content')
<h2 style="margin-bottom:1rem;font-size:1.2rem"><i class="fas fa-rupee-sign"></i> All Payments <span style="font-size:.85rem;color:var(--sa-green);margin-left:.5rem">Total: ₹{{ number_format($totalReceived) }}</span></h2>

<div class="sa-card">
    <div class="sa-card-header">
        <form method="GET" style="display:flex;gap:.5rem">
            <select name="status" class="sa-input" style="width:130px" onchange="this.form.submit()">
                <option value="">All</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </form>
    </div>
    <table class="sa-table">
        <thead><tr><th>Date</th><th>School</th><th>Amount</th><th>Method</th><th>Reference</th><th>Period</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($payments as $p)
        <tr>
            <td>{{ $p->payment_date->format('d M Y') }}</td>
            <td><a href="{{ route('superadmin.schools.show', $p->school_id) }}" style="color:var(--sa-primary);text-decoration:none">{{ $p->school->name ?? '-' }}</a></td>
            <td style="font-weight:600">₹{{ number_format($p->amount) }}</td>
            <td>{{ ucfirst($p->payment_method) }}</td>
            <td>{{ $p->reference_no ?: '-' }}</td>
            <td style="font-size:.75rem">{{ $p->period_start?->format('M Y') }} → {{ $p->period_end?->format('M Y') }}</td>
            <td>
                @if($p->status == 'paid')
                <span class="sa-badge sa-badge-green">Paid</span>
                @else
                <span class="sa-badge sa-badge-orange">Pending</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--sa-muted)">No payments found</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:1rem">{{ $payments->withQueryString()->links('pagination') }}</div>
@endsection

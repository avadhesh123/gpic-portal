@extends('superadmin.layout')
@section('title', 'Dashboard')

@section('content')
<h2 style="margin-bottom:1rem;font-size:1.2rem"><i class="fas fa-chart-pie"></i> Overview</h2>

<div class="sa-stats">
    <div class="sa-stat"><div class="num" style="color:var(--sa-primary)">{{ $stats['total_schools'] }}</div><div class="label">Total Schools</div></div>
    <div class="sa-stat"><div class="num" style="color:var(--sa-green)">{{ $stats['active_schools'] }}</div><div class="label">Active</div></div>
    <div class="sa-stat"><div class="num" style="color:var(--sa-red)">{{ $stats['suspended_schools'] }}</div><div class="label">Suspended</div></div>
    <div class="sa-stat"><div class="num">{{ $stats['total_students'] }}</div><div class="label">Total Students</div></div>
    <div class="sa-stat"><div class="num">{{ $stats['total_staff'] }}</div><div class="label">Total Staff</div></div>
    <div class="sa-stat"><div class="num" style="color:var(--sa-green)">₹{{ number_format($stats['total_revenue']) }}</div><div class="label">Revenue Received</div></div>
    <div class="sa-stat"><div class="num" style="color:var(--sa-orange)">₹{{ number_format($stats['pending_payments']) }}</div><div class="label">Pending Payments</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    {{-- Recent Schools --}}
    <div class="sa-card">
        <div class="sa-card-header">
            <span><i class="fas fa-school"></i> Recent Schools</span>
            <a href="{{ route('superadmin.schools.create') }}" class="sa-btn sa-btn-primary"><i class="fas fa-plus"></i> Add School</a>
        </div>
        <table class="sa-table">
            <thead><tr><th>School</th><th>Students</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($recentSchools as $s)
            <tr>
                <td><strong>{{ $s->name }}</strong><br><small style="color:var(--sa-muted)">{{ $s->code }}</small></td>
                <td>{{ $s->students_count }}</td>
                <td>
                    @if($s->is_active)
                    <span class="sa-badge sa-badge-green">Active</span>
                    @else
                    <span class="sa-badge sa-badge-red">Suspended</span>
                    @endif
                </td>
                <td><a href="{{ route('superadmin.schools.show', $s) }}" class="sa-btn sa-btn-outline"><i class="fas fa-eye"></i></a></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pending Payments --}}
    <div class="sa-card">
        <div class="sa-card-header"><span><i class="fas fa-clock"></i> Pending Payments</span></div>
        <table class="sa-table">
            <thead><tr><th>School</th><th>Amount</th><th>Due</th></tr></thead>
            <tbody>
            @forelse($pendingPayments as $p)
            <tr>
                <td>{{ $p->school->name ?? '-' }}</td>
                <td style="font-weight:600">₹{{ number_format($p->amount) }}</td>
                <td>{{ $p->period_end?->format('d M Y') ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align:center;padding:1.5rem;color:var(--sa-muted)">No pending payments</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

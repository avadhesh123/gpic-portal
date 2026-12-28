@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);border-radius:12px;padding:1.5rem 2rem;color:#fff;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:.3rem;">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</h2>
        <p style="font-size:.82rem;opacity:.8;">{{ optional($currentSchool)->name ?? 'School Portal' }} — {{ date('l, d M Y') }}</p>
    </div>
    <img src="{{ optional($currentSchool)->logo ? asset('storage/' . $currentSchool->logo) : asset('images/gpic-logo.jpg') }}" alt="Logo" style="width:60px;height:60px;border-radius:50%;border:3px solid rgba(255,255,255,.3);display:none;" class="d-md-block">
</div>

{{-- KPI Cards --}}
<div class="grid-kpi" style="grid-template-columns:repeat(4,1fr);">
    <div class="kpi-card blue">
        <div class="kpi-label">Total Students</div>
        <div class="kpi-value">{{ $stats['total_students'] ?? 0 }}</div>
        <div class="kpi-sub">{{ $stats['new_admissions'] ?? 0 }} new this session</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-label">Today's Attendance</div>
        <div class="kpi-value" style="color:var(--green);">{{ $stats['attendance_pct'] ?? 0 }}%</div>
        <div class="kpi-sub">{{ $stats['present_today'] ?? 0 }} / {{ $stats['total_students'] ?? 0 }} present</div>
    </div>
    <div class="kpi-card orange">
        <div class="kpi-label">Fee Collection (Month)</div>
        <div class="kpi-value" style="color:#e8a838;">₹{{ number_format($stats['fee_collected_month'] ?? 0) }}</div>
        <div class="kpi-sub">₹{{ number_format($stats['fee_pending'] ?? 0) }} pending</div>
    </div>
    <div class="kpi-card red">
        <div class="kpi-label">Total Staff</div>
        <div class="kpi-value" style="color:var(--accent);">{{ $stats['total_staff'] ?? 0 }}</div>
        <div class="kpi-sub">{{ $stats['teachers'] ?? 0 }} teachers</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Today's Attendance Overview --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clipboard-check" style="color:var(--green);"></i> Today's Attendance</h3>
            <a href="#" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View All</a>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th style="text-align:center;">Total</th>
                        <th style="text-align:center;">Present</th>
                        <th style="text-align:center;">Absent</th>
                        <th style="text-align:center;">Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classAttendance ?? [] as $ca)
                    <tr>
                        <td style="font-weight:600;">{{ $ca['class'] }}</td>
                        <td style="text-align:center;">{{ $ca['total'] }}</td>
                        <td style="text-align:center;color:#16a34a;font-weight:700;">{{ $ca['present'] }}</td>
                        <td style="text-align:center;color:#dc2626;">{{ $ca['absent'] }}</td>
                        <td style="text-align:center;">
                            @php $pct = $ca['total'] > 0 ? round(($ca['present'] / $ca['total']) * 100) : 0; @endphp
                            <span style="font-weight:700;color:{{ $pct >= 90 ? '#16a34a' : ($pct >= 75 ? '#e8a838' : '#dc2626') }};">{{ $pct }}%</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted);">No attendance marked yet today.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Fee Collection Summary --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-rupee-sign" style="color:#e8a838;"></i> Fee Summary</h3>
            <a href="#" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View All</a>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th style="text-align:right;">Total Due</th>
                        <th style="text-align:right;">Collected</th>
                        <th style="text-align:right;">Pending</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feeByClass ?? [] as $fc)
                    <tr>
                        <td style="font-weight:600;">{{ $fc['class'] }}</td>
                        <td style="text-align:right;">₹{{ number_format($fc['total_due']) }}</td>
                        <td style="text-align:right;color:#16a34a;font-weight:600;">₹{{ number_format($fc['collected']) }}</td>
                        <td style="text-align:right;color:#dc2626;">₹{{ number_format($fc['pending']) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted);">No fee data available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-receipt" style="color:#16a34a;"></i> Recent Payments</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th style="text-align:right;">Amount</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPayments ?? [] as $p)
                    <tr>
                        <td style="font-family:monospace;font-size:.72rem;">{{ $p->receipt_no }}</td>
                        <td style="font-weight:600;">{{ $p->student->name ?? '—' }}</td>
                        <td style="font-size:.75rem;">{{ $p->student->class->name ?? '' }}</td>
                        <td style="text-align:right;font-weight:700;color:#16a34a;">₹{{ number_format($p->amount) }}</td>
                        <td><span class="badge-status badge-paid">{{ ucfirst($p->payment_mode) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted);">No recent payments.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Upcoming / Notices --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bullhorn" style="color:var(--accent);"></i> Recent Notices</h3>
            <a href="#" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Add</a>
        </div>
        <div class="card-body">
            @forelse($notices ?? [] as $notice)
            <div style="padding:.6rem 0;border-bottom:1px solid var(--border);{{ $loop->last ? 'border:none;' : '' }}">
                <div style="font-weight:600;font-size:.85rem;">{{ $notice->title }}</div>
                <div style="font-size:.72rem;color:var(--text-muted);margin-top:.2rem;">
                    <i class="fas fa-calendar-alt"></i> {{ $notice->published_at?->format('d M Y') }}
                    &nbsp;·&nbsp;
                    <span class="badge-status badge-paid">{{ ucfirst($notice->target) }}</span>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:var(--text-muted);">No notices posted.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

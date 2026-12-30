@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')

@section('content')

{{-- Welcome --}}
<div style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);border-radius:12px;padding:1.5rem 2rem;color:#fff;margin-bottom:1.5rem;">
    <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:.3rem;">Welcome, {{ auth()->user()->name }}!</h2>
    <p style="font-size:.82rem;opacity:.8;">{{ optional($currentSchool)->name ?? 'School Portal' }} — {{ date('l, d M Y') }}</p>
</div>

@foreach($students as $student)
{{-- Student Profile Card --}}
<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <h3><i class="fas fa-user-graduate" style="color:var(--primary)"></i>
            {{ $student->name }}
            @if($students->count() > 1)
                <span style="font-size:.7rem;background:#e0f2fe;color:#0369a1;padding:.15rem .5rem;border-radius:10px;margin-left:.5rem;">
                    {{ $loop->iteration == 1 ? 'Self' : 'Sibling' }}
                </span>
            @endif
        </h3>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:.75rem;">
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Admission No</span><strong>{{ $student->admission_no }}</strong></div>
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Class</span><strong>{{ $student->class->name ?? '-' }} {{ $student->section->name ?? '' }}</strong></div>
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Roll No</span><strong>{{ $student->roll_no ?? '-' }}</strong></div>
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Father</span><strong>{{ $student->father_name ?? '-' }}</strong></div>
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Phone</span><strong>{{ $student->phone ?? '-' }}</strong></div>
            @if($student->transportStop)
            <div><span style="font-size:.7rem;color:var(--text-muted);display:block;">Transport</span><strong>{{ $student->transportStop->name ?? '-' }} (₹{{ $student->transportStop->monthly_fee ?? 0 }}/mo)</strong></div>
            @endif
        </div>
    </div>
</div>
@endforeach

{{-- KPI Cards --}}
<div class="grid-kpi" style="grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));margin-bottom:1.25rem;">
    @php $firstStudent = $students->first(); $att = $attendanceData[$firstStudent->id ?? 0] ?? ['pct' => 0, 'present' => 0, 'total' => 0]; @endphp
    <div class="kpi-card green">
        <div class="kpi-label">Attendance (This Month)</div>
        <div class="kpi-value" style="color:{{ $att['pct'] >= 75 ? 'var(--green)' : '#dc2626' }};">{{ $att['pct'] }}%</div>
        <div class="kpi-sub">{{ $att['present'] }} / {{ $att['total'] }} days present</div>
    </div>
    <div class="kpi-card orange">
        <div class="kpi-label">Fee Due</div>
        <div class="kpi-value" style="color:#e8a838;">₹{{ number_format($totalDue) }}</div>
        <div class="kpi-sub">Total pending</div>
    </div>
    <div class="kpi-card blue">
        <div class="kpi-label">Fee Paid</div>
        <div class="kpi-value">₹{{ number_format($totalPaid) }}</div>
        <div class="kpi-sub">Total paid</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Fee Invoices --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-file-invoice" style="color:#e8a838;"></i> Fee Invoices</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Month</th>
                        <th style="text-align:right;">Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    <tr>
                        <td style="font-family:monospace;font-size:.72rem;">{{ $inv->invoice_no }}</td>
                        <td style="font-size:.8rem;">{{ $inv->due_date?->format('M Y') ?? '-' }}</td>
                        <td style="text-align:right;font-weight:600;">₹{{ number_format($inv->total_amount) }}</td>
                        <td>
                            @if($inv->status == 'paid')
                                <span class="badge-status badge-paid">Paid</span>
                            @elseif($inv->status == 'partial')
                                <span class="badge-status" style="background:#fef3c7;color:#92400e;">Partial</span>
                            @else
                                <span class="badge-status" style="background:#fef2f2;color:#dc2626;">Due</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted);">No invoices.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Exam Results --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-trophy" style="color:#16a34a;"></i> Exam Results</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th style="text-align:center;">Marks</th>
                        <th style="text-align:center;">%</th>
                        <th style="text-align:center;">Grade</th>
                        <th style="text-align:center;">Result</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $r)
                    <tr>
                        <td style="font-weight:600;font-size:.8rem;">{{ $r->exam->name ?? '-' }}</td>
                        <td style="text-align:center;font-size:.8rem;">{{ $r->obtained_marks }}/{{ $r->total_marks }}</td>
                        <td style="text-align:center;font-weight:600;">{{ $r->percentage }}%</td>
                        <td style="text-align:center;">
                            <span style="background:#e0f2fe;color:#0369a1;padding:.15rem .4rem;border-radius:6px;font-size:.75rem;font-weight:700;">{{ $r->grade }}</span>
                        </td>
                        <td style="text-align:center;">
                            @if($r->result == 'pass')
                                <span style="color:#16a34a;font-weight:700;">✓ Pass</span>
                            @else
                                <span style="color:#dc2626;font-weight:700;">✗ Fail</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted);">No results yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-receipt" style="color:#16a34a;"></i> Payment History</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Date</th>
                        <th style="text-align:right;">Amount</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr>
                        <td style="font-family:monospace;font-size:.72rem;">{{ $p->receipt_no }}</td>
                        <td style="font-size:.8rem;">{{ $p->payment_date?->format('d M Y') ?? '-' }}</td>
                        <td style="text-align:right;font-weight:700;color:#16a34a;">₹{{ number_format($p->amount) }}</td>
                        <td><span class="badge-status badge-paid">{{ ucfirst($p->payment_mode) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted);">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Notices --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bullhorn" style="color:var(--accent);"></i> Notices</h3>
        </div>
        <div class="card-body">
            @forelse($notices as $notice)
            <div style="padding:.6rem 0;border-bottom:1px solid var(--border);{{ $loop->last ? 'border:none;' : '' }}">
                <div style="font-weight:600;font-size:.85rem;">{{ $notice->title }}</div>
                @if($notice->content)
                <div style="font-size:.78rem;color:var(--text);margin-top:.2rem;">{{ Str::limit($notice->content, 100) }}</div>
                @endif
                <div style="font-size:.7rem;color:var(--text-muted);margin-top:.2rem;">
                    <i class="fas fa-calendar-alt"></i> {{ $notice->published_at?->format('d M Y') }}
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:var(--text-muted);">No notices.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

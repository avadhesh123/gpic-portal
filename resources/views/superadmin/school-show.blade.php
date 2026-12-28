@extends('superadmin.layout')
@section('title', $school->name)

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
    <h2 style="font-size:1.2rem"><i class="fas fa-school"></i> {{ $school->name }} <small style="color:var(--sa-muted)">({{ $school->code }})</small></h2>
    <div style="display:flex;gap:.5rem">
        <a href="{{ route('superadmin.schools.edit', $school) }}" class="sa-btn sa-btn-primary"><i class="fas fa-edit"></i> Edit Info</a>
        @if($school->is_active)
        <form method="POST" action="{{ route('superadmin.schools.suspend', $school) }}" onsubmit="return confirm('Suspend this school? Their users will be logged out.')">@csrf<button class="sa-btn sa-btn-red"><i class="fas fa-ban"></i> Suspend</button></form>
        @else
        <form method="POST" action="{{ route('superadmin.schools.activate', $school) }}">@csrf<button class="sa-btn sa-btn-green"><i class="fas fa-check"></i> Activate (1 Year)</button></form>
        @endif
    </div>
</div>

<div class="sa-stats">
    <div class="sa-stat">
        <div class="num" style="color:{{ $school->is_active ? 'var(--sa-green)' : 'var(--sa-red)' }}">{{ $school->is_active ? 'Active' : 'Suspended' }}</div>
        <div class="label">Status</div>
    </div>
    <div class="sa-stat"><div class="num">{{ $stats['students'] }}</div><div class="label">Students</div></div>
    <div class="sa-stat"><div class="num">{{ $stats['staff'] }}</div><div class="label">Staff</div></div>
    <div class="sa-stat"><div class="num">{{ $stats['classes'] }}</div><div class="label">Classes</div></div>
    <div class="sa-stat"><div class="num">{{ $stats['users'] }}</div><div class="label">Users</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    {{-- School Details --}}
    <div class="sa-card">
        <div class="sa-card-header"><i class="fas fa-info-circle"></i> School Details</div>
        <div class="sa-card-body">
            <table style="width:100%;font-size:.85rem">
                <tr><td style="padding:.3rem;color:var(--sa-muted);width:40%">Name</td><td style="padding:.3rem"><strong>{{ $school->name }}</strong></td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Code</td><td style="padding:.3rem">{{ $school->code }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">City / State</td><td style="padding:.3rem">{{ $school->city ?: '-' }}, {{ $school->state ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Phone</td><td style="padding:.3rem">{{ $school->phone ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Email</td><td style="padding:.3rem">{{ $school->email ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Principal</td><td style="padding:.3rem">{{ $school->principal_name ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Board</td><td style="padding:.3rem">{{ $school->board ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Plan</td><td style="padding:.3rem"><span class="sa-badge" style="background:#f5f3ff;color:var(--sa-primary)">{{ ucfirst($school->plan ?? 'basic') }}</span></td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Yearly Fee</td><td style="padding:.3rem"><strong>₹{{ number_format($school->yearly_fee) }}</strong></td></tr>
                <tr><td style="padding:.3rem;color:var(--sa-muted)">Subscription</td><td style="padding:.3rem">
                    @if($school->subscription_start && $school->subscription_end)
                    {{ $school->subscription_start->format('d M Y') }} → {{ $school->subscription_end->format('d M Y') }}
                    @if($school->subscription_end->isPast()) <span class="sa-badge sa-badge-red">Expired</span> @endif
                    @else Not set @endif
                </td></tr>
            </table>

            @if($admin)
            <div style="margin-top:1rem;padding-top:.75rem;border-top:1px solid var(--sa-border)">
                <strong style="font-size:.8rem;color:var(--sa-muted)">ADMIN LOGIN:</strong><br>
                <span style="font-size:.85rem">{{ $admin->name }} — <code>{{ $admin->email }}</code></span>
            </div>
            @endif
        </div>
    </div>

    {{-- Record Payment --}}
    <div>
        <div class="sa-card">
            <div class="sa-card-header"><i class="fas fa-plus-circle"></i> Record Payment</div>
            <div class="sa-card-body">
                <form method="POST" action="{{ route('superadmin.schools.payment', $school) }}">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                        <div class="sa-form-group"><label>Amount (₹) *</label><input type="number" name="amount" class="sa-input" required min="1" step="0.01" value="{{ $school->yearly_fee }}"></div>
                        <div class="sa-form-group">
                            <label>Method *</label>
                            <select name="payment_method" class="sa-input" required>
                                <option value="cash">Cash</option>
                                <option value="upi">UPI</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cheque">Cheque</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                    </div>
                    <div class="sa-form-group"><label>Reference / Txn ID</label><input type="text" name="payment_reference" class="sa-input"></div>
                    <div class="sa-form-group"><label>Notes</label><input type="text" name="notes" class="sa-input" placeholder="e.g. 2026-27 renewal"></div>
                    <button class="sa-btn sa-btn-green"><i class="fas fa-check"></i> Record Payment & Extend Subscription</button>
                </form>
            </div>
        </div>

        {{-- Payment History --}}
        <div class="sa-card">
            <div class="sa-card-header"><i class="fas fa-history"></i> Payment History</div>
            <table class="sa-table">
                <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Ref</th><th>Period</th></tr></thead>
                <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $p->payment_date->format('d M Y') }}</td>
                    <td style="font-weight:600">₹{{ number_format($p->amount) }}</td>
                    <td>{{ ucfirst($p->payment_method) }}</td>
                    <td>{{ $p->reference_no ?: '-' }}</td>
                    <td style="font-size:.75rem">{{ $p->period_start?->format('M Y') }} → {{ $p->period_end?->format('M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:1rem;color:var(--sa-muted)">No payments recorded</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:1rem"><a href="{{ route('superadmin.schools') }}" class="sa-btn sa-btn-outline"><i class="fas fa-arrow-left"></i> Back to Schools</a></div>
@endsection

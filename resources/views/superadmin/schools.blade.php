@extends('superadmin.layout')
@section('title', 'Schools')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
    <h2 style="font-size:1.2rem"><i class="fas fa-school"></i> All Schools</h2>
    <a href="{{ route('superadmin.schools.create') }}" class="sa-btn sa-btn-primary"><i class="fas fa-plus"></i> Add New School</a>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <form method="GET" style="display:flex;gap:.5rem">
            <input type="text" name="search" class="sa-input" style="width:220px" placeholder="Search school / code / city..." value="{{ request('search') }}">
            <select name="status" class="sa-input" style="width:130px" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button class="sa-btn sa-btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <table class="sa-table">
        <thead><tr><th>School</th><th>Code</th><th>City</th><th>Plan</th><th>Students</th><th>Subscription</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($schools as $s)
        <tr>
            <td><strong>{{ $s->name }}</strong></td>
            <td>{{ $s->code }}</td>
            <td>{{ $s->city ?: '-' }}</td>
            <td><span class="sa-badge" style="background:#f5f3ff;color:var(--sa-primary)">{{ ucfirst($s->plan ?? 'basic') }}</span></td>
            <td>{{ $s->students_count }}</td>
            <td>
                @if($s->subscription_end)
                {{ $s->subscription_end->format('d M Y') }}
                @if($s->subscription_end->isPast())
                <span class="sa-badge sa-badge-red">Expired</span>
                @endif
                @else
                <span style="color:var(--sa-muted)">Not set</span>
                @endif
            </td>
            <td>
                @if($s->is_active)
                <span class="sa-badge sa-badge-green">Active</span>
                @else
                <span class="sa-badge sa-badge-red">Suspended</span>
                @endif
            </td>
            <td style="display:flex;gap:.4rem">
                <a href="{{ route('superadmin.schools.show', $s) }}" class="sa-btn sa-btn-outline"><i class="fas fa-eye"></i> View</a>
                @if($s->is_active)
                <form method="POST" action="{{ route('superadmin.schools.impersonate', $s) }}" style="display:inline">
                    @csrf
                    <button class="sa-btn" style="background:#059669;color:#fff;border:none;cursor:pointer"><i class="fas fa-sign-in-alt"></i> Login</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--sa-muted)">No schools found</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:1rem">{{ $schools->withQueryString()->links('pagination') }}</div>
@endsection

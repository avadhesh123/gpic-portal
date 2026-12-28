@extends('superadmin.layout')
@section('title', 'Edit - ' . $school->name)

@section('content')
<h2 style="margin-bottom:1rem;font-size:1.2rem"><i class="fas fa-edit"></i> Edit School — {{ $school->name }}</h2>

@if($errors->any())
<div class="sa-alert sa-alert-error"><ul style="margin:0;padding-left:1rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ route('superadmin.schools.update', $school) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="sa-card">
            <div class="sa-card-header"><i class="fas fa-school"></i> School Information</div>
            <div class="sa-card-body">
                <div class="sa-form-group"><label>School Name *</label><input type="text" name="name" class="sa-input" required value="{{ old('name', $school->name) }}"></div>
                <div class="sa-form-group"><label>School Code *</label><input type="text" name="code" class="sa-input" required value="{{ old('code', $school->code) }}"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                    <div class="sa-form-group"><label>City</label><input type="text" name="city" class="sa-input" value="{{ old('city', $school->city) }}"></div>
                    <div class="sa-form-group"><label>State</label><input type="text" name="state" class="sa-input" value="{{ old('state', $school->state) }}"></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                    <div class="sa-form-group"><label>Phone</label><input type="text" name="phone" class="sa-input" value="{{ old('phone', $school->phone) }}"></div>
                    <div class="sa-form-group"><label>Email</label><input type="email" name="email" class="sa-input" value="{{ old('email', $school->email) }}"></div>
                </div>
                <div class="sa-form-group"><label>Principal Name</label><input type="text" name="principal_name" class="sa-input" value="{{ old('principal_name', $school->principal_name) }}"></div>
                <div class="sa-form-group"><label>Board</label><input type="text" name="board" class="sa-input" value="{{ old('board', $school->board) }}"></div>
                <div class="sa-form-group"><label>Address</label><textarea name="address" class="sa-input" rows="2">{{ old('address', $school->address) }}</textarea></div>
                <div class="sa-form-group">
                    <label>School Logo</label>
                    @if($school->logo)
                    <div style="margin-bottom:.5rem"><img src="{{ asset($school->logo) }}" style="max-height:60px;border-radius:.3rem;border:1px solid var(--sa-border)"></div>
                    @endif
                    <input type="file" name="logo" class="sa-input" accept="image/*">
                    <small style="color:var(--sa-muted)">JPG/PNG, max 2MB</small>
                </div>
            </div>
        </div>

        <div class="sa-card">
            <div class="sa-card-header"><i class="fas fa-credit-card"></i> Subscription Plan</div>
            <div class="sa-card-body">
                <div class="sa-form-group">
                    <label>Plan *</label>
                    <select name="plan" class="sa-input" required>
                        <option value="basic" {{ old('plan', $school->plan) == 'basic' ? 'selected' : '' }}>Basic</option>
                        <option value="standard" {{ old('plan', $school->plan) == 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="premium" {{ old('plan', $school->plan) == 'premium' ? 'selected' : '' }}>Premium</option>
                    </select>
                </div>
                <div class="sa-form-group"><label>Yearly Fee (₹) *</label><input type="number" name="yearly_fee" class="sa-input" required min="0" step="0.01" value="{{ old('yearly_fee', $school->yearly_fee) }}"></div>

                <div style="margin-top:1rem;padding-top:.75rem;border-top:1px solid var(--sa-border);font-size:.85rem;color:var(--sa-muted)">
                    <p><strong>Status:</strong>
                        @if($school->is_active)
                        <span class="sa-badge sa-badge-green">Active</span>
                        @else
                        <span class="sa-badge sa-badge-red">Suspended</span>
                        @endif
                    </p>
                    <p style="margin-top:.3rem"><strong>Subscription:</strong>
                        @if($school->subscription_start && $school->subscription_end)
                        {{ $school->subscription_start->format('d M Y') }} → {{ $school->subscription_end->format('d M Y') }}
                        @else
                        Not set
                        @endif
                    </p>
                    <p style="margin-top:.5rem;font-size:.75rem">Use Activate/Suspend buttons on the school detail page to change status.</p>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:1rem;display:flex;gap:.5rem">
        <button class="sa-btn sa-btn-primary" style="padding:.6rem 1.5rem;font-size:.9rem"><i class="fas fa-save"></i> Update School</button>
        <a href="{{ route('superadmin.schools.show', $school) }}" class="sa-btn sa-btn-outline" style="padding:.6rem 1.5rem;font-size:.9rem">Cancel</a>
    </div>
</form>
@endsection

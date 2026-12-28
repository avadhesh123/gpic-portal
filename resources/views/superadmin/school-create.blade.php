@extends('superadmin.layout')
@section('title', 'Add School')

@section('content')
<h2 style="margin-bottom:1rem;font-size:1.2rem"><i class="fas fa-plus-circle"></i> Register New School</h2>

@if($errors->any())
<div class="sa-alert sa-alert-error"><ul style="margin:0;padding-left:1rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ route('superadmin.schools.store') }}">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        {{-- School Info --}}
        <div class="sa-card">
            <div class="sa-card-header"><i class="fas fa-school"></i> School Information</div>
            <div class="sa-card-body">
                <div class="sa-form-group"><label>School Name *</label><input type="text" name="school_name" class="sa-input" required value="{{ old('school_name') }}"></div>
                <div class="sa-form-group"><label>School Code * (unique)</label><input type="text" name="school_code" class="sa-input" required placeholder="e.g. GPIC001" value="{{ old('school_code') }}"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                    <div class="sa-form-group"><label>City</label><input type="text" name="city" class="sa-input" value="{{ old('city') }}"></div>
                    <div class="sa-form-group"><label>State</label><input type="text" name="state" class="sa-input" value="{{ old('state') }}"></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                    <div class="sa-form-group"><label>Phone</label><input type="text" name="phone" class="sa-input" value="{{ old('phone') }}"></div>
                    <div class="sa-form-group"><label>Email</label><input type="email" name="email" class="sa-input" value="{{ old('email') }}"></div>
                </div>
                <div class="sa-form-group"><label>Principal Name</label><input type="text" name="principal_name" class="sa-input" value="{{ old('principal_name') }}"></div>
                <div class="sa-form-group"><label>Board (CBSE/ICSE/UP Board etc.)</label><input type="text" name="board" class="sa-input" value="{{ old('board') }}"></div>
                <div class="sa-form-group"><label>Address</label><textarea name="address" class="sa-input" rows="2">{{ old('address') }}</textarea></div>
            </div>
        </div>

        <div>
            {{-- Admin User --}}
            <div class="sa-card">
                <div class="sa-card-header"><i class="fas fa-user-shield"></i> Admin User for this School</div>
                <div class="sa-card-body">
                    <div class="sa-form-group"><label>Admin Name *</label><input type="text" name="admin_name" class="sa-input" required value="{{ old('admin_name') }}"></div>
                    <div class="sa-form-group"><label>Admin Email * (login)</label><input type="email" name="admin_email" class="sa-input" required value="{{ old('admin_email') }}"></div>
                    <div class="sa-form-group"><label>Password *</label><input type="text" name="admin_password" class="sa-input" required value="{{ old('admin_password', substr(str_shuffle('abcdefghkmnpqrstuvwxyz23456789'), 0, 8)) }}"></div>
                    <small style="color:var(--sa-muted)">Share these credentials with the school admin after creation.</small>
                </div>
            </div>

            {{-- Subscription --}}
            <div class="sa-card">
                <div class="sa-card-header"><i class="fas fa-credit-card"></i> Subscription & Payment</div>
                <div class="sa-card-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                        <div class="sa-form-group">
                            <label>Plan *</label>
                            <select name="plan" class="sa-input" required>
                                <option value="basic" {{ old('plan') == 'basic' ? 'selected' : '' }}>Basic</option>
                                <option value="standard" {{ old('plan') == 'standard' ? 'selected' : '' }}>Standard</option>
                                <option value="premium" {{ old('plan') == 'premium' ? 'selected' : '' }}>Premium</option>
                            </select>
                        </div>
                        <div class="sa-form-group"><label>Yearly Fee (₹) *</label><input type="number" name="yearly_fee" class="sa-input" required min="0" step="0.01" value="{{ old('yearly_fee', 5000) }}"></div>
                    </div>

                    <div class="sa-form-group" style="margin-top:.5rem">
                        <label><input type="checkbox" name="payment_received" value="1" id="paymentCheck" {{ old('payment_received') ? 'checked' : '' }} onchange="document.getElementById('paymentFields').style.display=this.checked?'block':'none'"> Payment Received — Activate Immediately</label>
                    </div>
                    <div id="paymentFields" style="display:{{ old('payment_received') ? 'block' : 'none' }}">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                            <div class="sa-form-group"><label>Amount Received (₹)</label><input type="number" name="payment_amount" class="sa-input" min="0" step="0.01" value="{{ old('payment_amount') }}"></div>
                            <div class="sa-form-group">
                                <label>Payment Method</label>
                                <select name="payment_method" class="sa-input">
                                    <option value="cash">Cash</option>
                                    <option value="upi">UPI</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>
                        </div>
                        <div class="sa-form-group"><label>Reference / Transaction ID</label><input type="text" name="payment_reference" class="sa-input" value="{{ old('payment_reference') }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:1rem;display:flex;gap:.5rem">
        <button class="sa-btn sa-btn-primary" style="padding:.6rem 1.5rem;font-size:.9rem"><i class="fas fa-save"></i> Create School & Admin</button>
        <a href="{{ route('superadmin.schools') }}" class="sa-btn sa-btn-outline" style="padding:.6rem 1.5rem;font-size:.9rem">Cancel</a>
    </div>
</form>
@endsection

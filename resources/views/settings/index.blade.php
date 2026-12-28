@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-cogs"></i> School Settings</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- Logo Upload --}}
            <div class="form-group">
                <label>School Logo</label>
                @if($school->logo ?? null)
                <div style="margin-bottom:.5rem">
                    <img src="{{ asset('storage/' . $school->logo) }}" style="max-height:70px;border-radius:.4rem;border:1px solid #e2e8f0"
                         onerror="this.src='{{ asset($school->logo) }}'">
                </div>
                @endif
                <input type="file" name="school_logo" class="form-control" accept="image/*">
                <small style="color:var(--text-muted)">JPG/PNG, max 2MB. This logo appears on invoices and reports.</small>
            </div>

            <div class="form-group">
                <label>School Name</label>
                <input type="text" name="name" class="form-control" value="{{ $school->name ?? '' }}">
            </div>
            <div class="form-group">
                <label>School Address</label>
                <input type="text" name="address" class="form-control" value="{{ $school->address ?? '' }}">
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" class="form-control" value="{{ $school->city ?? '' }}">
            </div>
            <div class="form-group">
                <label>State</label>
                <input type="text" name="state" class="form-control" value="{{ $school->state ?? '' }}">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $school->phone ?? '' }}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $school->email ?? '' }}">
            </div>
            <div class="form-group">
                <label>Principal Name</label>
                <input type="text" name="principal_name" class="form-control" value="{{ $school->principal_name ?? '' }}">
            </div>
            <div class="form-group">
                <label>Current Academic Session</label>
                <input type="text" name="current_session" class="form-control" value="{{ $settings['current_session'] ?? '2026-27' }}">
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Settings</button>
        </form>
    </div>
</div>
@endsection

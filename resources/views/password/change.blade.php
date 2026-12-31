@extends('layouts.app')
@section('title', 'Change Password')
@section('page-title', 'Change Password')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h3><i class="fas fa-key"></i> Change Your Password</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('password.change') }}">
            @csrf
            <div class="form-group">
                <label>Current Password <span style="color:var(--red)">*</span></label>
                <input type="password" name="current_password" class="form-control" required>
                @error('current_password')<small style="color:var(--red)">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>New Password <span style="color:var(--red)">*</span></label>
                <input type="password" name="password" class="form-control" required minlength="6">
                @error('password')<small style="color:var(--red)">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Confirm New Password <span style="color:var(--red)">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-primary"><i class="fas fa-save"></i> Change Password</button>
        </form>
    </div>
</div>
@endsection

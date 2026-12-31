@extends('layouts.app')
@section('title', 'Reset Password')
@section('page-title', 'Reset Password')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h3><i class="fas fa-user-lock"></i> Reset Password for {{ $user->name }}</h3></div>
    <div class="card-body">
        <div style="margin-bottom:1rem;padding:.75rem;background:#f8fafc;border-radius:6px;font-size:.85rem">
            <strong>User:</strong> {{ $user->name }}<br>
            <strong>Role:</strong> {{ ucfirst($user->role) }}<br>
            <strong>Login:</strong> {{ $user->email }}
        </div>
        <form method="POST" action="{{ route('password.reset-user', $user) }}">
            @csrf
            <div class="form-group">
                <label>New Password <span style="color:var(--red)">*</span></label>
                <input type="password" name="password" class="form-control" required minlength="6">
                @error('password')<small style="color:var(--red)">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Confirm Password <span style="color:var(--red)">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-primary"><i class="fas fa-save"></i> Reset Password</button>
        </form>
    </div>
</div>
@endsection

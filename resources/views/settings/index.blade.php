@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-cogs"></i> School Settings</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <div class="form-group">
                <label>School Name</label>
                <input type="text" name="school_name" class="form-control" value="{{ $settings['school_name'] ?? 'Global Public Inter College' }}">
            </div>
            <div class="form-group">
                <label>School Address</label>
                <input type="text" name="school_address" class="form-control" value="{{ $settings['school_address'] ?? 'Gola Gokarannath, Lakhimpur Kheri, UP' }}">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="school_phone" class="form-control" value="{{ $settings['school_phone'] ?? '' }}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="school_email" class="form-control" value="{{ $settings['school_email'] ?? '' }}">
            </div>
            <div class="form-group">
                <label>Principal Name</label>
                <input type="text" name="principal_name" class="form-control" value="{{ $settings['principal_name'] ?? '' }}">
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

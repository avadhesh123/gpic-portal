@extends('layouts.app')
@section('title', 'Edit Staff')
@section('page-title', 'Edit Staff')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-edit"></i> Edit — {{ $staff->name }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('staff.update', $staff) }}">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" required value="{{ $staff->name }}"></div>
                <div class="form-group"><label>Designation *</label><input type="text" name="designation" class="form-control" required value="{{ $staff->designation }}"></div>
                <div class="form-group"><label>Gender</label><select name="gender" class="form-control"><option value="male" {{ $staff->gender=='male'?'selected':'' }}>Male</option><option value="female" {{ $staff->gender=='female'?'selected':'' }}>Female</option></select></div>
                <div class="form-group"><label>Qualification</label><input type="text" name="qualification" class="form-control" value="{{ $staff->qualification }}"></div>
                <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ $staff->phone }}"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ $staff->email }}"></div>
                <div class="form-group"><label>Salary</label><input type="number" name="salary" class="form-control" value="{{ $staff->salary }}"></div>
                <div class="form-group"><label>Active</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ $staff->is_active?'selected':'' }}>Yes</option>
                        <option value="0" {{ !$staff->is_active?'selected':'' }}>No</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2">{{ $staff->address }}</textarea></div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('staff.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

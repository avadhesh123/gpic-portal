@extends('layouts.app')
@section('title', 'Add Staff')
@section('page-title', 'Add Staff Member')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-user-plus"></i> New Staff</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Designation *</label><input type="text" name="designation" class="form-control" required placeholder="e.g. Teacher, Clerk"></div>
                <div class="form-group"><label>Gender</label><select name="gender" class="form-control"><option value="male">Male</option><option value="female">Female</option></select></div>
                <div class="form-group"><label>Qualification</label><input type="text" name="qualification" class="form-control" placeholder="e.g. M.Sc, B.Ed"></div>
                <div class="form-group"><label>Phone *</label><input type="text" name="phone" class="form-control" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                <div class="form-group"><label>Salary</label><input type="number" name="salary" class="form-control" placeholder="Monthly salary"></div>
                <div class="form-group"><label>Joining Date</label><input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}"></div>
            </div>
            <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save</button>
                <a href="{{ route('staff.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

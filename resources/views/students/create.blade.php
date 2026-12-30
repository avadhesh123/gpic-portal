@extends('layouts.app')
@section('title', 'Add Student')
@section('page-title', 'Add New Student')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-user-plus"></i> Student Registration</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label>Student Name *</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>
                <div class="form-group">
                    <label>Father's Name *</label>
                    <input type="text" name="father_name" class="form-control" required value="{{ old('father_name') }}">
                </div>
                <div class="form-group">
                    <label>Mother's Name</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}">
                </div>
                <div class="form-group">
                    <label>Gender *</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="{{ old('dob') }}">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label>Guardian Phone *</label>
                    <input type="text" name="guardian_phone" class="form-control" required value="{{ old('guardian_phone') }}">
                </div>
                <div class="form-group">
                    <label>Aadhar No</label>
                    <input type="text" name="aadhar" class="form-control" value="{{ old('aadhar') }}">
                </div>
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" id="classSelect" class="form-control" required onchange="loadSections(this.value)">
                        <option value="">Select Class</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Section *</label>
                    <select name="section_id" id="sectionSelect" class="form-control" required>
                        <option value="">Select section after class</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label>Family</label>
                    <select name="family_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($families ?? [] as $f)
                        <option value="{{ $f->id }}" {{ old('family_id') == $f->id ? 'selected' : '' }}>{{ $f->family_code }} - {{ $f->father_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Transport Route</label>
                    <select name="transport_route_id" class="form-control" id="routeSelect" onchange="loadStops(this.value)">
                        <option value="">-- None --</option>
                        @foreach($routes ?? [] as $r)
                        <option value="{{ $r->id }}" {{ old('transport_route_id') == $r->id ? 'selected' : '' }}>{{ $r->route_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Transport Stop</label>
                    <select name="transport_stop_id" class="form-control" id="stopSelect">
                        <option value="">-- Select Route First --</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error" style="margin-top:1rem">
    <ul style="margin:0;padding-left:1rem">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

@push('scripts')
<script>
function loadStops(routeId) {
    var sel = document.getElementById('stopSelect');
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!routeId) { sel.innerHTML = '<option value="">-- Select Route First --</option>'; return; }
    fetch('/api/transport-stops/' + routeId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            sel.innerHTML = '<option value="">-- Select Stop --</option>';
            data.forEach(function(s) { sel.innerHTML += '<option value="' + s.id + '">' + s.stop_name + ' (₹' + s.monthly_fee + '/mo)</option>'; });
        });
}
function loadSections(classId) {
    var sel = document.getElementById('sectionSelect');
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!classId) { sel.innerHTML = '<option value="">Select class first</option>'; return; }
    fetch('/api/sections/' + classId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            sel.innerHTML = '<option value="">Select Section</option>';
            data.forEach(function(s) {
                sel.innerHTML += '<option value="' + s.id + '">' + s.name + '</option>';
            });
        });
}
</script>
@endpush
@endsection

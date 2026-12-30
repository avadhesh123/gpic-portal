@extends('layouts.app')
@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-edit"></i> Edit — {{ $student->name }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group"><label>Student Name *</label><input type="text" name="name" class="form-control" required value="{{ $student->name }}"></div>
                <div class="form-group"><label>Father's Name *</label><input type="text" name="father_name" class="form-control" required value="{{ $student->father_name }}"></div>
                <div class="form-group"><label>Mother's Name</label><input type="text" name="mother_name" class="form-control" value="{{ $student->mother_name }}"></div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" class="form-control">
                        <option value="male" {{ $student->gender == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $student->gender == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ $student->gender == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="form-group"><label>DOB</label><input type="date" name="dob" class="form-control" value="{{ $student->dob ? $student->dob->format('Y-m-d') : '' }}"></div>
                <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ $student->phone }}"></div>
                <div class="form-group"><label>Guardian Phone *</label><input type="text" name="guardian_phone" class="form-control" required value="{{ $student->guardian_phone }}"></div>
                <div class="form-group"><label>Aadhar</label><input type="text" name="aadhar" class="form-control" value="{{ $student->aadhar }}"></div>
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required onchange="loadSections(this.value)">
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $student->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Section *</label>
                    <select name="section_id" id="sectionSelect" class="form-control" required>
                        @foreach($classes->firstWhere('id', $student->class_id)?->sections ?? [] as $sec)
                        <option value="{{ $sec->id }}" {{ $student->section_id == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="passed_out" {{ $student->status == 'passed_out' ? 'selected' : '' }}>Passed Out</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2">{{ $student->address }}</textarea></div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label>Family</label>
                    <select name="family_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($families ?? [] as $f)
                        <option value="{{ $f->id }}" {{ $student->family_id == $f->id ? 'selected' : '' }}>{{ $f->family_code }} - {{ $f->father_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Transport Route</label>
                    <select name="transport_route_id" class="form-control" id="routeSelect" onchange="loadStops(this.value)">
                        <option value="">-- None --</option>
                        @foreach($routes ?? [] as $r)
                        <option value="{{ $r->id }}" {{ $student->transport_route_id == $r->id ? 'selected' : '' }}>{{ $r->route_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Transport Stop</label>
                    <select name="transport_stop_id" class="form-control" id="stopSelect">
                        @if($student->transportStop)
                        <option value="{{ $student->transport_stop_id }}" selected>{{ $student->transportStop->stop_name }} (₹{{ $student->transportStop->monthly_fee }}/mo)</option>
                        @else
                        <option value="">-- Select Route First --</option>
                        @endif
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function loadStops(routeId) {
    var sel = document.getElementById('stopSelect');
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!routeId) { sel.innerHTML = '<option value="">-- Select Route First --</option>'; return; }
    fetch('/api/transport-stops/' + routeId).then(function(r){return r.json()}).then(function(data){
        sel.innerHTML = '<option value="">-- Select Stop --</option>';
        data.forEach(function(s){ sel.innerHTML += '<option value="'+s.id+'">'+s.stop_name+' (₹'+s.monthly_fee+'/mo)</option>'; });
    });
}
function loadSections(classId) {
    var sel = document.getElementById('sectionSelect');
    sel.innerHTML = '<option value="">Loading...</option>';
    fetch('/api/sections/' + classId).then(function(r){return r.json()}).then(function(data){
        sel.innerHTML = '';
        data.forEach(function(s){ sel.innerHTML += '<option value="'+s.id+'">'+s.name+'</option>'; });
    });
}
</script>
@endpush
@endsection

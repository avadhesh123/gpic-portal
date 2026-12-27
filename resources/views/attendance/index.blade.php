@extends('layouts.app')
@section('title', 'Attendance')
@section('page-title', 'Student Attendance')

@section('content')
{{-- Filter --}}
<div class="card" style="margin-bottom:1rem">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:end">
            <div class="form-group" style="margin:0">
                <label>Date</label>
                <input type="date" name="date" class="form-control" value="{{ $selectedDate }}">
            </div>
            <div class="form-group" style="margin:0">
                <label>Class</label>
                <select name="class_id" class="form-control" onchange="loadAttSections(this.value)">
                    <option value="">Select</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0">
                <label>Section</label>
                <select name="section_id" id="attSection" class="form-control">
                    <option value="">Select</option>
                    @if(request('class_id'))
                        @foreach($classes->firstWhere('id', request('class_id'))?->sections ?? [] as $sec)
                        <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Load</button>
        </form>
    </div>
</div>

@if($students->count() > 0)
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-check"></i> Mark Attendance — {{ $selectedDate }}</h3>
        <div>
            <button type="button" class="btn btn-success btn-sm" onclick="markAll('present')">All Present</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="markAll('absent')">All Absent</button>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="section_id" value="{{ request('section_id') }}">
            <table class="data-table">
                <thead><tr><th>#</th><th>Student</th><th>Adm No</th><th style="text-align:center">Present</th><th style="text-align:center">Absent</th><th style="text-align:center">Late</th></tr></thead>
                <tbody>
                @foreach($students as $i => $s)
                @php $st = $attendances[$s->id] ?? ''; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->admission_no }}</td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $s->id }}]" value="present" {{ $st == 'present' ? 'checked' : '' }} class="att-radio"></td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $s->id }}]" value="absent" {{ $st == 'absent' ? 'checked' : '' }} class="att-radio"></td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $s->id }}]" value="late" {{ $st == 'late' ? 'checked' : '' }} class="att-radio"></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            <div style="padding:1rem;text-align:right">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Attendance</button>
            </div>
        </form>
    </div>
</div>
@elseif(request('class_id'))
<div class="alert alert-info">No active students in this class/section.</div>
@endif

@push('scripts')
<script>
function loadAttSections(classId) {
    var sel = document.getElementById('attSection');
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!classId) return;
    fetch('/api/sections/' + classId).then(function(r){return r.json()}).then(function(data){
        sel.innerHTML = '<option value="">Select</option>';
        data.forEach(function(s){ sel.innerHTML += '<option value="'+s.id+'">'+s.name+'</option>'; });
    });
}
function markAll(status) {
    var radios = document.querySelectorAll('input.att-radio[value="'+status+'"]');
    radios.forEach(function(r){ r.checked = true; });
}
</script>
@endpush
@endsection

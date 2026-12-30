@extends('layouts.app')
@section('title', 'Add Exam Schedule')
@section('page-title', 'Add Schedule: ' . $exam->name)

@section('content')
<div class="card" style="max-width:900px">
    <div class="card-header"><h3><i class="fas fa-calendar-plus"></i> Add Subject Schedule</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('exams.schedule.store', $exam) }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1rem">
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Section</label>
                    <select name="section_id" class="form-control">
                        <option value="">All Sections</option>
                    </select>
                </div>
            </div>

            <h4 style="font-size:.9rem;margin-bottom:.5rem;color:#1a365d"><i class="fas fa-book"></i> Subjects</h4>
            <div style="overflow-x:auto">
                <table class="data-table" id="subjectTable">
                    <thead>
                        <tr>
                            <th>Subject Name *</th>
                            <th>Date *</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Total Marks *</th>
                            <th>Pass Marks *</th>
                            <th>Room</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="subjectRows">
                        <tr>
                            <td><input type="text" name="subjects[0][name]" class="form-control" required placeholder="Hindi"></td>
                            <td><input type="date" name="subjects[0][date]" class="form-control" required></td>
                            <td><input type="time" name="subjects[0][start_time]" class="form-control"></td>
                            <td><input type="time" name="subjects[0][end_time]" class="form-control"></td>
                            <td><input type="number" name="subjects[0][total_marks]" class="form-control" required value="100" min="1" style="width:80px"></td>
                            <td><input type="number" name="subjects[0][passing_marks]" class="form-control" required value="33" min="0" style="width:80px"></td>
                            <td><input type="text" name="subjects[0][room]" class="form-control" placeholder="-" style="width:70px"></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addSubjectRow()" style="margin:.5rem 0 1rem"><i class="fas fa-plus"></i> Add Subject</button>

            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Save Schedule</button>
                <a href="{{ route('exams.show', $exam) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var subIdx = 1;
function addSubjectRow() {
    var tbody = document.getElementById('subjectRows');
    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="subjects[${subIdx}][name]" class="form-control" required placeholder="Subject"></td>
        <td><input type="date" name="subjects[${subIdx}][date]" class="form-control" required></td>
        <td><input type="time" name="subjects[${subIdx}][start_time]" class="form-control"></td>
        <td><input type="time" name="subjects[${subIdx}][end_time]" class="form-control"></td>
        <td><input type="number" name="subjects[${subIdx}][total_marks]" class="form-control" required value="100" min="1" style="width:80px"></td>
        <td><input type="number" name="subjects[${subIdx}][passing_marks]" class="form-control" required value="33" min="0" style="width:80px"></td>
        <td><input type="text" name="subjects[${subIdx}][room]" class="form-control" placeholder="-" style="width:70px"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()" style="padding:.2rem .4rem"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    subIdx++;
}
</script>
@endpush
@endsection

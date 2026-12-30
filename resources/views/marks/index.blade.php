@extends('layouts.app')
@section('title', 'Marks Entry')
@section('page-title', 'Marks Entry')

@section('content')
<div class="card" style="margin-bottom:1rem">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end">
            <div class="form-group" style="margin:0;flex:1;min-width:150px">
                <label style="font-size:.8rem">Exam *</label>
                <select name="exam_id" class="form-control" required id="examSelect">
                    <option value="">-- Select Exam --</option>
                    @foreach($exams as $e)
                    <option value="{{ $e->id }}" {{ request('exam_id') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem">Class *</label>
                <select name="class_id" class="form-control" required id="classSelect">
                    <option value="">-- Class --</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem">Subject *</label>
                <select name="subject" class="form-control" required>
                    <option value="">-- Subject --</option>
                    @foreach($subjects as $sub)
                    <option value="{{ $sub }}" {{ request('subject') == $sub ? 'selected' : '' }}>{{ $sub }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" style="height:38px"><i class="fas fa-search"></i> Load</button>
        </form>
    </div>
</div>

@if($schedule && $students->isNotEmpty())
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0"><i class="fas fa-edit"></i> {{ request('subject') }} — Total: {{ $schedule->total_marks }} | Pass: {{ $schedule->passing_marks }}</h3>
        <span style="font-size:.85rem;color:#64748b">{{ $students->count() }} students</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('marks.store') }}">
            @csrf
            <input type="hidden" name="exam_schedule_id" value="{{ $schedule->id }}">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Adm No</th>
                            <th style="width:120px">Marks (/ {{ $schedule->total_marks }})</th>
                            <th>Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $s)
                        <tr id="row-{{ $s->id }}">
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $s->name }}</strong></td>
                            <td>{{ $s->admission_no }}</td>
                            <td>
                                <input type="number" name="marks[{{ $s->id }}][value]" class="form-control"
                                    id="marks-{{ $s->id }}" min="0" max="{{ $schedule->total_marks }}" step="0.5"
                                    value="{{ $s->existing_marks }}" placeholder="0"
                                    {{ $s->is_absent ? 'disabled' : '' }}
                                    style="width:100px">
                            </td>
                            <td>
                                <input type="checkbox" name="marks[{{ $s->id }}][absent]" value="1"
                                    {{ $s->is_absent ? 'checked' : '' }}
                                    onchange="document.getElementById('marks-{{ $s->id }}').disabled = this.checked; if(this.checked) document.getElementById('marks-{{ $s->id }}').value = '';">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Save Marks</button>
            </div>
        </form>
    </div>
</div>
@elseif(request('exam_id') && request('class_id') && request('subject'))
<div class="card" style="text-align:center;padding:2rem">
    <p style="color:#ef4444"><i class="fas fa-exclamation-triangle"></i> No schedule found for this combination. Please add an exam schedule first.</p>
</div>
@endif

@push('scripts')
<script>
// Auto-load subjects when exam+class change
document.getElementById('examSelect')?.addEventListener('change', () => document.querySelector('form[method=GET]').submit());
document.getElementById('classSelect')?.addEventListener('change', () => { if(document.getElementById('examSelect').value) document.querySelector('form[method=GET]').submit(); });
</script>
@endpush
@endsection

@extends('layouts.app')
@section('title', 'Create Paper')
@section('page-title', 'Create Question Paper')

@section('content')
{{-- Step 1: Filter questions --}}
<div class="card" style="margin-bottom:1rem">
    <div class="card-header"><h3><i class="fas fa-filter"></i> Step 1: Select Questions</h3></div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:end">
            <select name="class_id" class="form-control" style="width:auto" required>
                <option value="">Class</option>
                @foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
            <select name="subject" class="form-control" style="width:auto" required>
                <option value="">Subject</option>
                @foreach($subjects as $s)<option value="{{ $s }}" {{ request('subject') == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
            </select>
            <select name="question_type" class="form-control" style="width:auto">
                <option value="">All Types</option>
                <option value="mcq" {{ request('question_type')=='mcq'?'selected':'' }}>MCQ</option>
                <option value="short" {{ request('question_type')=='short'?'selected':'' }}>Short</option>
                <option value="long" {{ request('question_type')=='long'?'selected':'' }}>Long</option>
                <option value="fill_blank" {{ request('question_type')=='fill_blank'?'selected':'' }}>Fill Blank</option>
                <option value="true_false" {{ request('question_type')=='true_false'?'selected':'' }}>T/F</option>
            </select>
            <select name="difficulty" class="form-control" style="width:auto">
                <option value="">All Difficulty</option>
                <option value="easy" {{ request('difficulty')=='easy'?'selected':'' }}>Easy</option>
                <option value="medium" {{ request('difficulty')=='medium'?'selected':'' }}>Medium</option>
                <option value="hard" {{ request('difficulty')=='hard'?'selected':'' }}>Hard</option>
            </select>
            <input type="text" name="chapter" class="form-control" style="width:150px" placeholder="Chapter" value="{{ request('chapter') }}">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Load</button>
        </form>
    </div>
</div>

@if($questions->isNotEmpty())
{{-- Step 2: Select and create --}}
<form method="POST" action="{{ route('papers.store') }}">
    @csrf
    <input type="hidden" name="class_id" value="{{ request('class_id') }}">
    <input type="hidden" name="subject" value="{{ request('subject') }}">

    <div class="card" style="margin-bottom:1rem">
        <div class="card-header"><h3><i class="fas fa-file-alt"></i> Step 2: Paper Details</h3></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:.75rem">
                <div class="form-group" style="margin:0"><label>Title *</label><input type="text" name="title" class="form-control" required placeholder="e.g. Half Yearly - Hindi - Class 5"></div>
                <div class="form-group" style="margin:0"><label>Total Marks *</label><input type="number" name="total_marks" class="form-control" required value="100" min="1"></div>
                <div class="form-group" style="margin:0"><label>Duration (min) *</label><input type="number" name="duration_minutes" class="form-control" required value="180" min="1"></div>
                <div class="form-group" style="margin:0"><label>Exam</label>
                    <select name="exam_id" class="form-control"><option value="">--</option>
                    @foreach($exams as $e)<option value="{{ $e->id }}">{{ $e->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Instructions</label><textarea name="instructions" class="form-control" rows="2" placeholder="Attempt all questions. Each question carries marks as indicated.">Attempt all questions. Each question carries marks as indicated.</textarea></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 style="margin:0"><i class="fas fa-check-square"></i> Step 3: Pick Questions ({{ $questions->count() }} available)</h3>
            <label style="font-size:.8rem"><input type="checkbox" onclick="toggleAll(this)"> Select All</label>
        </div>
        <div class="card-body" style="padding:.5rem">
            @foreach($questions->groupBy('question_type') as $type => $group)
            <h4 style="font-size:.85rem;color:#1a365d;margin:.75rem .5rem .25rem;text-transform:uppercase">{{ str_replace('_',' ',$type) }} ({{ $group->count() }})</h4>
            @foreach($group as $q)
            <div style="display:flex;gap:.5rem;align-items:start;padding:.4rem .5rem;border-bottom:1px solid #f1f5f9">
                <input type="checkbox" name="question_ids[]" value="{{ $q->id }}" style="margin-top:.3rem">
                <div style="flex:1;font-size:.85rem">
                    <strong>{{ $q->question_text }}</strong>
                    @if($q->question_type == 'mcq')
                    <span style="color:#64748b;font-size:.75rem"> [A:{{ $q->option_a }} B:{{ $q->option_b }} C:{{ $q->option_c }} D:{{ $q->option_d }}]</span>
                    @endif
                </div>
                <input type="number" name="question_marks[{{ $q->id }}]" value="{{ $q->marks }}" min="0.5" step="0.5" style="width:60px" class="form-control">
                <span style="font-size:.7rem;color:#94a3b8;white-space:nowrap">{{ ucfirst($q->difficulty) }}</span>
            </div>
            @endforeach
            @endforeach
        </div>
        <div style="padding:.75rem 1rem;border-top:1px solid #e2e8f0">
            <button class="btn btn-success"><i class="fas fa-save"></i> Create Paper</button>
        </div>
    </div>
</form>
@endif

{{-- Auto-Generate Section --}}
<div class="card" style="margin-top:1.5rem">
    <div class="card-header"><h3><i class="fas fa-magic"></i> Auto-Generate Paper</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('papers.auto') }}">
            @csrf
            <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:.75rem">
                <div class="form-group" style="margin:0"><label>Title *</label><input type="text" name="title" class="form-control" required placeholder="Auto Paper Title"></div>
                <div class="form-group" style="margin:0"><label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        @foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0"><label>Subject *</label>
                    <select name="subject" class="form-control" required>
                        @foreach($subjects as $s)<option value="{{ $s }}" {{ request('subject')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem;margin-top:.5rem">
                <div class="form-group" style="margin:0"><label>Total Marks</label><input type="number" name="total_marks" class="form-control" required value="100"></div>
                <div class="form-group" style="margin:0"><label>Duration (min)</label><input type="number" name="duration_minutes" class="form-control" required value="180"></div>
                <div class="form-group" style="margin:0"><label>Exam</label>
                    <select name="exam_id" class="form-control"><option value="">--</option>
                    @foreach($exams as $e)<option value="{{ $e->id }}">{{ $e->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Instructions</label><textarea name="instructions" class="form-control" rows="1">Attempt all questions.</textarea></div>

            <h4 style="font-size:.85rem;margin:.5rem 0">Distribution (questions per type):</h4>
            <div id="distRows">
                <div style="display:flex;gap:.5rem;margin-bottom:.5rem;align-items:center">
                    <select name="distribution[0][type]" class="form-control" style="width:auto">
                        <option value="mcq">MCQ</option><option value="short">Short</option><option value="long">Long</option><option value="fill_blank">Fill Blank</option><option value="true_false">T/F</option>
                    </select>
                    <input type="number" name="distribution[0][count]" class="form-control" style="width:80px" placeholder="Count" value="10" min="1">
                    <span style="font-size:.8rem;color:#64748b">× </span>
                    <input type="number" name="distribution[0][marks_each]" class="form-control" style="width:80px" placeholder="Marks" value="1" min="0.5" step="0.5">
                    <span style="font-size:.8rem;color:#64748b">marks each</span>
                </div>
                <div style="display:flex;gap:.5rem;margin-bottom:.5rem;align-items:center">
                    <select name="distribution[1][type]" class="form-control" style="width:auto">
                        <option value="mcq">MCQ</option><option value="short" selected>Short</option><option value="long">Long</option><option value="fill_blank">Fill Blank</option><option value="true_false">T/F</option>
                    </select>
                    <input type="number" name="distribution[1][count]" class="form-control" style="width:80px" value="5" min="1">
                    <span style="font-size:.8rem;color:#64748b">× </span>
                    <input type="number" name="distribution[1][marks_each]" class="form-control" style="width:80px" value="3" min="0.5" step="0.5">
                    <span style="font-size:.8rem;color:#64748b">marks each</span>
                </div>
                <div style="display:flex;gap:.5rem;margin-bottom:.5rem;align-items:center">
                    <select name="distribution[2][type]" class="form-control" style="width:auto">
                        <option value="mcq">MCQ</option><option value="short">Short</option><option value="long" selected>Long</option><option value="fill_blank">Fill Blank</option><option value="true_false">T/F</option>
                    </select>
                    <input type="number" name="distribution[2][count]" class="form-control" style="width:80px" value="5" min="1">
                    <span style="font-size:.8rem;color:#64748b">× </span>
                    <input type="number" name="distribution[2][marks_each]" class="form-control" style="width:80px" value="5" min="0.5" step="0.5">
                    <span style="font-size:.8rem;color:#64748b">marks each</span>
                </div>
            </div>
            <button class="btn btn-primary"><i class="fas fa-magic"></i> Auto-Generate</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleAll(cb) { document.querySelectorAll('input[name="question_ids[]"]').forEach(c => c.checked = cb.checked); }
</script>
@endpush
@endsection

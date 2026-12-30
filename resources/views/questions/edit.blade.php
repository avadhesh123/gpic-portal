@extends('layouts.app')
@section('title', 'Edit Question')
@section('page-title', 'Edit Question')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-edit"></i> Edit Question</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('questions.update', $question) }}">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group"><label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        @foreach($classes as $c)<option value="{{ $c->id }}" {{ $question->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group"><label>Subject *</label><input type="text" name="subject" class="form-control" required value="{{ $question->subject }}"></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group"><label>Chapter</label><input type="text" name="chapter" class="form-control" value="{{ $question->chapter }}"></div>
                <div class="form-group"><label>Type *</label>
                    <select name="question_type" class="form-control" required id="qType" onchange="toggleMCQ()">
                        @foreach(['mcq'=>'MCQ','short'=>'Short','long'=>'Long','fill_blank'=>'Fill Blank','true_false'=>'True/False'] as $k=>$v)
                        <option value="{{ $k }}" {{ $question->question_type == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Question *</label><textarea name="question_text" class="form-control" rows="3" required>{{ $question->question_text }}</textarea></div>
            <div id="mcqOptions">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                    <div class="form-group"><label>A</label><input type="text" name="option_a" class="form-control" value="{{ $question->option_a }}"></div>
                    <div class="form-group"><label>B</label><input type="text" name="option_b" class="form-control" value="{{ $question->option_b }}"></div>
                    <div class="form-group"><label>C</label><input type="text" name="option_c" class="form-control" value="{{ $question->option_c }}"></div>
                    <div class="form-group"><label>D</label><input type="text" name="option_d" class="form-control" value="{{ $question->option_d }}"></div>
                </div>
            </div>
            <div class="form-group"><label>Answer</label><input type="text" name="correct_answer" class="form-control" value="{{ $question->correct_answer }}"></div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem">
                <div class="form-group"><label>Marks *</label><input type="number" name="marks" class="form-control" required value="{{ $question->marks }}" min="0.5" step="0.5"></div>
                <div class="form-group"><label>Difficulty *</label>
                    <select name="difficulty" class="form-control" required>
                        @foreach(['easy','medium','hard'] as $d)<option value="{{ $d }}" {{ $question->difficulty == $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group"><label>Taxonomy</label>
                    <select name="taxonomy" class="form-control">
                        <option value="">--</option>
                        @foreach(['remember','understand','apply','analyze'] as $t)<option value="{{ $t }}" {{ $question->taxonomy == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('questions.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function toggleMCQ() { document.getElementById('mcqOptions').style.display = document.getElementById('qType').value === 'mcq' ? 'block' : 'none'; }
toggleMCQ();
</script>
@endpush
@endsection

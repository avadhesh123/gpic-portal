@extends('layouts.app')
@section('title', 'Add Question')
@section('page-title', 'Add Question')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-question-circle"></i> New Question</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('questions.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">--</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" name="subject" class="form-control" required value="{{ old('subject') }}" placeholder="Hindi, English, Maths...">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Chapter</label>
                    <input type="text" name="chapter" class="form-control" value="{{ old('chapter') }}" placeholder="Chapter name or number">
                </div>
                <div class="form-group">
                    <label>Question Type *</label>
                    <select name="question_type" class="form-control" required id="qType" onchange="toggleMCQ()">
                        <option value="mcq" {{ old('question_type') == 'mcq' ? 'selected' : '' }}>MCQ</option>
                        <option value="short" {{ old('question_type','short') == 'short' ? 'selected' : '' }}>Short Answer</option>
                        <option value="long" {{ old('question_type') == 'long' ? 'selected' : '' }}>Long Answer</option>
                        <option value="fill_blank" {{ old('question_type') == 'fill_blank' ? 'selected' : '' }}>Fill in the Blank</option>
                        <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Question Text *</label>
                <textarea name="question_text" class="form-control" rows="3" required placeholder="Type your question here...">{{ old('question_text') }}</textarea>
            </div>

            <div id="mcqOptions" style="display:none">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                    <div class="form-group"><label>Option A</label><input type="text" name="option_a" class="form-control" value="{{ old('option_a') }}"></div>
                    <div class="form-group"><label>Option B</label><input type="text" name="option_b" class="form-control" value="{{ old('option_b') }}"></div>
                    <div class="form-group"><label>Option C</label><input type="text" name="option_c" class="form-control" value="{{ old('option_c') }}"></div>
                    <div class="form-group"><label>Option D</label><input type="text" name="option_d" class="form-control" value="{{ old('option_d') }}"></div>
                </div>
            </div>

            <div class="form-group">
                <label>Correct Answer</label>
                <input type="text" name="correct_answer" class="form-control" value="{{ old('correct_answer') }}" placeholder="For MCQ: A/B/C/D. For others: short answer text">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Marks *</label>
                    <input type="number" name="marks" class="form-control" required value="{{ old('marks', 1) }}" min="0.5" step="0.5">
                </div>
                <div class="form-group">
                    <label>Difficulty *</label>
                    <select name="difficulty" class="form-control" required>
                        <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ old('difficulty','medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ old('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Bloom's Taxonomy</label>
                    <select name="taxonomy" class="form-control">
                        <option value="">--</option>
                        <option value="remember" {{ old('taxonomy') == 'remember' ? 'selected' : '' }}>Remember</option>
                        <option value="understand" {{ old('taxonomy') == 'understand' ? 'selected' : '' }}>Understand</option>
                        <option value="apply" {{ old('taxonomy') == 'apply' ? 'selected' : '' }}>Apply</option>
                        <option value="analyze" {{ old('taxonomy') == 'analyze' ? 'selected' : '' }}>Analyze</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Save Question</button>
                <a href="{{ route('questions.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleMCQ() {
    document.getElementById('mcqOptions').style.display = document.getElementById('qType').value === 'mcq' ? 'block' : 'none';
}
toggleMCQ();
</script>
@endpush
@endsection

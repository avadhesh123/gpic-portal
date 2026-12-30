@extends('layouts.app')
@section('title', 'Question Bank')
@section('page-title', 'Question Bank')

@section('content')
<div class="card" style="margin-bottom:1rem">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:end">
            <select name="class_id" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Classes</option>
                @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="subject" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Subjects</option>
                @foreach($subjects as $s)
                <option value="{{ $s }}" {{ request('subject') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <select name="question_type" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="mcq" {{ request('question_type') == 'mcq' ? 'selected' : '' }}>MCQ</option>
                <option value="short" {{ request('question_type') == 'short' ? 'selected' : '' }}>Short</option>
                <option value="long" {{ request('question_type') == 'long' ? 'selected' : '' }}>Long</option>
                <option value="fill_blank" {{ request('question_type') == 'fill_blank' ? 'selected' : '' }}>Fill Blank</option>
                <option value="true_false" {{ request('question_type') == 'true_false' ? 'selected' : '' }}>True/False</option>
            </select>
            <select name="difficulty" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Difficulty</option>
                <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
            </select>
            <input type="text" name="search" class="form-control" style="width:200px" placeholder="Search question..." value="{{ request('search') }}">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            @if(auth()->user()->canCreate('question_bank'))
            <a href="{{ route('questions.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Add Question</a>
            <a href="{{ route('questions.import') }}" class="btn btn-outline btn-sm"><i class="fas fa-upload"></i> CSV Import</a>
            @endif
        </form>
    </div>
</div>

<div style="margin-bottom:.5rem;color:#64748b;font-size:.85rem">{{ $questions->total() }} questions found</div>

@foreach($questions as $q)
<div class="card" style="margin-bottom:.75rem">
    <div class="card-body" style="padding:.75rem 1rem">
        <div style="display:flex;justify-content:space-between;align-items:start;gap:.5rem">
            <div style="flex:1">
                <div style="font-size:.75rem;color:#64748b;margin-bottom:.25rem">
                    @php $typeColors = ['mcq'=>'#3b82f6','short'=>'#f59e0b','long'=>'#8b5cf6','fill_blank'=>'#10b981','true_false'=>'#ec4899']; @endphp
                    <span style="background:{{ $typeColors[$q->question_type] ?? '#94a3b8' }};color:#fff;padding:.1rem .4rem;border-radius:.75rem;font-size:.7rem">{{ strtoupper(str_replace('_',' ',$q->question_type)) }}</span>
                    <span style="margin-left:.25rem">{{ $q->subject }}</span>
                    @if($q->chapter) <span>· {{ $q->chapter }}</span> @endif
                    <span>· {{ ucfirst($q->difficulty) }}</span>
                    <span>· {{ $q->marks }} marks</span>
                    @if($q->taxonomy) <span>· {{ ucfirst($q->taxonomy) }}</span> @endif
                </div>
                <div style="font-size:.9rem"><strong>{{ $q->question_text }}</strong></div>
                @if($q->question_type == 'mcq')
                <div style="font-size:.8rem;color:#475569;margin-top:.25rem;display:grid;grid-template-columns:1fr 1fr;gap:.15rem">
                    <span>A) {{ $q->option_a }}</span>
                    <span>B) {{ $q->option_b }}</span>
                    <span>C) {{ $q->option_c }}</span>
                    <span>D) {{ $q->option_d }}</span>
                </div>
                @if($q->correct_answer)
                <div style="font-size:.75rem;color:#10b981;margin-top:.15rem"><i class="fas fa-check"></i> Answer: {{ $q->correct_answer }}</div>
                @endif
                @endif
            </div>
            <div style="display:flex;gap:.25rem">
                @if(auth()->user()->canEdit('question_bank'))
                <a href="{{ route('questions.edit', $q) }}" class="btn btn-outline btn-sm" style="padding:.2rem .4rem"><i class="fas fa-edit"></i></a>
                @endif
                @if(auth()->user()->canDelete('question_bank'))
                <form method="POST" action="{{ route('questions.destroy', $q) }}" onsubmit="return confirm('Delete?')" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" style="padding:.2rem .4rem"><i class="fas fa-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

{{ $questions->withQueryString()->links() }}
@endsection

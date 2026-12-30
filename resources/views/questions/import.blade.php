@extends('layouts.app')
@section('title', 'Import Questions')
@section('page-title', 'Import Questions from CSV')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-upload"></i> CSV Import</h3></div>
    <div class="card-body">
        <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:.5rem;padding:.75rem 1rem;margin-bottom:1rem;font-size:.8rem;color:#0369a1">
            <strong>CSV Format:</strong> chapter, question_text, question_type, option_a, option_b, option_c, option_d, correct_answer, marks, difficulty, taxonomy<br>
            <strong>Types:</strong> mcq, short, long, fill_blank, true_false<br>
            <strong>Difficulty:</strong> easy, medium, hard
        </div>

        <form method="POST" action="{{ route('questions.import.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group"><label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">--</option>
                        @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group"><label>Subject *</label><input type="text" name="subject" class="form-control" required placeholder="Hindi"></div>
            </div>
            <div class="form-group"><label>CSV File *</label><input type="file" name="file" class="form-control" required accept=".csv,.txt"></div>
            <button class="btn btn-success"><i class="fas fa-upload"></i> Import</button>
        </form>
    </div>
</div>
@endsection

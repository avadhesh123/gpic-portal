@extends('layouts.app')
@section('title', 'Edit Exam')
@section('page-title', 'Edit Exam')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-edit"></i> Edit: {{ $exam->name }}</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('exams.update', $exam) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Exam Name *</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $exam->name) }}">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Exam Type *</label>
                    <select name="exam_type" class="form-control" required>
                        <option value="unit_test" {{ $exam->exam_type == 'unit_test' ? 'selected' : '' }}>Unit Test</option>
                        <option value="half_yearly" {{ $exam->exam_type == 'half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                        <option value="annual" {{ $exam->exam_type == 'annual' ? 'selected' : '' }}>Annual</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="upcoming" {{ $exam->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="ongoing" {{ $exam->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ $exam->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $exam->start_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $exam->end_date?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $exam->description) }}</textarea>
            </div>

            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('exams.show', $exam) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>

        @if(auth()->user()->canDelete('exams'))
        <form method="POST" action="{{ route('exams.destroy', $exam) }}" style="margin-top:1rem" onsubmit="return confirm('Delete this exam and all its schedules/marks?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete Exam</button>
        </form>
        @endif
    </div>
</div>
@endsection

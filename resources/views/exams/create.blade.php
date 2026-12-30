@extends('layouts.app')
@section('title', 'Create Exam')
@section('page-title', 'Create Exam')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-clipboard-list"></i> New Exam</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('exams.store') }}">
            @csrf
            <div class="form-group">
                <label>Exam Name *</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="e.g. Half Yearly Exam 2026-27">
            </div>

            <div class="form-group">
                <label>Exam Type *</label>
                <select name="exam_type" class="form-control" required>
                    <option value="unit_test" {{ old('exam_type') == 'unit_test' ? 'selected' : '' }}>Unit Test</option>
                    <option value="half_yearly" {{ old('exam_type') == 'half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                    <option value="annual" {{ old('exam_type') == 'annual' ? 'selected' : '' }}>Annual</option>
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Optional notes about this exam">{{ old('description') }}</textarea>
            </div>

            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Create Exam</button>
                <a href="{{ route('exams.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

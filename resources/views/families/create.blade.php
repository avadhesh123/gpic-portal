@extends('layouts.app')
@section('title', 'Create Family')
@section('page-title', 'Create Family Group')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-users"></i> New Family</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('families.store') }}">
            @csrf
            <div class="form-group"><label>Family Code *</label><input type="text" name="family_code" class="form-control" required value="{{ old('family_code', 'FAM-' . str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT)) }}"></div>
            <div class="form-group"><label>Father's Name *</label><input type="text" name="father_name" class="form-control" required value="{{ old('father_name') }}"></div>
            <div class="form-group"><label>Mother's Name</label><input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}"></div>
            <div class="form-group"><label>Guardian Name</label><input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}"></div>
            <div class="form-group"><label>Guardian Phone</label><input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone') }}"></div>
            <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea></div>

            <div class="form-group">
                <label>Link Students (Siblings)</label>
                <select name="student_ids[]" class="form-control" multiple style="min-height:120px">
                    @foreach($unlinkedStudents as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} - {{ $s->class->name ?? 'N/A' }} ({{ $s->admission_no }})</option>
                    @endforeach
                </select>
                <small style="color:var(--text-muted)">Hold Ctrl/Cmd to select multiple students</small>
            </div>

            <div style="display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Create Family</button>
                <a href="{{ route('families.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

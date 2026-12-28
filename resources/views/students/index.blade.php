@extends('layouts.app')
@section('title', 'Students')
@section('page-title', 'Students')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap">
        <select name="class_id" class="form-control" style="width:auto" onchange="this.form.submit()">
            <option value="">All Classes</option>
            @foreach($classes as $c)
            <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <input type="text" name="search" class="form-control" style="width:220px" placeholder="Search name / admission no..." value="{{ request('search') }}">
        <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
    </form>
    <div style="display:flex;gap:.5rem">
        <a href="{{ route('students.exportCsv') }}" class="btn btn-outline btn-sm"><i class="fas fa-download"></i> CSV Export</a>
        <a href="{{ route('students.import') }}" class="btn btn-outline btn-sm"><i class="fas fa-upload"></i> CSV Import</a>
        <a href="{{ route('students.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Add Student</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-graduate"></i> Student List ({{ $students->total() }})</h3>
    </div>
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Adm No</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td><strong>{{ $s->admission_no }}</strong></td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->father_name }}</td>
                    <td>{{ $s->class->name ?? '-' }}</td>
                    <td>{{ $s->section->name ?? '-' }}</td>
                    <td>{{ $s->phone ?: $s->guardian_phone ?: '-' }}</td>
                    <td><span class="badge-status {{ $s->status == 'active' ? 'badge-present' : 'badge-absent' }}">{{ ucfirst($s->status) }}</span></td>
                    <td>
                        <a href="{{ route('students.show', $s) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('students.edit', $s) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted)">No students found. <a href="{{ route('students.create') }}">Add first student</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:1rem">{{ $students->withQueryString()->links('pagination') }}</div>
@endsection

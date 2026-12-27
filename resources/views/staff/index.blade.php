@extends('layouts.app')
@section('title', 'Staff')
@section('page-title', 'Staff Directory')

@section('content')
<div style="text-align:right;margin-bottom:1rem">
    <a href="{{ route('staff.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Add Staff</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead><tr><th>Emp ID</th><th>Name</th><th>Designation</th><th>Qualification</th><th>Phone</th><th>Salary</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($staff as $s)
            <tr>
                <td><strong>{{ $s->employee_id }}</strong></td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->designation }}</td>
                <td>{{ $s->qualification ?: '-' }}</td>
                <td>{{ $s->phone }}</td>
                <td>₹{{ number_format($s->salary ?? 0) }}</td>
                <td><a href="{{ route('staff.edit', $s) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--text-muted)">No staff added. <a href="{{ route('staff.create') }}">Add staff member</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

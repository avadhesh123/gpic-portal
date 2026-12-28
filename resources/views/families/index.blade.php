@extends('layouts.app')
@section('title', 'Families')
@section('page-title', 'Families / Siblings')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <form method="GET" style="display:flex;gap:.5rem">
        <input type="text" name="search" class="form-control" style="width:220px" placeholder="Search father name / code..." value="{{ request('search') }}">
        <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('families.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Create Family</a>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-users-cog"></i> Families ({{ $families->total() }})</h3></div>
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead><tr><th>Code</th><th>Father</th><th>Mother</th><th>Phone</th><th>Children</th><th>Details</th></tr></thead>
            <tbody>
            @forelse($families as $f)
            <tr>
                <td><strong>{{ $f->family_code }}</strong></td>
                <td>{{ $f->father_name }}</td>
                <td>{{ $f->mother_name ?: '-' }}</td>
                <td>{{ $f->guardian_phone ?: '-' }}</td>
                <td>
                    @foreach($f->students as $s)
                    <span class="badge-status badge-present" style="margin:.1rem">{{ $s->name }} ({{ $s->class->name ?? '?' }})</span>
                    @endforeach
                </td>
                <td><a href="{{ route('families.show', $f) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">No families created. <a href="{{ route('families.create') }}">Link siblings</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:1rem">{{ $families->withQueryString()->links('pagination') }}</div>
@endsection

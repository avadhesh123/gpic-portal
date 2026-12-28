@extends('layouts.app')
@section('title', 'Family - ' . $family->family_code)
@section('page-title', 'Family Details')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-home"></i> {{ $family->family_code }}</h3></div>
        <div class="card-body">
            <table style="width:100%">
                <tr><td style="padding:.3rem;color:var(--text-light);width:40%">Father</td><td style="padding:.3rem"><strong>{{ $family->father_name }}</strong></td></tr>
                <tr><td style="padding:.3rem;color:var(--text-light)">Mother</td><td style="padding:.3rem">{{ $family->mother_name ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--text-light)">Guardian</td><td style="padding:.3rem">{{ $family->guardian_name ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--text-light)">Phone</td><td style="padding:.3rem">{{ $family->guardian_phone ?: '-' }}</td></tr>
                <tr><td style="padding:.3rem;color:var(--text-light)">Address</td><td style="padding:.3rem">{{ $family->address ?: '-' }}</td></tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3><i class="fas fa-child"></i> Children ({{ $family->students->count() }})</h3></div>
        <div class="card-body" style="padding:0">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Class</th><th>Adm No</th><th>Dues</th><th></th></tr></thead>
                <tbody>
                @forelse($family->students as $s)
                <tr>
                    <td><a href="{{ route('students.show', $s) }}">{{ $s->name }}</a></td>
                    <td>{{ $s->class->name ?? '-' }}</td>
                    <td>{{ $s->admission_no }}</td>
                    <td style="color:{{ $s->totalDue() > 0 ? 'var(--red)' : 'var(--green)' }}">₹{{ number_format($s->totalDue()) }}</td>
                    <td>
                        <form method="POST" action="{{ route('families.unlink', [$family, $s]) }}" style="display:inline" onsubmit="return confirm('Remove from family?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline btn-sm" style="padding:.15rem .3rem;font-size:.65rem">Unlink</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:1rem">No children linked</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Total Dues --}}
@if($family->students->count() > 0)
<div class="card" style="margin-top:1rem">
    <div class="card-body" style="display:flex;justify-content:space-between;align-items:center">
        <span><strong>Total Family Dues:</strong></span>
        <span style="font-size:1.3rem;font-weight:700;color:{{ $family->totalDues() > 0 ? 'var(--red)' : 'var(--green)' }}">₹{{ number_format($family->totalDues()) }}</span>
    </div>
</div>
@endif

{{-- Link More Students --}}
<div class="card" style="margin-top:1rem">
    <div class="card-header"><h3>Link More Students</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('families.link', $family) }}" style="display:flex;gap:.5rem;align-items:end">
            @csrf
            <div style="flex:1">
                <select name="student_id" class="form-control" required>
                    <option value="">-- Select Student --</option>
                    @foreach($unlinkedStudents as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} - {{ $s->class->name ?? 'N/A' }} ({{ $s->admission_no }})</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary btn-sm"><i class="fas fa-link"></i> Link</button>
        </form>
    </div>
</div>

<div style="margin-top:1rem"><a href="{{ route('families.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
@endsection

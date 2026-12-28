@extends('layouts.app')
@section('title', $student->name)
@section('page-title', 'Student Profile')

@section('content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1rem;max-width:900px">
    <div class="card">
        <div class="card-body" style="text-align:center">
            <div style="width:80px;height:80px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;margin-bottom:.8rem">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
            <h3 style="font-size:1rem;margin-bottom:.3rem">{{ $student->name }}</h3>
            <p style="color:var(--text-muted);font-size:.75rem">{{ $student->admission_no }}</p>
            <span class="badge-status {{ $student->status == 'active' ? 'badge-present' : 'badge-absent' }}">{{ ucfirst($student->status) }}</span>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Details</h3></div>
        <div class="card-body">
            <table style="width:100%;font-size:.85rem">
                <tr><td style="padding:.4rem;color:var(--text-light);width:140px">Father</td><td style="padding:.4rem">{{ $student->father_name }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Mother</td><td style="padding:.4rem">{{ $student->mother_name ?: '-' }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Class</td><td style="padding:.4rem">{{ $student->class->name ?? '-' }} — {{ $student->section->name ?? '' }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Gender</td><td style="padding:.4rem">{{ ucfirst($student->gender) }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">DOB</td><td style="padding:.4rem">{{ $student->dob ? $student->dob->format('d M Y') : '-' }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Phone</td><td style="padding:.4rem">{{ $student->phone ?: $student->guardian_phone ?: '-' }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Address</td><td style="padding:.4rem">{{ $student->address ?: '-' }}</td></tr>
                <tr><td style="padding:.4rem;color:var(--text-light)">Admitted</td><td style="padding:.4rem">{{ $student->admission_date ? $student->admission_date->format('d M Y') : '-' }}</td></tr>
            </table>
        </div>
    </div>
</div>
{{-- Transport Info --}}
@if($student->transportRoute)
<div class="card" style="margin-top:1rem;max-width:900px">
    <div class="card-header"><h3><i class="fas fa-bus"></i> Transport</h3></div>
    <div class="card-body" style="font-size:.85rem">
        <strong>Route:</strong> {{ $student->transportRoute->route_name }}
        @if($student->transportStop)
        &nbsp;|&nbsp; <strong>Stop:</strong> {{ $student->transportStop->stop_name }} (₹{{ number_format($student->transportStop->monthly_fee) }}/mo)
        @endif
        @if($student->transportRoute->vehicle_number)
        &nbsp;|&nbsp; <strong>Vehicle:</strong> {{ $student->transportRoute->vehicle_number }}
        @endif
    </div>
</div>
@endif

{{-- Siblings --}}
@if($student->family)
<div class="card" style="margin-top:1rem;max-width:900px">
    <div class="card-header"><h3><i class="fas fa-users"></i> Siblings ({{ $student->family->family_code }})</h3></div>
    <div class="card-body" style="padding:0">
        <table class="data-table" style="font-size:.85rem">
            <thead><tr><th>Name</th><th>Class</th><th>Adm No</th><th>Dues</th></tr></thead>
            <tbody>
            @foreach($student->family->students as $sibling)
            <tr style="{{ $sibling->id == $student->id ? 'background:#f0f9ff' : '' }}">
                <td>{{ $sibling->id == $student->id ? '→ ' : '' }}<a href="{{ route('students.show', $sibling) }}">{{ $sibling->name }}</a></td>
                <td>{{ $sibling->class->name ?? '-' }}</td>
                <td>{{ $sibling->admission_no }}</td>
                <td style="color:{{ $sibling->totalDue() > 0 ? 'var(--red)' : 'var(--green)' }}">₹{{ number_format($sibling->totalDue()) }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div style="margin-top:1rem">
    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
    <a href="{{ route('students.index') }}" class="btn btn-outline btn-sm">← Back</a>
</div>
@endsection

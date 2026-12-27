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
<div style="margin-top:1rem">
    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
    <a href="{{ route('students.index') }}" class="btn btn-outline btn-sm">← Back</a>
</div>
@endsection

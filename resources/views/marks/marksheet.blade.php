@extends('layouts.app')
@section('title', 'Marksheet - ' . $student->name)
@section('page-title', 'Marksheet')

@section('content')
<div style="text-align:right;margin-bottom:1rem">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Print</button>
    <a href="{{ route('marks.results', ['exam_id' => $exam->id]) }}" class="btn btn-outline btn-sm">← Back</a>
</div>

<div class="card" id="marksheet" style="max-width:800px;margin:0 auto">
    <div style="text-align:center;padding:1.5rem 1rem .5rem;border-bottom:3px double #1a365d">
        @if($school->logo_path)
        <img src="{{ asset('storage/' . $school->logo_path) }}" style="height:60px;margin-bottom:.5rem" alt="Logo">
        @endif
        <h2 style="margin:0;color:#1a365d;font-size:1.3rem">{{ $school->name ?? 'School' }}</h2>
        <p style="margin:0;color:#64748b;font-size:.85rem">{{ $school->city ?? '' }}{{ $school->address ? ', ' . $school->address : '' }}</p>
        <h3 style="margin:.75rem 0 .25rem;font-size:1.1rem;color:#dc2626">{{ $exam->name }}</h3>
        <p style="margin:0;color:#64748b;font-size:.8rem">
            {{ str_replace('_', ' ', ucwords($exam->exam_type, '_')) }}
            @if($exam->start_date) | {{ $exam->start_date->format('M Y') }} @endif
        </p>
    </div>

    <div style="padding:1rem;display:grid;grid-template-columns:1fr 1fr;gap:.5rem;font-size:.85rem;border-bottom:1px solid #e2e8f0">
        <div><strong>Name:</strong> {{ $student->name }}</div>
        <div><strong>Admission No:</strong> {{ $student->admission_no }}</div>
        <div><strong>Class:</strong> {{ $student->class->name ?? '-' }}</div>
        <div><strong>Father:</strong> {{ $student->father_name }}</div>
        <div><strong>DOB:</strong> {{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : '-' }}</div>
        <div><strong>Gender:</strong> {{ ucfirst($student->gender ?? '-') }}</div>
    </div>

    <div style="padding:1rem">
        <table style="width:100%;border-collapse:collapse;font-size:.85rem">
            <thead>
                <tr style="background:#1a365d;color:#fff">
                    <th style="padding:.5rem;text-align:left;border:1px solid #334155">#</th>
                    <th style="padding:.5rem;text-align:left;border:1px solid #334155">Subject</th>
                    <th style="padding:.5rem;text-align:center;border:1px solid #334155">Total Marks</th>
                    <th style="padding:.5rem;text-align:center;border:1px solid #334155">Pass Marks</th>
                    <th style="padding:.5rem;text-align:center;border:1px solid #334155">Obtained</th>
                    <th style="padding:.5rem;text-align:center;border:1px solid #334155">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $i => $sch)
                @php
                    $mark = $marks[$sch->id] ?? null;
                    $obtained = $mark && !$mark->is_absent ? $mark->marks_obtained : 0;
                    $absent = $mark && $mark->is_absent;
                    $passed = !$absent && $obtained >= $sch->passing_marks;
                @endphp
                <tr style="background:{{ $i % 2 == 0 ? '#f8fafc' : '#fff' }}">
                    <td style="padding:.5rem;border:1px solid #e2e8f0">{{ $i + 1 }}</td>
                    <td style="padding:.5rem;border:1px solid #e2e8f0"><strong>{{ $sch->subject }}</strong></td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #e2e8f0">{{ $sch->total_marks }}</td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #e2e8f0">{{ $sch->passing_marks }}</td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #e2e8f0;font-weight:600;color:{{ $absent ? '#94a3b8' : ($passed ? '#10b981' : '#ef4444') }}">
                        {{ $absent ? 'AB' : $obtained }}
                    </td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #e2e8f0">
                        @if($absent)
                        <span style="color:#94a3b8">Absent</span>
                        @else
                        <span style="color:{{ $passed ? '#10b981' : '#ef4444' }};font-weight:600">{{ $passed ? '✓' : '✗' }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            @if($result)
            <tfoot>
                <tr style="background:#1e293b;color:#fff;font-weight:600">
                    <td colspan="2" style="padding:.5rem;border:1px solid #334155">TOTAL</td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #334155">{{ $result->total_marks }}</td>
                    <td style="padding:.5rem;border:1px solid #334155"></td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #334155">{{ $result->obtained_marks }}</td>
                    <td style="padding:.5rem;text-align:center;border:1px solid #334155">{{ $result->percentage }}%</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    @if($result)
    <div style="padding:0 1rem 1.5rem;display:grid;grid-template-columns:repeat(4, 1fr);gap:.75rem;text-align:center">
        <div style="background:#f1f5f9;padding:.75rem;border-radius:.5rem">
            <div style="font-size:.75rem;color:#64748b">Percentage</div>
            <div style="font-size:1.2rem;font-weight:700;color:#1a365d">{{ $result->percentage }}%</div>
        </div>
        <div style="background:#f1f5f9;padding:.75rem;border-radius:.5rem">
            <div style="font-size:.75rem;color:#64748b">Grade</div>
            <div style="font-size:1.2rem;font-weight:700;color:#1a365d">{{ $result->grade }}</div>
        </div>
        <div style="background:#f1f5f9;padding:.75rem;border-radius:.5rem">
            <div style="font-size:.75rem;color:#64748b">Rank</div>
            <div style="font-size:1.2rem;font-weight:700;color:#1a365d">#{{ $result->rank }}</div>
        </div>
        <div style="padding:.75rem;border-radius:.5rem;background:{{ $result->result == 'pass' ? '#dcfce7' : '#fef2f2' }}">
            <div style="font-size:.75rem;color:#64748b">Result</div>
            <div style="font-size:1.2rem;font-weight:700;color:{{ $result->result == 'pass' ? '#166534' : '#991b1b' }}">{{ strtoupper($result->result) }}</div>
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    .sidebar, .topbar, .btn, nav { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    #marksheet { box-shadow: none !important; border: 1px solid #000 !important; }
}
</style>
@endsection

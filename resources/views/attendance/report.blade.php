@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Attendance Report')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
        <h3><i class="fas fa-chart-bar"></i> Attendance Report</h3>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
            <select name="class_id" class="form-control" style="width:160px" onchange="this.form.submit()">
                <option value="">Select Class</option>
                @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            @if(request('class_id'))
            @php $secs = $classes->firstWhere('id', request('class_id'))?->sections ?? collect(); @endphp
            <select name="section_id" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Sections</option>
                @foreach($secs as $sec)
                <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                @endforeach
            </select>
            @endif
            <select name="month" class="form-control" style="width:140px" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ (request('month', date('n')) == $m) ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m)) }}</option>
                @endfor
            </select>
            <input type="number" name="year" class="form-control" style="width:100px" value="{{ request('year', date('Y')) }}" onchange="this.form.submit()">
        </form>

        @if(isset($report) && $report->isNotEmpty())
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Adm No</th>
                        <th>Class</th>
                        <th style="text-align:center">Working Days</th>
                        <th style="text-align:center;color:#059669">Present</th>
                        <th style="text-align:center;color:#dc2626">Absent</th>
                        <th style="text-align:center">Late</th>
                        <th style="text-align:center">%</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($report as $r)
                <tr>
                    <td><strong>{{ $r['name'] }}</strong></td>
                    <td>{{ $r['admission_no'] }}</td>
                    <td>{{ $r['class'] }}</td>
                    <td style="text-align:center">{{ $r['working'] }}</td>
                    <td style="text-align:center;color:#059669;font-weight:600">{{ $r['present'] }}</td>
                    <td style="text-align:center;color:#dc2626;font-weight:600">{{ $r['absent'] }}</td>
                    <td style="text-align:center;color:#f59e0b">{{ $r['late'] }}</td>
                    <td style="text-align:center">
                        @php $pct = $r['working'] > 0 ? round(($r['present'] / $r['working']) * 100) : 0; @endphp
                        <span style="font-weight:700;color:{{ $pct >= 75 ? '#059669' : '#dc2626' }}">{{ $pct }}%</span>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Summary --}}
        @php
            $totalWorking = $report->first()['working'] ?? 0;
            $avgPct = $report->count() > 0 ? round($report->avg(fn($r) => $r['working'] > 0 ? ($r['present'] / $r['working']) * 100 : 0)) : 0;
        @endphp
        <div style="margin-top:1rem;padding:.75rem;background:#f8fafc;border-radius:6px;display:flex;gap:2rem;font-size:.85rem">
            <div><strong>Total Students:</strong> {{ $report->count() }}</div>
            <div><strong>Working Days:</strong> {{ $totalWorking }}</div>
            <div><strong>Avg Attendance:</strong> <span style="color:{{ $avgPct >= 75 ? '#059669' : '#dc2626' }};font-weight:700">{{ $avgPct }}%</span></div>
        </div>
        @elseif(request('class_id'))
        <div style="text-align:center;padding:2rem;color:var(--text-muted)">No attendance data found for this selection.</div>
        @else
        <div style="text-align:center;padding:2rem;color:var(--text-muted)">Select a class to view attendance report.</div>
        @endif
    </div>
</div>
@endsection

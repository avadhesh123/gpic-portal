@extends('layouts.app')
@section('title', 'Staff Attendance Report')
@section('page-title', 'Staff Attendance Report')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3><i class="fas fa-chart-bar"></i> Staff Monthly Report</h3>
        <a href="{{ route('staff-attendance.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.5rem;margin-bottom:1rem">
            <select name="month" class="form-control" style="width:140px" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m)) }}</option>
                @endfor
            </select>
            <input type="number" name="year" class="form-control" style="width:100px" value="{{ $year }}" onchange="this.form.submit()">
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Staff</th><th>Designation</th>
                    <th style="text-align:center">Working</th>
                    <th style="text-align:center;color:#059669">Present</th>
                    <th style="text-align:center;color:#dc2626">Absent</th>
                    <th style="text-align:center;color:#f59e0b">Late</th>
                    <th style="text-align:center;color:#6366f1">Leave</th>
                    <th style="text-align:center">%</th>
                </tr>
            </thead>
            <tbody>
            @foreach($report as $r)
            @php $pct = $r['working'] > 0 ? round(($r['present'] / $r['working']) * 100) : 0; @endphp
            <tr>
                <td><strong>{{ $r['name'] }}</strong></td>
                <td>{{ ucfirst($r['designation']) }}</td>
                <td style="text-align:center">{{ $r['working'] }}</td>
                <td style="text-align:center;color:#059669;font-weight:600">{{ $r['present'] }}</td>
                <td style="text-align:center;color:#dc2626;font-weight:600">{{ $r['absent'] }}</td>
                <td style="text-align:center;color:#f59e0b">{{ $r['late'] }}</td>
                <td style="text-align:center;color:#6366f1">{{ $r['leave'] }}</td>
                <td style="text-align:center;font-weight:700;color:{{ $pct >= 75 ? '#059669' : '#dc2626' }}">{{ $pct }}%</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

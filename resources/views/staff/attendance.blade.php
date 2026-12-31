@extends('layouts.app')
@section('title', 'Staff Attendance')
@section('page-title', 'Staff Attendance')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
        <h3><i class="fas fa-user-check"></i> Mark Staff Attendance</h3>
        <a href="{{ route('staff-attendance.report') }}" class="btn btn-outline btn-sm"><i class="fas fa-chart-bar"></i> Monthly Report</a>
    </div>
    <div class="card-body">
        <form method="GET" style="margin-bottom:1rem;display:flex;gap:.5rem">
            <input type="date" name="date" class="form-control" style="width:180px" value="{{ $selectedDate }}" onchange="this.form.submit()">
        </form>

        @if($staffMembers->isNotEmpty())
        <form method="POST" action="{{ route('staff-attendance.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Staff Name</th>
                        <th>Designation</th>
                        <th>Phone</th>
                        <th style="text-align:center">Present</th>
                        <th style="text-align:center">Absent</th>
                        <th style="text-align:center">Late</th>
                        <th style="text-align:center">Leave</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($staffMembers as $i => $staff)
                @php $status = $attendances[$staff->id] ?? ''; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $staff->name }}</strong></td>
                    <td>{{ ucfirst($staff->designation ?? '-') }}</td>
                    <td>{{ $staff->phone ?? '-' }}</td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $staff->id }}]" value="present" {{ $status == 'present' ? 'checked' : '' }}></td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $staff->id }}]" value="absent" {{ $status == 'absent' ? 'checked' : '' }}></td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $staff->id }}]" value="late" {{ $status == 'late' ? 'checked' : '' }}></td>
                    <td style="text-align:center"><input type="radio" name="attendance[{{ $staff->id }}]" value="leave" {{ $status == 'leave' ? 'checked' : '' }}></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:1rem;display:flex;gap:.5rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Save Attendance</button>
                <button type="button" class="btn btn-outline btn-sm" onclick="markAll('present')">All Present</button>
            </div>
        </form>
        @else
        <div style="text-align:center;padding:2rem;color:var(--text-muted)">No active staff found.</div>
        @endif
    </div>
</div>

<script>
function markAll(status) {
    document.querySelectorAll(`input[value="${status}"]`).forEach(r => r.checked = true);
}
</script>
@endsection

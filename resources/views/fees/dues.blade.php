@extends('layouts.app')
@section('title', 'Dues Report')
@section('page-title', 'Fee Dues Report')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3><i class="fas fa-exclamation-triangle"></i> Outstanding Dues</h3>
        <form method="GET" style="display:flex;gap:.5rem">
            <select name="class_id" class="form-control" style="width:150px">
                <option value="">All Classes</option>
                @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        </form>
    </div>
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr><th>Student</th><th>Adm No</th><th>Class</th><th>Father</th><th>Phone</th><th>Total Due</th></tr>
            </thead>
            <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($students as $s)
            @php $due = $s->totalDue(); $grandTotal += $due; @endphp
            @if($due > 0)
            <tr>
                <td><a href="{{ route('students.show', $s) }}">{{ $s->name }}</a></td>
                <td>{{ $s->admission_no }}</td>
                <td>{{ $s->class->name ?? '-' }}</td>
                <td>{{ $s->father_name }}</td>
                <td>{{ $s->guardian_phone ?: $s->mother_phone ?: '-' }}</td>
                <td style="color:var(--red);font-weight:600">₹{{ number_format($due) }}</td>
            </tr>
            @endif
            @empty
            <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">No dues found</td></tr>
            @endforelse
            </tbody>
            @if($grandTotal > 0)
            <tfoot>
                <tr style="background:#fef2f2;font-weight:700">
                    <td colspan="5" style="text-align:right;padding:.75rem">Grand Total Dues:</td>
                    <td style="color:var(--red);padding:.75rem">₹{{ number_format($grandTotal) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
<div style="margin-top:1rem">{{ $students->withQueryString()->links('pagination') }}</div>
@endsection

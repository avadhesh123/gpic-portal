@extends('layouts.app')
@section('title', 'Exam Results')
@section('page-title', 'Exam Results')

@section('content')
<div class="card" style="margin-bottom:1rem">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end">
            <div class="form-group" style="margin:0;flex:1;min-width:180px">
                <label style="font-size:.8rem">Exam</label>
                <select name="exam_id" class="form-control" required onchange="this.form.submit()">
                    <option value="">-- Select Exam --</option>
                    @foreach($exams as $e)
                    <option value="{{ $e->id }}" {{ request('exam_id') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem">Class (filter)</label>
                <select name="class_id" class="form-control" onchange="this.form.submit()">
                    @if(!in_array(auth()->user()->role, ['student', 'parent']))
                    <option value="">All Classes</option>
                    @endif
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($exam && auth()->user()->canEdit('exams'))
            <a href="{{ route('marks.calculate', $exam) }}" class="btn btn-primary" style="height:38px" onclick="return confirm('Calculate/recalculate results for all students?')"><i class="fas fa-calculator"></i> Calculate Results</a>
            @endif
        </form>
    </div>
</div>

@if($results->isNotEmpty())
<div class="card">
    <div class="card-header"><h3 style="margin:0"><i class="fas fa-trophy"></i> {{ $exam->name }} — Results</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Total</th>
                    <th>Obtained</th>
                    <th>%</th>
                    <th>Grade</th>
                    <th>Result</th>
                    <th>Marksheet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $r)
                <tr>
                    <td><strong>#{{ $r->rank }}</strong></td>
                    <td>{{ $r->student->name ?? 'N/A' }}</td>
                    <td>{{ $r->student->class->name ?? '-' }}</td>
                    <td>{{ $r->total_marks }}</td>
                    <td>{{ $r->obtained_marks }}</td>
                    <td><strong>{{ $r->percentage }}%</strong></td>
                    <td>
                        @php $gradeColors = ['A+'=>'#10b981','A'=>'#22c55e','B+'=>'#84cc16','B'=>'#eab308','C'=>'#f59e0b','D'=>'#f97316','F'=>'#ef4444']; @endphp
                        <span style="background:{{ $gradeColors[$r->grade] ?? '#94a3b8' }};color:#fff;padding:.15rem .5rem;border-radius:1rem;font-size:.75rem;font-weight:600">{{ $r->grade }}</span>
                    </td>
                    <td>
                        <span style="color:{{ $r->result == 'pass' ? '#10b981' : '#ef4444' }};font-weight:600">{{ ucfirst($r->result) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('marks.marksheet', [$exam, $r->student]) }}" class="btn btn-outline btn-sm"><i class="fas fa-file-alt"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if(!in_array(auth()->user()->role, ['student', 'parent']))
<div class="grid-kpi" style="margin-top:1rem">
    <div class="kpi-card green"><div class="kpi-label">Pass</div><div class="kpi-value">{{ $results->where('result','pass')->count() }}</div></div>
    <div class="kpi-card red"><div class="kpi-label">Fail</div><div class="kpi-value">{{ $results->where('result','fail')->count() }}</div></div>
    <div class="kpi-card"><div class="kpi-label">Avg %</div><div class="kpi-value">{{ round($results->avg('percentage'), 1) }}%</div></div>
    <div class="kpi-card"><div class="kpi-label">Topper</div><div class="kpi-value">{{ $results->first()?->student?->name ?? '-' }}</div></div>
</div>
@endif
@elseif(request('exam_id'))
<div class="card" style="text-align:center;padding:2rem">
    <p style="color:#64748b">No results calculated yet. Enter marks first, then click "Calculate Results".</p>
</div>
@endif
@endsection

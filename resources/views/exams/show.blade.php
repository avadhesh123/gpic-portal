@extends('layouts.app')
@section('title', $exam->name)
@section('page-title', $exam->name)

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <div>
        @php $typeColors = ['unit_test'=>'#3b82f6','half_yearly'=>'#f59e0b','annual'=>'#10b981']; @endphp
        <span style="background:{{ $typeColors[$exam->exam_type] ?? '#94a3b8' }};color:#fff;padding:.25rem .75rem;border-radius:1rem;font-size:.8rem">
            {{ str_replace('_', ' ', ucwords($exam->exam_type, '_')) }}
        </span>
        @php $statusColors = ['upcoming'=>'#3b82f6','ongoing'=>'#f59e0b','completed'=>'#10b981']; @endphp
        <span style="background:{{ $statusColors[$exam->status] ?? '#94a3b8' }};color:#fff;padding:.25rem .75rem;border-radius:1rem;font-size:.8rem;margin-left:.25rem">
            {{ ucfirst($exam->status) }}
        </span>
        @if($exam->start_date)
        <span style="color:#64748b;margin-left:.5rem;font-size:.85rem">{{ $exam->start_date->format('d M') }}{{ $exam->end_date ? ' - ' . $exam->end_date->format('d M Y') : '' }}</span>
        @endif
    </div>
    <div style="display:flex;gap:.5rem">
        @if(auth()->user()->canCreate('exams'))
        <a href="{{ route('exams.schedule.add', $exam) }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Add Schedule</a>
        @endif
        <a href="{{ route('exams.edit', $exam) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
        <a href="{{ route('exams.index') }}" class="btn btn-outline btn-sm">← Back</a>
    </div>
</div>

@if($exam->description)
<div style="background:#f1f5f9;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem;font-size:.9rem;color:#475569">
    {{ $exam->description }}
</div>
@endif

@if($schedules->isEmpty())
<div class="card" style="text-align:center;padding:3rem">
    <i class="fas fa-calendar-alt" style="font-size:3rem;color:#cbd5e1;margin-bottom:1rem"></i>
    <p style="color:#64748b">No schedule added yet. Click "Add Schedule" to add subject-wise exam dates.</p>
</div>
@else
    @foreach($schedules as $classId => $classSchedules)
    <div class="card" style="margin-bottom:1rem">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 style="margin:0"><i class="fas fa-chalkboard"></i> {{ $classes[$classId]->name ?? 'Class #'.$classId }}</h3>
            <span style="font-size:.8rem;color:#64748b">{{ $classSchedules->count() }} subjects</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Total Marks</th>
                        <th>Pass Marks</th>
                        <th>Room</th>
                        @if(auth()->user()->canDelete('exams'))
                        <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($classSchedules as $s)
                    <tr>
                        <td><strong>{{ $s->subject }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($s->exam_date)->format('d M Y (D)') }}</td>
                        <td>
                            @if($s->start_time)
                            {{ \Carbon\Carbon::parse($s->start_time)->format('h:i A') }}
                            @if($s->end_time) - {{ \Carbon\Carbon::parse($s->end_time)->format('h:i A') }}@endif
                            @else
                            <span style="color:#94a3b8">-</span>
                            @endif
                        </td>
                        <td>{{ $s->total_marks }}</td>
                        <td>{{ $s->passing_marks }}</td>
                        <td>{{ $s->room ?? '-' }}</td>
                        @if(auth()->user()->canDelete('exams'))
                        <td>
                            <form method="POST" action="{{ route('exams.schedule.delete', $s) }}" onsubmit="return confirm('Remove this entry?')" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" style="padding:.15rem .4rem"><i class="fas fa-times"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
@endif
@endsection

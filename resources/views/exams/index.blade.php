@extends('layouts.app')
@section('title', 'Exams')
@section('page-title', 'Exam Management')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <h3 style="margin:0"><i class="fas fa-clipboard-list"></i> All Exams</h3>
    @if(auth()->user()->canCreate('exams'))
    <a href="{{ route('exams.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Create Exam</a>
    @endif
</div>

@if($exams->isEmpty())
<div class="card" style="text-align:center;padding:3rem">
    <i class="fas fa-clipboard-list" style="font-size:3rem;color:#cbd5e1;margin-bottom:1rem"></i>
    <p style="color:#64748b">No exams created yet.</p>
</div>
@else
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Exam Name</th>
                <th>Type</th>
                <th>Dates</th>
                <th>Subjects</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exams as $exam)
            <tr>
                <td><strong>{{ $exam->name }}</strong></td>
                <td>
                    @php $typeColors = ['unit_test'=>'#3b82f6','half_yearly'=>'#f59e0b','annual'=>'#10b981']; @endphp
                    <span style="background:{{ $typeColors[$exam->exam_type] ?? '#94a3b8' }};color:#fff;padding:.15rem .5rem;border-radius:1rem;font-size:.75rem">
                        {{ str_replace('_', ' ', ucwords($exam->exam_type, '_')) }}
                    </span>
                </td>
                <td>
                    @if($exam->start_date)
                    {{ $exam->start_date->format('d M') }}{{ $exam->end_date ? ' - ' . $exam->end_date->format('d M Y') : '' }}
                    @else
                    <span style="color:#94a3b8">Not set</span>
                    @endif
                </td>
                <td>{{ $exam->schedules_count }} entries</td>
                <td>
                    @php $statusColors = ['upcoming'=>'#3b82f6','ongoing'=>'#f59e0b','completed'=>'#10b981']; @endphp
                    <span style="background:{{ $statusColors[$exam->status] ?? '#94a3b8' }};color:#fff;padding:.15rem .5rem;border-radius:1rem;font-size:.75rem">
                        {{ ucfirst($exam->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('exams.show', $exam) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                    @if(auth()->user()->canEdit('exams'))
                    <a href="{{ route('exams.edit', $exam) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $exams->links() }}
@endif
@endsection

@extends('layouts.app')
@section('title', 'Papers')
@section('page-title', 'Question Papers')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
    <h3 style="margin:0"><i class="fas fa-file-alt"></i> All Papers</h3>
    @if(auth()->user()->canCreate('papers'))
    <a href="{{ route('papers.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Create Paper</a>
    @endif
</div>

@if($papers->isEmpty())
<div class="card" style="text-align:center;padding:3rem">
    <p style="color:#64748b">No papers created yet.</p>
</div>
@else
<div class="table-responsive">
    <table class="data-table">
        <thead><tr><th>Title</th><th>Subject</th><th>Total Marks</th><th>Duration</th><th>Questions</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
            @foreach($papers as $p)
            <tr>
                <td><strong>{{ $p->title }}</strong></td>
                <td>{{ $p->subject }}</td>
                <td>{{ $p->total_marks }}</td>
                <td>{{ $p->duration_minutes }} min</td>
                <td>{{ $p->questions_count }}</td>
                <td>{{ $p->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('papers.show', $p) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                    @if(auth()->user()->canDelete('papers'))
                    <form method="POST" action="{{ route('papers.destroy', $p) }}" onsubmit="return confirm('Delete?')" style="display:inline">@csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $papers->links() }}
@endif
@endsection

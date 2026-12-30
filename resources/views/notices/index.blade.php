@extends('layouts.app')
@section('title', 'Notices')
@section('page-title', 'Notices')

@section('content')
@if(!in_array(auth()->user()->role, ['student', 'parent']))
<div style="text-align:right;margin-bottom:1rem">
    <a href="{{ route('notices.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> New Notice</a>
</div>
@endif

@forelse($notices as $notice)
<div class="card" style="margin-bottom:.8rem">
    <div class="card-header">
        <h3><i class="fas fa-bullhorn" style="color:var(--accent)"></i> {{ $notice->title }}</h3>
        <span style="font-size:.7rem;color:var(--text-muted)">{{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('d M Y') : $notice->created_at->format('d M Y') }}</span>
    </div>
    <div class="card-body">
        <p style="font-size:.85rem;white-space:pre-line">{{ $notice->content }}</p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.8rem">
            <span class="badge-status badge-present">{{ ucfirst($notice->target ?? 'all') }}</span>
            @if(!in_array(auth()->user()->role, ['student', 'parent']))
            <form method="POST" action="{{ route('notices.destroy', $notice) }}" onsubmit="return confirm('Delete this notice?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline btn-sm" style="color:var(--accent)"><i class="fas fa-trash"></i></button>
            </form>
            @endif
        </div>
    </div>
</div>
@empty
<div class="alert alert-info">No notices published yet.</div>
@endforelse

<div style="margin-top:1rem">{{ $notices->links('pagination') }}</div>
@endsection

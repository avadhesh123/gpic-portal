@extends('layouts.app')
@section('title', 'New Notice')
@section('page-title', 'Publish Notice')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-bullhorn"></i> New Notice</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('notices.store') }}">
            @csrf
            <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" required placeholder="Notice title"></div>
            <div class="form-group"><label>Content *</label><textarea name="content" class="form-control" rows="5" required placeholder="Notice details..."></textarea></div>
            <div class="form-group">
                <label>Target Audience</label>
                <select name="target" class="form-control">
                    <option value="all">All</option>
                    <option value="students">Students</option>
                    <option value="staff">Staff</option>
                    <option value="parents">Parents</option>
                </select>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Publish</button>
                <a href="{{ route('notices.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

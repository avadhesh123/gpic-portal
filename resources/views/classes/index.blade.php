@extends('layouts.app')
@section('title', 'Classes')
@section('page-title', 'Classes & Sections')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;max-width:900px">
    {{-- Add Class --}}
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-plus"></i> Add Class</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('classes.store') }}">
                @csrf
                <div class="form-group"><label>Class Name</label><input type="text" name="name" class="form-control" placeholder="e.g. Class 1" required></div>
                <div class="form-group"><label>Numeric Name</label><input type="number" name="numeric_name" class="form-control" placeholder="e.g. 1"></div>
                <button class="btn btn-success btn-sm"><i class="fas fa-save"></i> Add</button>
            </form>
        </div>
    </div>

    {{-- Classes List --}}
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chalkboard"></i> All Classes</h3></div>
        <div class="card-body" style="padding:0">
            <table class="data-table">
                <thead><tr><th>Class</th><th>Sections</th><th>Students</th><th></th></tr></thead>
                <tbody>
                @foreach($classes as $c)
                @php $sectionCount = $c->sections->count(); @endphp
                <tr>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>
                        @foreach($c->sections as $sec)
                        @php $secStudents = $sec->students->count(); @endphp
                        <span style="display:inline-flex;align-items:center;gap:.2rem;margin:.15rem .1rem">
                            <span class="badge-status badge-present">{{ $sec->name }} ({{ $secStudents }})</span>
                            @if($sectionCount > 1 && $secStudents == 0)
                            <form method="POST" action="{{ route('sections.destroy', $sec->id) }}" style="display:inline" onsubmit="return confirm('Delete section {{ $sec->name }}?')">
                                @csrf @method('DELETE')
                                <button style="background:none;border:none;color:var(--red);cursor:pointer;font-size:.7rem;padding:0" title="Delete section"><i class="fas fa-times"></i></button>
                            </form>
                            @endif
                        </span>
                        @endforeach
                        <form method="POST" action="{{ route('classes.addSection', $c->id) }}" style="display:inline-flex;gap:.3rem;margin-top:.3rem">
                            @csrf
                            <input type="text" name="name" class="form-control" style="width:50px;padding:.2rem .4rem;font-size:.7rem" placeholder="B" required>
                            <button class="btn btn-outline btn-sm" style="padding:.15rem .4rem;font-size:.65rem">+</button>
                        </form>
                    </td>
                    <td>{{ $c->students_count }}</td>
                    <td>
                        @if($c->students_count == 0)
                        <form method="POST" action="{{ route('classes.destroy', $c->id) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" style="padding:.2rem .4rem"><i class="fas fa-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

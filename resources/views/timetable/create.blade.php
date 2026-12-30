@extends('layouts.app')
@section('title', 'Create Timetable')
@section('page-title', 'Create / Edit Timetable')

@section('content')
<div class="card">
    <div class="card-header"><h3><i class="fas fa-calendar-plus"></i> Timetable Entry</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('timetable.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1rem">
                <div class="form-group" style="margin:0">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">-- Select --</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0">
                    <label>Section</label>
                    <select name="section_id" class="form-control">
                        <option value="">All</option>
                    </select>
                </div>
            </div>

            <div style="overflow-x:auto">
                <table class="data-table" id="ttTable" style="font-size:.85rem">
                    <thead>
                        <tr>
                            <th>Day *</th>
                            <th>Period *</th>
                            <th>Start *</th>
                            <th>End *</th>
                            <th>Subject *</th>
                            <th>Teacher</th>
                            <th>Room</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="ttRows">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $di => $day)
                        @for($p = 1; $p <= 6; $p++)
                        @php $idx = $di * 6 + $p - 1; @endphp
                        <tr>
                            <td>
                                <select name="entries[{{ $idx }}][day]" class="form-control" required style="width:110px">
                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $d)
                                    <option value="{{ $d }}" {{ $d == $day ? 'selected' : '' }}>{{ $d }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="entries[{{ $idx }}][period_no]" class="form-control" required value="{{ $p }}" min="1" style="width:60px"></td>
                            <td><input type="time" name="entries[{{ $idx }}][start_time]" class="form-control" required value="{{ sprintf('%02d:00', 7 + $p) }}" style="width:100px"></td>
                            <td><input type="time" name="entries[{{ $idx }}][end_time]" class="form-control" required value="{{ sprintf('%02d:40', 7 + $p) }}" style="width:100px"></td>
                            <td><input type="text" name="entries[{{ $idx }}][subject]" class="form-control" required placeholder="Hindi" style="width:120px"></td>
                            <td>
                                <select name="entries[{{ $idx }}][teacher_id]" class="form-control" style="width:130px">
                                    <option value="">--</option>
                                    @foreach($teachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" name="entries[{{ $idx }}][room]" class="form-control" placeholder="-" style="width:60px"></td>
                            <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()" style="padding:.15rem .4rem"><i class="fas fa-times"></i></button></td>
                        </tr>
                        @endfor
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button class="btn btn-success"><i class="fas fa-save"></i> Save Timetable</button>
                <a href="{{ route('timetable.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top:1rem;max-width:500px">
    <div class="card-header"><h3><i class="fas fa-copy"></i> Copy Timetable</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('timetable.copy') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group" style="margin:0">
                    <label>From Class</label>
                    <select name="from_class_id" class="form-control" required>
                        <option value="">--</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0">
                    <label>To Class</label>
                    <select name="to_class_id" class="form-control" required>
                        <option value="">--</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button class="btn btn-primary btn-sm" style="margin-top:.5rem"><i class="fas fa-copy"></i> Copy</button>
        </form>
    </div>
</div>
@endsection

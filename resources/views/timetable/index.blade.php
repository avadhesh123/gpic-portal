@extends('layouts.app')
@section('title', 'Timetable')
@section('page-title', 'Timetable')

@section('content')
<div class="card" style="margin-bottom:1rem">
    <div class="card-body" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end">
        <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end;flex:1">
            <div class="form-group" style="margin:0;min-width:150px">
                <label style="font-size:.8rem">Class</label>
                <select name="class_id" class="form-control" required onchange="this.form.submit()">
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        @if(auth()->user()->canCreate('timetable'))
        <a href="{{ route('timetable.create') }}{{ request('class_id') ? '?class_id='.request('class_id') : '' }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Create / Edit</a>
        @endif
    </div>
</div>

@if(request('class_id') && $periods->isNotEmpty())
<div class="card">
    <div class="table-responsive">
        <table class="data-table" style="font-size:.85rem">
            <thead>
                <tr>
                    <th style="background:#1a365d;color:#fff">Day / Period</th>
                    @foreach($periods as $p)
                    <th style="background:#1a365d;color:#fff;text-align:center">
                        P{{ $p->period_no }}<br>
                        <span style="font-size:.7rem;font-weight:400">{{ \Carbon\Carbon::parse($p->start_time)->format('h:iA') }}-{{ \Carbon\Carbon::parse($p->end_time)->format('h:iA') }}</span>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                <tr>
                    <td style="font-weight:600;background:#f1f5f9;white-space:nowrap">{{ $day }}</td>
                    @foreach($periods as $p)
                    @php $entry = ($timetable[$day] ?? collect())->firstWhere('period_no', $p->period_no); @endphp
                    <td style="text-align:center;min-width:100px">
                        @if($entry)
                        <strong style="color:#1a365d">{{ $entry->subject }}</strong>
                        @if($entry->teacher)
                        <br><span style="font-size:.7rem;color:#64748b">{{ $entry->teacher->name }}</span>
                        @endif
                        @if($entry->room)
                        <br><span style="font-size:.65rem;color:#94a3b8">{{ $entry->room }}</span>
                        @endif
                        @else
                        <span style="color:#cbd5e1">-</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@elseif(request('class_id'))
<div class="card" style="text-align:center;padding:3rem">
    <i class="fas fa-calendar-alt" style="font-size:3rem;color:#cbd5e1;margin-bottom:1rem"></i>
    <p style="color:#64748b">No timetable created for this class yet.</p>
</div>
@endif
@endsection

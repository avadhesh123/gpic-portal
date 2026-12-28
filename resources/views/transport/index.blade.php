@extends('layouts.app')
@section('title', 'Transport')
@section('page-title', 'Transport Routes')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    {{-- Add Route --}}
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-plus"></i> Add Route</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('transport.store') }}">
                @csrf
                <div class="form-group"><label>Route Name *</label><input type="text" name="route_name" class="form-control" required placeholder="e.g. Route 1 - Station Road"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
                    <div class="form-group"><label>Vehicle No</label><input type="text" name="vehicle_number" class="form-control" placeholder="UP 31 XX 1234"></div>
                    <div class="form-group"><label>Driver Name</label><input type="text" name="driver_name" class="form-control"></div>
                </div>
                <div class="form-group"><label>Driver Phone</label><input type="text" name="driver_phone" class="form-control"></div>
                <button class="btn btn-success btn-sm"><i class="fas fa-save"></i> Add Route</button>
            </form>
        </div>
    </div>

    {{-- Routes List --}}
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-bus"></i> All Routes</h3></div>
        <div class="card-body" style="padding:0;overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Route</th><th>Vehicle</th><th>Driver</th><th>Students</th><th></th></tr></thead>
                <tbody>
                @forelse($routes as $r)
                <tr>
                    <td><strong>{{ $r->route_name }}</strong></td>
                    <td>{{ $r->vehicle_number ?: '-' }}</td>
                    <td>{{ $r->driver_name ?: '-' }}</td>
                    <td>{{ $r->students_count }}</td>
                    <td>
                        @if($r->students_count == 0)
                        <form method="POST" action="{{ route('transport.destroy', $r) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" style="padding:.2rem .4rem"><i class="fas fa-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
                {{-- Stops --}}
                @foreach($r->stops as $stop)
                <tr style="background:#f8fafc">
                    <td style="padding-left:2rem;font-size:.75rem;color:var(--text-light)">↳ {{ $stop->stop_name }}</td>
                    <td colspan="2" style="font-size:.75rem">₹{{ number_format($stop->monthly_fee) }}/mo</td>
                    <td style="font-size:.75rem">{{ $stop->pickup_time ?? '' }}</td>
                    <td></td>
                </tr>
                @endforeach
                {{-- Add Stop --}}
                <tr style="background:#f0f4f8">
                    <td colspan="5">
                        <form method="POST" action="{{ route('transport.addStop', $r) }}" style="display:flex;gap:.3rem;align-items:center">
                            @csrf
                            <input type="text" name="stop_name" class="form-control" style="width:120px;padding:.2rem .4rem;font-size:.7rem" placeholder="Stop name" required>
                            <input type="number" name="monthly_fee" class="form-control" style="width:70px;padding:.2rem .4rem;font-size:.7rem" placeholder="Fee" required min="0">
                            <input type="time" name="pickup_time" class="form-control" style="width:90px;padding:.2rem .4rem;font-size:.7rem">
                            <input type="time" name="drop_time" class="form-control" style="width:90px;padding:.2rem .4rem;font-size:.7rem">
                            <button class="btn btn-outline btn-sm" style="padding:.15rem .4rem;font-size:.65rem">+ Stop</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted)">No routes yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

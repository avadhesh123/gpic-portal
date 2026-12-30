@extends('layouts.app')
@section('title', 'Create Invoice')
@section('page-title', 'Create Fee Invoice')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3><i class="fas fa-file-invoice"></i> New Fee Invoice</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('fees.store') }}">
            @csrf
            <div class="form-group">
                <label>Student *</label>
                <select name="student_id" class="form-control" required id="studentSelect">
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                    <option value="{{ $s->id }}" data-transport="{{ $s->transport_stop_id ? '1' : '0' }}" data-transport-info="{{ $s->transportStop ? $s->transportStop->stop_name . ' (₹' . $s->transportStop->monthly_fee . '/mo)' : '' }}">
                        {{ $s->admission_no }} — {{ $s->name }} ({{ $s->class->name ?? 'N/A' }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div id="transportInfo" style="display:none;background:#f0f9ff;border:1px solid #bae6fd;border-radius:.5rem;padding:.75rem 1rem;margin-bottom:1rem;font-size:.85rem;color:#0369a1">
                <i class="fas fa-bus"></i> <strong>Transport:</strong> <span id="transportText"></span> — will be auto-added to invoice
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Monthly Fee Amount (₹) *</label>
                    <input type="number" name="amount" class="form-control" required min="1" step="0.01" value="{{ old('amount') }}" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" class="form-control" required value="{{ old('due_date', date('Y-m-d', strtotime('+15 days'))) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Month</label>
                <input type="text" name="month" class="form-control" value="{{ date('F') }}" placeholder="January">
            </div>

            <div style="display:flex;gap:.5rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Create Invoice</button>
                <a href="{{ route('fees.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('studentSelect')?.addEventListener('change', function(){
    var opt = this.options[this.selectedIndex];
    var info = document.getElementById('transportInfo');
    if(opt.dataset.transport === '1') {
        document.getElementById('transportText').textContent = opt.dataset.transportInfo;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
});
</script>
@endpush
@endsection

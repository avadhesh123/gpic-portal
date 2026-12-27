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
                <select name="student_id" class="form-control" required>
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                    <option value="{{ $s->id }}">{{ $s->admission_no }} — {{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Month</label>
                <input type="text" name="month" class="form-control" value="{{ date('F') }}" placeholder="January">
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
            </div>

            <h4 style="font-size:.85rem;margin:1rem 0 .5rem">Fee Items</h4>
            <div id="feeItems">
                <div style="display:flex;gap:.5rem;margin-bottom:.5rem">
                    <input type="text" name="items[0][name]" class="form-control" placeholder="Tuition Fee" required>
                    <input type="number" name="items[0][amount]" class="form-control" style="width:120px" placeholder="Amount" required min="0">
                </div>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addItem()" style="margin-bottom:1rem"><i class="fas fa-plus"></i> Add Item</button>

            <div style="display:flex;gap:.5rem">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Create Invoice</button>
                <a href="{{ route('fees.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var itemIdx = 1;
function addItem() {
    var div = document.createElement('div');
    div.style.cssText = 'display:flex;gap:.5rem;margin-bottom:.5rem';
    div.innerHTML = '<input type="text" name="items['+itemIdx+'][name]" class="form-control" placeholder="Fee name" required><input type="number" name="items['+itemIdx+'][amount]" class="form-control" style="width:120px" placeholder="Amount" required min="0"><button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>';
    document.getElementById('feeItems').appendChild(div);
    itemIdx++;
}
</script>
@endpush
@endsection

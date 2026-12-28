@extends('layouts.app')
@section('title', 'Bulk Invoice')
@section('page-title', 'Bulk Fee Invoice Generation')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3><i class="fas fa-file-invoice"></i> Generate Invoices for Whole Class</h3></div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success" style="background:#dcfce7;color:#166534;padding:.75rem;border-radius:.5rem;margin-bottom:1rem">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error" style="background:#fef2f2;color:#991b1b;padding:.75rem;border-radius:.5rem;margin-bottom:1rem">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('fees.bulk.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required id="bulkClassSelect">
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Section</label>
                    <select name="section_id" class="form-control" id="bulkSectionSelect">
                        <option value="">All Sections</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Fee Type *</label>
                <input type="text" name="fee_type" class="form-control" required placeholder="e.g. Monthly Tuition, Annual Fee, Exam Fee" value="{{ old('fee_type') }}">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div class="form-group">
                    <label>Amount (₹) *</label>
                    <input type="number" name="amount" class="form-control" required min="0" step="0.01" value="{{ old('amount') }}">
                </div>
                <div class="form-group">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" class="form-control" required value="{{ old('due_date', date('Y-m-d', strtotime('+15 days'))) }}">
                </div>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:.5rem">
                <input type="checkbox" name="include_transport" id="includeTransport" value="1" {{ old('include_transport') ? 'checked' : '' }}>
                <label for="includeTransport" style="margin:0">Auto-add transport fee for students with transport</label>
            </div>

            <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2" placeholder="Optional note on this invoice batch">{{ old('description') }}</textarea></div>

            <button class="btn btn-success"><i class="fas fa-bolt"></i> Generate Invoices</button>
        </form>
    </div>
</div>

<script>
document.getElementById('bulkClassSelect')?.addEventListener('change', function(){
    const classId = this.value;
    const secSel = document.getElementById('bulkSectionSelect');
    secSel.innerHTML = '<option value="">All Sections</option>';
    if(!classId) return;
    fetch('/api/sections/' + classId)
        .then(r => r.json())
        .then(data => { data.forEach(s => { const o = document.createElement('option'); o.value = s.id; o.textContent = s.name; secSel.appendChild(o); }); })
        .catch(() => {});
});
</script>
@endsection

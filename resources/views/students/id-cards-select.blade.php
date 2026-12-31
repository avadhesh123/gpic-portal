@extends('layouts.app')
@section('title', 'ID Cards')
@section('page-title', 'Generate Student ID Cards')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h3><i class="fas fa-id-card"></i> Select Class</h3></div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.id-cards') }}">
            <div class="form-group">
                <label>Class <span style="color:var(--red)">*</span></label>
                <select name="class_id" class="form-control" required id="classSelect" onchange="loadSections()">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" data-sections='@json($c->sections)'>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Section</label>
                <select name="section_id" class="form-control" id="sectionSelect">
                    <option value="">All Sections</option>
                </select>
            </div>
            <button class="btn btn-primary"><i class="fas fa-id-card"></i> Generate ID Cards</button>
        </form>
    </div>
</div>
<script>
function loadSections() {
    const sel = document.getElementById('classSelect');
    const secSel = document.getElementById('sectionSelect');
    secSel.innerHTML = '<option value="">All Sections</option>';
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.sections) {
        JSON.parse(opt.dataset.sections).forEach(s => {
            secSel.innerHTML += `<option value="${s.id}">${s.name}</option>`;
        });
    }
}
</script>
@endsection

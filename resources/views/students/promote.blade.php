@extends('layouts.app')
@section('title', 'Student Promotion')
@section('page-title', 'Student Promotion')

@section('content')
<div class="card">
    <div class="card-header"><h3><i class="fas fa-level-up-alt"></i> Promote Students</h3></div>
    <div class="card-body">
        {{-- Step 1: Select source class --}}
        <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
            <select name="from_class_id" class="form-control" style="width:180px" required onchange="this.form.submit()">
                <option value="">Select From Class</option>
                @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('from_class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            @if(request('from_class_id'))
            @php $fromSections = $classes->firstWhere('id', request('from_class_id'))?->sections ?? collect(); @endphp
            <select name="from_section_id" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Sections</option>
                @foreach($fromSections as $sec)
                <option value="{{ $sec->id }}" {{ request('from_section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                @endforeach
            </select>
            @endif
            <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        </form>

        @if($students->isNotEmpty())
        <form method="POST" action="{{ route('promotion.promote') }}" onsubmit="return confirm('Promote selected students? This cannot be undone easily.')">
            @csrf
            {{-- Step 2: Select destination --}}
            <div style="display:flex;gap:.5rem;align-items:center;margin-bottom:1rem;padding:.75rem;background:#f0fdf4;border-radius:6px">
                <strong>Promote to:</strong>
                <select name="to_class_id" id="toClassSelect" class="form-control" style="width:180px" required onchange="loadToSections()">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" data-sections='@json($c->sections)'>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="to_section_id" id="toSectionSelect" class="form-control" style="width:120px" required>
                    <option value="">Section</option>
                </select>
                <button class="btn btn-success"><i class="fas fa-level-up-alt"></i> Promote Selected</button>
            </div>

            {{-- Step 3: Student list --}}
            <table class="data-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Current Class</th>
                        <th>Section</th>
                        <th>Father</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($students as $s)
                <tr>
                    <td><input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="student-cb"></td>
                    <td><strong>{{ $s->name }}</strong></td>
                    <td>{{ $s->admission_no }}</td>
                    <td>{{ $s->class->name ?? '-' }}</td>
                    <td>{{ $s->section->name ?? '-' }}</td>
                    <td>{{ $s->father_name }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:.5rem;font-size:.85rem;color:var(--text-muted)">
                <span id="selectedCount">0</span> of {{ $students->count() }} selected
            </div>
        </form>
        @elseif(request('from_class_id'))
        <div style="text-align:center;padding:2rem;color:var(--text-muted)">No active students in this class/section.</div>
        @endif
    </div>
</div>

<script>
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.student-cb').forEach(cb => cb.checked = this.checked);
    updateCount();
});
document.querySelectorAll('.student-cb').forEach(cb => cb.addEventListener('change', updateCount));

function updateCount() {
    const c = document.querySelectorAll('.student-cb:checked').length;
    const el = document.getElementById('selectedCount');
    if (el) el.textContent = c;
}

function loadToSections() {
    const sel = document.getElementById('toClassSelect');
    const secSel = document.getElementById('toSectionSelect');
    secSel.innerHTML = '<option value="">Section</option>';
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.sections) {
        const sections = JSON.parse(opt.dataset.sections);
        sections.forEach(s => {
            secSel.innerHTML += `<option value="${s.id}">${s.name}</option>`;
        });
    }
}
</script>
@endsection

@extends('layouts.app')
@section('title', 'Dues Report')
@section('page-title', 'Fee Dues Report')

@section('content')
@php
    $schoolName = session('school_name', 'School');
@endphp
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
        <h3><i class="fas fa-exclamation-triangle"></i> Outstanding Dues</h3>
        <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap">
            <form method="GET" style="display:flex;gap:.5rem">
                <select name="class_id" class="form-control" style="width:150px">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            </form>
        </div>
    </div>
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll" title="Select all"></th>
                    <th>Student</th>
                    <th>Adm No</th>
                    <th>Class</th>
                    <th>Father</th>
                    <th>Phone</th>
                    <th>Total Due</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            @php $grandTotal = 0; $hasRows = false; @endphp
            @forelse($students as $s)
            @php $due = $s->totalDue(); $grandTotal += $due; @endphp
            @if($due > 0)
            @php
                $hasRows = true;
                $phone = $s->guardian_phone ?: $s->mother_phone ?: '';
                $className = $s->class->name ?? '-';
                $msg = \App\Services\WhatsappService::feeReminderMessage(
                    $schoolName,
                    $s->name,
                    $className,
                    number_format($due),
                    now()->addDays(7)->format('d M Y')
                );
                $waLink = $phone ? \App\Services\WhatsappService::wameLink($phone, $msg) : '';
            @endphp
            <tr>
                <td><input type="checkbox" class="student-check" value="{{ $s->id }}" data-name="{{ $s->name }}" data-phone="{{ $phone }}" data-class="{{ $className }}" data-due="{{ $due }}"></td>
                <td><a href="{{ route('students.show', $s) }}">{{ $s->name }}</a></td>
                <td>{{ $s->admission_no }}</td>
                <td>{{ $className }}</td>
                <td>{{ $s->father_name }}</td>
                <td>{{ $phone ?: '-' }}</td>
                <td style="color:var(--red);font-weight:600">₹{{ number_format($due) }}</td>
                <td style="text-align:center">
                    @if($phone)
                    <a href="{{ $waLink }}" target="_blank" class="btn btn-sm" style="background:#25D366;color:#fff;padding:.25rem .6rem;border-radius:4px;font-size:.8rem" title="Send WhatsApp reminder to {{ $s->father_name ?: $s->name }}">
                        <i class="fab fa-whatsapp"></i> Send
                    </a>
                    @else
                    <span style="color:var(--text-muted);font-size:.8rem">No phone</span>
                    @endif
                </td>
            </tr>
            @endif
            @empty
            <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted)">No dues found</td></tr>
            @endforelse
            </tbody>
            @if($grandTotal > 0)
            <tfoot>
                <tr style="background:#fef2f2;font-weight:700">
                    <td></td>
                    <td colspan="5" style="text-align:right;padding:.75rem">Grand Total Dues:</td>
                    <td style="color:var(--red);padding:.75rem">₹{{ number_format($grandTotal) }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($hasRows)
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;padding:.75rem 1rem;background:#f8f9fa;border-top:1px solid #eee">
        <div style="display:flex;align-items:center;gap:.5rem">
            <span id="selectedCount" style="font-size:.85rem;color:var(--text-muted)">0 selected</span>
        </div>
        <button id="bulkSendBtn" class="btn btn-sm" style="background:#25D366;color:#fff;padding:.4rem 1rem;border-radius:4px;display:none" onclick="bulkSendWhatsApp()">
            <i class="fab fa-whatsapp"></i> Send Reminder to Selected
        </button>
    </div>
    @endif
</div>
<div style="margin-top:1rem">{{ $students->withQueryString()->links('pagination') }}</div>

@if($hasRows)
<script>
// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.student-check').forEach(cb => {
        cb.checked = this.checked;
    });
    updateSelectedCount();
});

// Individual checkboxes
document.querySelectorAll('.student-check').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const checked = document.querySelectorAll('.student-check:checked');
    const countEl = document.getElementById('selectedCount');
    const btn = document.getElementById('bulkSendBtn');
    if (countEl) countEl.textContent = checked.length + ' selected';
    if (btn) btn.style.display = checked.length > 0 ? 'inline-block' : 'none';
}

function bulkSendWhatsApp() {
    const checked = document.querySelectorAll('.student-check:checked');
    const noPhone = [];
    const toSend = [];

    checked.forEach(cb => {
        const phone = cb.dataset.phone;
        const name = cb.dataset.name;
        if (!phone) {
            noPhone.push(name);
        } else {
            toSend.push({
                phone: phone,
                name: name,
                className: cb.dataset.class,
                due: cb.dataset.due
            });
        }
    });

    if (noPhone.length > 0) {
        alert('No phone number for: ' + noPhone.join(', ') + '\n\nThese students will be skipped.');
    }

    if (toSend.length === 0) {
        alert('No students with phone numbers selected.');
        return;
    }

    if (!confirm('Send WhatsApp reminder to ' + toSend.length + ' parent(s)?')) return;

    const schoolName = @json($schoolName);

    // Open wa.me links one by one with a small delay
    toSend.forEach((s, i) => {
        setTimeout(() => {
            const msg = `Dear Parent,\n\nThis is a reminder from *${schoolName}*.\n\nStudent: *${s.name}*\nClass: *${s.className}*\nFee Amount: *₹${Number(s.due).toLocaleString('en-IN')}*\nDue Date: *{{ now()->addDays(7)->format('d M Y') }}*\n\nPlease pay the fee before the due date to avoid late charges.\n\nThank you.`;
            const phone = s.phone.replace(/[^0-9]/g, '');
            const intlPhone = phone.length === 10 ? '91' + phone : phone;
            const url = 'https://wa.me/' + intlPhone + '?text=' + encodeURIComponent(msg);
            window.open(url, '_blank');
        }, i * 1500); // 1.5 second gap between each
    });
}
</script>
@endif
@endsection

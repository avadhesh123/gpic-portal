@extends('layouts.app')

@section('title', 'Role Permissions')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <h2 style="margin:0;font-size:1.2rem;"><i class="fas fa-shield-alt"></i> Role-Based Permissions</h2>
        <div style="display:flex;gap:10px;align-items:center;">
            @if($schools->count() > 0)
            <form method="GET" style="display:flex;gap:8px;align-items:center;">
                <label style="font-size:.85rem;font-weight:600;">School:</label>
                <select name="school_id" onchange="this.form.submit()" class="form-control" style="width:auto;min-width:200px;">
                    @foreach($schools as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $schoolId ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
            @else
            <span style="font-size:.85rem;color:#666;">{{ optional($school)->name }}</span>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d4edda;color:#155724;padding:10px 15px;border-radius:6px;margin:15px;">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#f8d7da;color:#721c24;padding:10px 15px;border-radius:6px;margin:15px;">
        {{ session('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route('permissions.update') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="school_id" value="{{ $schoolId }}">

        {{-- Tab buttons for each role --}}
        <div style="display:flex;gap:0;border-bottom:2px solid #e2e8f0;margin:0 15px;overflow-x:auto;">
            @foreach($roles as $i => $role)
            <button type="button"
                class="perm-tab {{ $i === 0 ? 'active' : '' }}"
                onclick="switchTab('{{ $role }}')"
                style="padding:10px 20px;border:none;background:{{ $i === 0 ? '#1a365d' : 'transparent' }};color:{{ $i === 0 ? '#fff' : '#4a5568' }};font-weight:600;font-size:.85rem;cursor:pointer;border-radius:8px 8px 0 0;text-transform:capitalize;white-space:nowrap;">
                {{ ucfirst($role) }}
            </button>
            @endforeach
        </div>

        {{-- Permission tables per role --}}
        @foreach($roles as $i => $role)
        <div class="perm-panel" id="panel-{{ $role }}" style="{{ $i !== 0 ? 'display:none;' : '' }}padding:15px;">

            @if($role === 'admin' && auth()->user()->role !== 'super_admin')
            <div style="background:#fff3cd;color:#856404;padding:12px 15px;border-radius:6px;margin-bottom:15px;font-size:.85rem;">
                <i class="fas fa-lock"></i> Only Super Admin can modify Admin permissions.
            </div>
            @endif

            <div style="overflow-x:auto;">
                <table class="data-table" style="width:100%;">
                    <thead>
                        <tr>
                            <th style="min-width:200px;">Module</th>
                            <th style="text-align:center;width:100px;">View</th>
                            <th style="text-align:center;width:100px;">Create</th>
                            <th style="text-align:center;width:100px;">Edit</th>
                            <th style="text-align:center;width:100px;">Delete</th>
                            <th style="text-align:center;width:80px;">All</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modules as $key => $label)
                        @php $m = $matrix[$role][$key] ?? ['can_view'=>false,'can_create'=>false,'can_edit'=>false,'can_delete'=>false]; @endphp
                        <tr>
                            <td style="font-weight:500;">
                                <i class="fas fa-{{ $key === 'dashboard' ? 'th-large' : ($key === 'students' ? 'user-graduate' : ($key === 'fees' ? 'rupee-sign' : ($key === 'attendance' ? 'clipboard-check' : ($key === 'staff' ? 'users' : ($key === 'notices' ? 'bullhorn' : ($key === 'classes' ? 'chalkboard' : ($key === 'transport' ? 'bus' : ($key === 'settings' ? 'cogs' : ($key === 'families' ? 'users-cog' : ($key === 'exams' ? 'file-alt' : 'circle')))))))))) }}"
                                    style="color:#1a365d;margin-right:8px;"></i>
                                {{ $label }}
                            </td>
                            @foreach(['view','create','edit','delete'] as $action)
                            <td style="text-align:center;">
                                <label class="toggle-switch">
                                    <input type="checkbox"
                                        name="perm[{{ $role }}][{{ $key }}][{{ $action }}]"
                                        value="1"
                                        {{ $m["can_{$action}"] ? 'checked' : '' }}
                                        {{ ($role === 'admin' && auth()->user()->role !== 'super_admin') ? 'disabled' : '' }}
                                        class="perm-cb" data-role="{{ $role }}" data-module="{{ $key }}">
                                    <span class="toggle-slider"></span>
                                </label>
                            </td>
                            @endforeach
                            <td style="text-align:center;">
                                <label class="toggle-switch">
                                    <input type="checkbox"
                                        class="select-all-row"
                                        data-role="{{ $role }}" data-module="{{ $key }}"
                                        {{ ($m['can_view'] && $m['can_create'] && $m['can_edit'] && $m['can_delete']) ? 'checked' : '' }}
                                        {{ ($role === 'admin' && auth()->user()->role !== 'super_admin') ? 'disabled' : '' }}
                                        onchange="toggleRow(this, '{{ $role }}', '{{ $key }}')">
                                    <span class="toggle-slider"></span>
                                </label>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

        <div style="padding:15px;display:flex;gap:10px;justify-content:space-between;border-top:1px solid #e2e8f0;">
            <button type="submit" class="btn btn-primary" style="padding:10px 30px;">
                <i class="fas fa-save"></i> Save Permissions
            </button>
            <a href="{{ route('permissions.reset', ['school_id' => $schoolId]) }}"
               onclick="return confirm('Reset all permissions to defaults? This cannot be undone.')"
               style="padding:10px 20px;background:#dc2626;color:#fff;border-radius:6px;text-decoration:none;font-size:.85rem;">
                <i class="fas fa-undo"></i> Reset to Defaults
            </a>
        </div>
    </form>
</div>

<style>
.toggle-switch { position:relative;display:inline-block;width:42px;height:22px; }
.toggle-switch input { opacity:0;width:0;height:0; }
.toggle-slider {
    position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;
    background:#ccc;border-radius:22px;transition:.3s;
}
.toggle-slider:before {
    position:absolute;content:"";height:16px;width:16px;left:3px;bottom:3px;
    background:#fff;border-radius:50%;transition:.3s;
}
input:checked + .toggle-slider { background:#22c55e; }
input:checked + .toggle-slider:before { transform:translateX(20px); }
input:disabled + .toggle-slider { opacity:.5;cursor:not-allowed; }
</style>

<script>
function switchTab(role) {
    document.querySelectorAll('.perm-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.perm-tab').forEach(t => { t.style.background = 'transparent'; t.style.color = '#4a5568'; });
    document.getElementById('panel-' + role).style.display = 'block';
    event.target.style.background = '#1a365d';
    event.target.style.color = '#fff';
}

function toggleRow(el, role, module) {
    document.querySelectorAll('.perm-cb[data-role="'+role+'"][data-module="'+module+'"]')
        .forEach(cb => { cb.checked = el.checked; });
}
</script>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin') | GPIC SaaS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sa-primary:#7c3aed; --sa-dark:#4c1d95; --sa-light:#f5f3ff; --sa-green:#059669; --sa-red:#dc2626; --sa-orange:#d97706; --sa-bg:#f9fafb; --sa-card:#fff; --sa-text:#1e293b; --sa-muted:#64748b; --sa-border:#e2e8f0; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:var(--sa-bg); color:var(--sa-text); }
        .sa-topbar { background:linear-gradient(135deg,var(--sa-primary),var(--sa-dark)); color:#fff; padding:.75rem 1.5rem; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; }
        .sa-topbar h1 { font-size:1.1rem; font-weight:700; }
        .sa-topbar nav { display:flex; gap:1rem; align-items:center; }
        .sa-topbar nav a { color:rgba(255,255,255,.85); text-decoration:none; font-size:.85rem; padding:.4rem .8rem; border-radius:.4rem; transition:.2s; }
        .sa-topbar nav a:hover, .sa-topbar nav a.active { background:rgba(255,255,255,.2); color:#fff; }
        .sa-container { max-width:1100px; margin:0 auto; padding:1.5rem; }
        .sa-card { background:var(--sa-card); border-radius:.75rem; border:1px solid var(--sa-border); margin-bottom:1rem; overflow:hidden; }
        .sa-card-header { padding:.75rem 1rem; border-bottom:1px solid var(--sa-border); font-weight:600; font-size:.9rem; display:flex; justify-content:space-between; align-items:center; }
        .sa-card-body { padding:1rem; }
        .sa-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1rem; margin-bottom:1.5rem; }
        .sa-stat { background:var(--sa-card); border:1px solid var(--sa-border); border-radius:.75rem; padding:1rem; text-align:center; }
        .sa-stat .num { font-size:1.6rem; font-weight:800; }
        .sa-stat .label { font-size:.75rem; color:var(--sa-muted); margin-top:.2rem; }
        .sa-table { width:100%; border-collapse:collapse; font-size:.85rem; }
        .sa-table th { background:#f8fafc; padding:.6rem .75rem; text-align:left; font-weight:600; font-size:.75rem; text-transform:uppercase; color:var(--sa-muted); border-bottom:2px solid var(--sa-border); }
        .sa-table td { padding:.6rem .75rem; border-bottom:1px solid var(--sa-border); }
        .sa-table tr:hover { background:#f8fafc; }
        .sa-btn { display:inline-flex; align-items:center; gap:.3rem; padding:.4rem .8rem; border-radius:.4rem; font-size:.8rem; font-weight:500; cursor:pointer; border:none; text-decoration:none; transition:.2s; }
        .sa-btn-primary { background:var(--sa-primary); color:#fff; }
        .sa-btn-primary:hover { background:var(--sa-dark); }
        .sa-btn-green { background:var(--sa-green); color:#fff; }
        .sa-btn-red { background:var(--sa-red); color:#fff; }
        .sa-btn-orange { background:var(--sa-orange); color:#fff; }
        .sa-btn-outline { background:transparent; border:1px solid var(--sa-border); color:var(--sa-text); }
        .sa-btn-outline:hover { background:#f8fafc; }
        .sa-badge { display:inline-block; padding:.15rem .5rem; border-radius:1rem; font-size:.7rem; font-weight:600; }
        .sa-badge-green { background:#dcfce7; color:#166534; }
        .sa-badge-red { background:#fef2f2; color:#991b1b; }
        .sa-badge-orange { background:#fef3c7; color:#92400e; }
        .sa-form-group { margin-bottom:.75rem; }
        .sa-form-group label { display:block; font-size:.8rem; font-weight:600; margin-bottom:.3rem; color:var(--sa-muted); }
        .sa-input { width:100%; padding:.5rem .75rem; border:1px solid var(--sa-border); border-radius:.4rem; font-size:.85rem; }
        .sa-input:focus { outline:none; border-color:var(--sa-primary); box-shadow:0 0 0 3px rgba(124,58,237,.1); }
        .sa-alert { padding:.75rem 1rem; border-radius:.5rem; margin-bottom:1rem; font-size:.85rem; }
        .sa-alert-success { background:#dcfce7; color:#166534; }
        .sa-alert-error { background:#fef2f2; color:#991b1b; }
        select.sa-input { appearance:auto; }
    </style>
</head>
<body>
    <div class="sa-topbar">
        <h1><i class="fas fa-shield-alt"></i> Super Admin Panel</h1>
        <nav>
            <a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="{{ route('superadmin.schools') }}" class="{{ request()->routeIs('superadmin.schools*') ? 'active' : '' }}"><i class="fas fa-school"></i> Schools</a>
            <a href="{{ route('superadmin.payments') }}" class="{{ request()->routeIs('superadmin.payments') ? 'active' : '' }}"><i class="fas fa-rupee-sign"></i> Payments</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="sa-btn" style="background:rgba(255,255,255,.15);color:#fff;border:0"><i class="fas fa-sign-out-alt"></i> Logout</button></form>
        </nav>
    </div>
    <div class="sa-container">
        @if(session('success'))
        <div class="sa-alert sa-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="sa-alert sa-alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', optional($currentSchool)->name ?? 'School Portal')</title>
    <link rel="icon" href="{{ optional($currentSchool)->logo ? asset('storage/' . $currentSchool->logo) : asset('images/gpic-logo.jpg') }}" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #1a365d;         /* Dark navy from logo */
            --primary-light: #2b4c7e;
            --primary-dark: #0f2440;
            --accent: #dc2626;          /* Red from GPIC text */
            --accent-light: #ef4444;
            --green: #7cb342;           /* Green from logo leaves */
            --green-light: #9ccc65;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #1e293b;
            --text-light: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --sidebar-w: 260px;
            --header-h: 60px;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
        }

        a { color: var(--primary); text-decoration: none; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: #fff;
            z-index: 100;
            display: flex; flex-direction: column;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 1.2rem 1rem;
            display: flex; align-items: center; gap: .8rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-brand img {
            width: 44px; height: 44px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,.3);
        }

        .sidebar-brand .brand-text {
            font-size: .82rem; font-weight: 700; line-height: 1.3;
        }
        .sidebar-brand .brand-text small {
            font-size: .62rem; font-weight: 400; opacity: .7; display: block;
        }

        .sidebar-nav {
            flex: 1; overflow-y: auto; padding: .75rem 0;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 4px; }

        .nav-section {
            padding: .5rem 1.2rem .3rem;
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,255,255,.4);
            margin-top: .5rem;
        }

        .nav-link {
            display: flex; align-items: center; gap: .7rem;
            padding: .55rem 1.2rem;
            color: rgba(255,255,255,.75);
            font-size: .82rem;
            font-weight: 500;
            transition: all .15s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff;
            border-left-color: var(--green);
        }

        .nav-link i {
            width: 20px; text-align: center; font-size: .85rem;
            opacity: .8;
        }

        .nav-link .badge {
            margin-left: auto;
            font-size: .6rem;
            padding: .15rem .5rem;
            border-radius: 10px;
            background: var(--accent);
            color: #fff;
            font-weight: 700;
        }

        /* ── Top Header ── */
        .header {
            position: fixed; top: 0; right: 0;
            left: var(--sidebar-w);
            height: var(--header-h);
            background: var(--card);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem;
            z-index: 90;
        }

        .header-left {
            display: flex; align-items: center; gap: .8rem;
        }

        .menu-toggle {
            display: none;
            background: none; border: none;
            font-size: 1.3rem; color: var(--text);
            cursor: pointer; padding: .3rem;
        }

        .page-title {
            font-size: 1.1rem; font-weight: 700; color: var(--primary);
        }

        .header-right {
            display: flex; align-items: center; gap: 1rem;
        }

        .header-session {
            font-size: .72rem;
            padding: .3rem .7rem;
            background: #f0fdf4;
            color: var(--green);
            border-radius: 5px;
            font-weight: 600;
        }

        .header-user {
            display: flex; align-items: center; gap: .5rem;
            font-size: .82rem; font-weight: 600; color: var(--text);
        }

        .header-user .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: .75rem; font-weight: 700;
        }

        .user-dropdown {
            display: none;
            position: absolute; top: 100%; right: 0; margin-top: .5rem;
            background: #fff; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,.15);
            min-width: 160px; z-index: 1000; overflow: hidden;
        }
        .user-dropdown.show { display: block; }
        .dropdown-logout-btn {
            width: 100%; padding: .5rem .75rem; background: none; border: none;
            text-align: left; font-size: .82rem; color: #dc2626; cursor: pointer;
            display: flex; align-items: center; gap: .4rem;
        }
        .dropdown-logout-btn:hover { background: #fef2f2; }

        /* ── Main Content ── */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 1.5rem;
            min-height: calc(100vh - var(--header-h));
        }

        /* ── Cards ── */
        .card {
            background: var(--card);
            border-radius: 10px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: .85rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: #fafbfd;
        }

        .card-header h3 {
            font-size: .95rem; font-weight: 700; color: var(--primary);
            display: flex; align-items: center; gap: .4rem;
        }

        .card-body { padding: 1.2rem 1.4rem; }

        /* ── KPI Cards ── */
        .grid-kpi {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .kpi-card {
            background: var(--card);
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 1.2rem 1.4rem;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 4px; height: 100%;
        }

        .kpi-card.blue::before { background: var(--primary); }
        .kpi-card.green::before { background: var(--green); }
        .kpi-card.red::before { background: var(--accent); }
        .kpi-card.orange::before { background: #e8a838; }

        .kpi-label {
            font-size: .72rem; font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: .03em;
            margin-bottom: .3rem;
        }

        .kpi-value {
            font-size: 1.8rem; font-weight: 800;
            color: var(--primary);
            line-height: 1;
        }

        .kpi-sub {
            font-size: .7rem; color: var(--text-muted);
            margin-top: .3rem;
        }

        /* ── Tables ── */
        .data-table {
            width: 100%; border-collapse: collapse;
        }

        .data-table th {
            background: #f0f4f8;
            padding: .6rem .8rem;
            font-size: .72rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: .03em;
            text-align: left;
            border-bottom: 2px solid var(--border);
        }

        .data-table td {
            padding: .6rem .8rem;
            font-size: .82rem;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .5rem 1rem;
            border-radius: 8px;
            font-size: .82rem;
            font-weight: 600;
            font-family: inherit;
            border: none;
            cursor: pointer;
            transition: all .15s;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-light); }

        .btn-success { background: var(--green); color: #fff; }
        .btn-success:hover { background: var(--green-light); }

        .btn-danger { background: var(--accent); color: #fff; }
        .btn-danger:hover { background: var(--accent-light); }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
        }
        .btn-outline:hover { background: #f8fafc; }

        .btn-sm { padding: .35rem .7rem; font-size: .75rem; }

        /* ── Form Elements ── */
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            font-size: .75rem; font-weight: 600;
            color: var(--text-light);
            margin-bottom: .3rem;
        }
        .form-control {
            width: 100%;
            padding: .5rem .75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: .85rem;
            font-family: inherit;
            transition: border-color .15s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,54,93,.1);
        }

        /* ── Alerts ── */
        .alert {
            padding: .7rem 1rem;
            border-radius: 8px;
            font-size: .82rem;
            margin-bottom: 1rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }

        /* ── Status Badges ── */
        .badge-status {
            display: inline-block;
            padding: .15rem .5rem;
            border-radius: 5px;
            font-size: .68rem;
            font-weight: 700;
        }
        .badge-paid { background: #f0fdf4; color: #16a34a; }
        .badge-unpaid { background: #fef2f2; color: #dc2626; }
        .badge-partial { background: #fefce8; color: #d97706; }
        .badge-present { background: #f0fdf4; color: #16a34a; }
        .badge-absent { background: #fef2f2; color: #dc2626; }
        .badge-late { background: #fefce8; color: #d97706; }

        /* ── Toast ── */
        #toast {
            display: none;
            position: fixed; top: 1rem; right: 1rem;
            z-index: 9999;
            padding: .6rem 1.2rem;
            border-radius: 8px;
            font-size: .82rem; font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
        }

        /* ── Footer ── */
        .footer {
            text-align: center;
            padding: 1.5rem;
            font-size: .72rem;
            color: var(--text-muted);
            border-top: 1px solid var(--border);
            margin-top: 2rem;
        }

        /* ══════════════════════════════════════
           MOBILE RESPONSIVE
           ══════════════════════════════════════ */
        @media (max-width: 768px) {
            :root {
                --sidebar-w: 0px;
            }

            .sidebar {
                transform: translateX(-280px);
                width: 280px;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay {
                display: none;
                position: fixed; inset: 0;
                background: rgba(0,0,0,.5);
                z-index: 99;
            }

            .sidebar-overlay.show { display: block; }

            .header { left: 0; }

            .menu-toggle { display: block; }

            .main {
                margin-left: 0;
                padding: 1rem;
            }

            .grid-kpi {
                grid-template-columns: repeat(2, 1fr);
                gap: .6rem;
            }

            .kpi-value { font-size: 1.3rem; }

            .card-header { padding: .6rem 1rem; }
            .card-body { padding: .8rem 1rem; }
        }

        @media (max-width: 480px) {
            .grid-kpi {
                grid-template-columns: 1fr 1fr;
            }
            .header-session { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ optional($currentSchool)->logo ? asset('storage/' . $currentSchool->logo) : asset('images/gpic-logo.jpg') }}" alt="School Logo">
            <div class="brand-text">
                {{ optional($currentSchool)->name ?? 'School Portal' }}
                <small>{{ optional($currentSchool)->city ?? '' }}</small>
            </div>
        </div>

        @php
            $role = auth()->user()->role;
            $modules = $viewableModules ?? [];
        @endphp
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            @if(!in_array($role, ['student', 'parent']))
            @if(in_array('students', $modules) || in_array('families', $modules))
            <div class="nav-section">Students</div>
            @endif
            @if(in_array('students', $modules))
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> Students
            </a>
            @endif
            @if(in_array('families', $modules))
            <a href="{{ route('families.index') }}" class="nav-link {{ request()->routeIs('families.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Families / Siblings
            </a>
            @endif
            @if(in_array('students', $modules) && in_array($role, ['admin', 'super_admin']))
            <a href="{{ route('promotion.index') }}" class="nav-link {{ request()->routeIs('promotion.*') ? 'active' : '' }}">
                <i class="fas fa-level-up-alt"></i> Promotion
            </a>
            <a href="{{ route('students.id-cards') }}" class="nav-link {{ request()->routeIs('students.id-cards') ? 'active' : '' }}">
                <i class="fas fa-id-card"></i> ID Cards
            </a>
            @endif

            @if(in_array('attendance', $modules))
            <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> Attendance
            </a>
            <a href="{{ route('attendance.report') }}" class="nav-link {{ request()->routeIs('attendance.report') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Attendance Report
            </a>
            @endif
            @endif

            @if(in_array('classes', $modules) || in_array('timetable', $modules) || in_array('exams', $modules) || in_array('question_bank', $modules) || in_array('papers', $modules))
            <div class="nav-section">Academics</div>
            @endif
            @if(in_array('classes', $modules) && !in_array($role, ['student', 'parent']))
            <a href="{{ route('classes.index') }}" class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard"></i> Classes & Sections
            </a>
            @endif
            @if(in_array('timetable', $modules))
            <a href="{{ route('timetable.index') }}" class="nav-link {{ request()->routeIs('timetable.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Timetable
            </a>
            @endif
            @if(in_array('exams', $modules))
            @if(!in_array($role, ['student', 'parent']))
            <a href="{{ route('exams.index') }}" class="nav-link {{ request()->routeIs('exams.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Exams
            </a>
            <a href="{{ route('marks.index') }}" class="nav-link {{ request()->routeIs('marks.index') ? 'active' : '' }}">
                <i class="fas fa-edit"></i> Marks Entry
            </a>
            @endif
            <a href="{{ route('marks.results') }}" class="nav-link {{ request()->routeIs('marks.results') || request()->routeIs('marks.marksheet') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Results
            </a>
            @endif
            @if(!in_array($role, ['student', 'parent']))
            @if(in_array('question_bank', $modules))
            <a href="{{ route('questions.index') }}" class="nav-link {{ request()->routeIs('questions.*') ? 'active' : '' }}">
                <i class="fas fa-question-circle"></i> Question Bank
            </a>
            @endif
            @if(in_array('papers', $modules))
            <a href="{{ route('papers.index') }}" class="nav-link {{ request()->routeIs('papers.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Papers
            </a>
            @endif

            @if(in_array('fees', $modules) || in_array('fee_bulk', $modules) || in_array('fee_dues', $modules))
            <div class="nav-section">Finance</div>
            @endif
            @if(in_array('fees', $modules))
            <a href="{{ route('fees.index') }}" class="nav-link {{ request()->routeIs('fees.index') || request()->routeIs('fees.create') ? 'active' : '' }}">
                <i class="fas fa-rupee-sign"></i> Fee Collection
            </a>
            @endif
            @if(in_array('fee_bulk', $modules))
            <a href="{{ route('fees.bulk') }}" class="nav-link {{ request()->routeIs('fees.bulk*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i> Bulk Invoice
            </a>
            @endif
            @if(in_array('fee_dues', $modules))
            <a href="{{ route('fees.dues') }}" class="nav-link {{ request()->routeIs('fees.dues') ? 'active' : '' }}">
                <i class="fas fa-exclamation-triangle"></i> Dues Report
            </a>
            <a href="{{ route('fees.bulk-receipts', ['class_id' => 0]) }}" class="nav-link {{ request()->routeIs('fees.bulk-receipts') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Bulk Receipts
            </a>
            @endif

            @if(in_array('transport', $modules))
            <div class="nav-section">Transport</div>
            <a href="{{ route('transport.index') }}" class="nav-link {{ request()->routeIs('transport.*') ? 'active' : '' }}">
                <i class="fas fa-bus"></i> Transport Routes
            </a>
            @endif

            @if(in_array('staff', $modules))
            <div class="nav-section">Staff</div>
            <a href="{{ route('staff.index') }}" class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Staff Directory
            </a>
            <a href="{{ route('staff-attendance.index') }}" class="nav-link {{ request()->routeIs('staff-attendance.*') ? 'active' : '' }}">
                <i class="fas fa-user-check"></i> Staff Attendance
            </a>
            @endif

            @if(in_array('settings', $modules))
            <div class="nav-section">Settings</div>
            <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fas fa-cogs"></i> Settings
            </a>
            @endif

            {{-- Permissions link (admin + super_admin) --}}
            @if(in_array($role, ['admin', 'super_admin']))
            <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                <i class="fas fa-shield-alt"></i> Permissions
            </a>
            @endif
            @endif

            @if(in_array('notices', $modules))
            <div class="nav-section">Communication</div>
            <a href="{{ route('notices.index') }}" class="nav-link {{ request()->routeIs('notices.*') ? 'active' : '' }}">
                <i class="fas fa-bullhorn"></i> Notices
            </a>
            @endif

            @if(in_array($role, ['admin', 'super_admin']))
            <div class="nav-section">Integrations</div>
            <a href="{{ route('whatsapp.settings') }}" class="nav-link {{ request()->routeIs('whatsapp.*') ? 'active' : '' }}">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            <a href="{{ route('school.landing.settings') }}" class="nav-link {{ request()->routeIs('school.landing.*') ? 'active' : '' }}">
                <i class="fas fa-globe"></i> Landing Page
            </a>
            @endif
        </nav>

    </aside>

    @if(session('impersonating'))
    <div style="background:#059669;color:#fff;text-align:center;padding:.5rem;font-size:.85rem;font-weight:600;position:sticky;top:0;z-index:1100">
        <i class="fas fa-user-shield"></i> Viewing as: {{ session('impersonate_school_name') }}
        <a href="{{ route('superadmin.exit-impersonate') }}" style="color:#fff;margin-left:1rem;background:rgba(0,0,0,.2);padding:.25rem .75rem;border-radius:4px;text-decoration:none"><i class="fas fa-times"></i> Exit</a>
    </div>
    @endif

    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
        </div>
        <div class="header-right">
            <span class="header-session">
                <i class="fas fa-calendar-alt"></i> {{ session('academic_session', '2026-27') }}
            </span>
            <div class="header-user" style="position:relative;cursor:pointer;" onclick="document.getElementById('userDropdown').classList.toggle('show')">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                <i class="fas fa-chevron-down" style="font-size:.6rem;margin-left:.3rem;color:#94a3b8"></i>
                {{-- Dropdown --}}
                <div id="userDropdown" class="user-dropdown">
                    <div style="padding:.5rem .75rem;border-bottom:1px solid #e2e8f0;font-size:.75rem;color:#64748b;">
                        {{ ucfirst(auth()->user()->role) }}
                    </div>
                    <a href="{{ route('password.change.form') }}" style="display:block;padding:.5rem .75rem;font-size:.8rem;color:#334155;text-decoration:none;border-bottom:1px solid #f1f5f9;">
                        <i class="fas fa-key"></i> Change Password
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        @yield('content')

        <div class="footer">
            &copy; {{ date('Y') }} {{ optional($currentSchool)->name ?? 'School Portal' }}{{ optional($currentSchool)->city ? ', ' . $currentSchool->city : '' }}
        </div>
    </main>

    <div id="toast"></div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Toast helper
        function showToast(message, type) {
            var toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.display = 'block';
            toast.style.opacity = '1';
            toast.style.background = type === 'success' ? '#f0fdf4' : '#fef2f2';
            toast.style.color = type === 'success' ? '#16a34a' : '#dc2626';
            toast.style.border = '1px solid ' + (type === 'success' ? '#bbf7d0' : '#fecaca');
            setTimeout(function() {
                toast.style.opacity = '0';
                setTimeout(function() { toast.style.display = 'none'; }, 300);
            }, 3000);
        }

        // Close user dropdown on click outside
        document.addEventListener('click', function(e) {
            var dd = document.getElementById('userDropdown');
            if (dd && !e.target.closest('.header-user')) dd.classList.remove('show');
        });

        // Close sidebar on resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('open');
                document.getElementById('sidebarOverlay').classList.remove('show');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $school->name }} — Welcome</title>
    <meta name="description" content="{{ $school->name }} — {{ $school->city }}. Access student portal, check results, fee details and more.">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @php
        $themes = [
            'default' => ['primary' => '#1a365d', 'accent' => '#dc2626', 'gradient' => 'linear-gradient(135deg, #1a365d 0%, #2d5a8e 100%)'],
            'blue'    => ['primary' => '#1e40af', 'accent' => '#f59e0b', 'gradient' => 'linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%)'],
            'green'   => ['primary' => '#166534', 'accent' => '#ea580c', 'gradient' => 'linear-gradient(135deg, #14532d 0%, #22c55e 100%)'],
            'red'     => ['primary' => '#991b1b', 'accent' => '#2563eb', 'gradient' => 'linear-gradient(135deg, #7f1d1d 0%, #dc2626 100%)'],
        ];
        $t = $themes[$school->landing_theme ?? 'default'] ?? $themes['default'];
    @endphp
    <style>
        :root { --primary: {{ $t['primary'] }}; --accent: {{ $t['accent'] }}; --gradient: {{ $t['gradient'] }}; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; color:#1e293b; background:#f8fafc; }
        a { color: var(--primary); text-decoration:none; }

        /* NAV */
        .nav { background:#fff; padding:.8rem 0; box-shadow:0 1px 3px rgba(0,0,0,.08); position:sticky; top:0; z-index:100; }
        .nav-inner { max-width:1100px; margin:0 auto; padding:0 1.5rem; display:flex; align-items:center; justify-content:space-between; }
        .nav-brand { display:flex; align-items:center; gap:.8rem; }
        .nav-brand img { height:45px; width:auto; border-radius:6px; }
        .nav-brand span { font-weight:800; font-size:1.1rem; color:var(--primary); }
        .nav-links { display:flex; gap:1.5rem; align-items:center; }
        .nav-links a { font-size:.85rem; font-weight:600; color:#475569; transition:color .2s; }
        .nav-links a:hover { color:var(--primary); }
        .btn-login { background:var(--primary); color:#fff !important; padding:.5rem 1.3rem; border-radius:8px; font-weight:700; font-size:.85rem; transition:opacity .2s; }
        .btn-login:hover { opacity:.9; }

        /* HERO */
        .hero { background:var(--gradient); color:#fff; padding:4rem 1.5rem; text-align:center; position:relative; overflow:hidden; }
        .hero::before { content:''; position:absolute; top:0; left:0; right:0; bottom:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        .hero-content { position:relative; z-index:1; max-width:700px; margin:0 auto; }
        .hero-logo { width:90px; height:90px; border-radius:16px; background:#fff; padding:8px; margin:0 auto 1.5rem; box-shadow:0 8px 30px rgba(0,0,0,.2); }
        .hero-logo img { width:100%; height:100%; object-fit:contain; border-radius:10px; }
        .hero h1 { font-size:2.2rem; font-weight:800; margin-bottom:.5rem; text-shadow:0 2px 4px rgba(0,0,0,.2); }
        .hero p { font-size:1.05rem; opacity:.9; margin-bottom:.3rem; }
        .hero-meta { display:flex; justify-content:center; gap:1.5rem; margin-top:1.2rem; flex-wrap:wrap; }
        .hero-meta span { font-size:.85rem; opacity:.85; }
        .hero-meta i { margin-right:.3rem; }
        .hero-actions { margin-top:2rem; display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; }
        .btn-hero { padding:.75rem 2rem; border-radius:10px; font-weight:700; font-size:.95rem; border:none; cursor:pointer; transition:transform .2s, box-shadow .2s; display:inline-flex; align-items:center; gap:.5rem; }
        .btn-hero:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,.15); }
        .btn-hero-primary { background:#fff; color:var(--primary); }
        .btn-hero-outline { background:transparent; color:#fff; border:2px solid rgba(255,255,255,.5); }
        .btn-hero-outline:hover { border-color:#fff; }

        /* STATS */
        .stats { max-width:1100px; margin:-2.5rem auto 0; padding:0 1.5rem; position:relative; z-index:10; }
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:1rem; }
        .stat-card { background:#fff; border-radius:12px; padding:1.2rem; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,.08); }
        .stat-card .num { font-size:1.8rem; font-weight:800; color:var(--primary); }
        .stat-card .lbl { font-size:.78rem; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }

        /* SECTIONS */
        .section { max-width:1100px; margin:0 auto; padding:3rem 1.5rem; }
        .section-title { font-size:1.5rem; font-weight:800; color:var(--primary); margin-bottom:.3rem; }
        .section-sub { color:#64748b; font-size:.9rem; margin-bottom:1.5rem; }

        /* ABOUT + PRINCIPAL */
        .about-grid { display:grid; grid-template-columns:1fr 1fr; gap:2rem; }
        .about-text { font-size:.95rem; line-height:1.7; color:#475569; }
        .principal-card { background:#fff; border-radius:14px; padding:1.5rem; box-shadow:0 4px 15px rgba(0,0,0,.06); text-align:center; }
        .principal-card img { width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:1rem; border:3px solid var(--primary); }
        .principal-card h4 { color:var(--primary); margin-bottom:.3rem; }
        .principal-card p { font-size:.85rem; color:#64748b; line-height:1.6; font-style:italic; }

        /* FACILITIES */
        .facilities-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:1rem; }
        .facility-item { background:#fff; border-radius:10px; padding:1rem; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,.05); font-size:.88rem; font-weight:600; color:#334155; }
        .facility-item i { font-size:1.5rem; color:var(--primary); display:block; margin-bottom:.5rem; }

        /* NOTICES */
        .notice-list { display:flex; flex-direction:column; gap:.8rem; }
        .notice-item { background:#fff; border-radius:10px; padding:1rem 1.2rem; box-shadow:0 2px 8px rgba(0,0,0,.05); display:flex; justify-content:space-between; align-items:start; gap:1rem; }
        .notice-item h5 { font-size:.95rem; font-weight:700; color:#1e293b; margin-bottom:.2rem; }
        .notice-item p { font-size:.82rem; color:#64748b; margin:0; }
        .notice-date { font-size:.75rem; color:#94a3b8; white-space:nowrap; margin-top:.2rem; }

        /* ENQUIRY */
        .enquiry-section { background:var(--gradient); padding:3rem 1.5rem; }
        .enquiry-inner { max-width:600px; margin:0 auto; }
        .enquiry-inner h3 { color:#fff; font-size:1.5rem; font-weight:800; margin-bottom:.3rem; text-align:center; }
        .enquiry-inner .sub { color:rgba(255,255,255,.8); text-align:center; margin-bottom:1.5rem; font-size:.9rem; }
        .enquiry-form { background:#fff; border-radius:14px; padding:1.5rem; box-shadow:0 8px 30px rgba(0,0,0,.15); }
        .enquiry-form label { font-size:.78rem; font-weight:600; color:#374151; display:block; margin-bottom:.3rem; }
        .enquiry-form input, .enquiry-form select, .enquiry-form textarea { width:100%; padding:.6rem .8rem; border:1.5px solid #d1d5db; border-radius:8px; font-size:.88rem; font-family:inherit; margin-bottom:.8rem; }
        .enquiry-form input:focus, .enquiry-form select:focus, .enquiry-form textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(26,54,93,.1); }
        .btn-enquiry { width:100%; padding:.7rem; background:var(--primary); color:#fff; border:none; border-radius:8px; font-size:.9rem; font-weight:700; cursor:pointer; font-family:inherit; }
        .btn-enquiry:hover { opacity:.9; }

        /* CONTACT */
        .contact-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:1.5rem; }
        .contact-item { display:flex; align-items:start; gap:.8rem; }
        .contact-item i { font-size:1.3rem; color:var(--primary); margin-top:.2rem; }
        .contact-item h5 { font-size:.85rem; font-weight:700; color:#1e293b; margin-bottom:.1rem; }
        .contact-item p { font-size:.85rem; color:#64748b; margin:0; }

        /* FOOTER */
        .footer { background:#0f172a; color:rgba(255,255,255,.6); text-align:center; padding:1.5rem; font-size:.8rem; }
        .social-links { display:flex; justify-content:center; gap:1rem; margin-bottom:.8rem; }
        .social-links a { color:rgba(255,255,255,.6); font-size:1.2rem; transition:color .2s; }
        .social-links a:hover { color:#fff; }

        /* SUCCESS ALERT */
        .alert-success-custom { background:#dcfce7; color:#166534; padding:.8rem 1rem; border-radius:8px; font-size:.88rem; margin-bottom:1rem; text-align:center; font-weight:600; }

        /* MOBILE */
        @media (max-width:768px) {
            .nav-links a:not(.btn-login) { display:none; }
            .hero h1 { font-size:1.6rem; }
            .hero { padding:2.5rem 1rem; }
            .about-grid { grid-template-columns:1fr; }
            .stats { margin-top:-1.5rem; }
            .stat-card .num { font-size:1.4rem; }
            .hero-actions { flex-direction:column; align-items:center; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="nav">
    <div class="nav-inner">
        <div class="nav-brand">
            @if($school->logo_path)
                <img src="{{ asset('storage/'.$school->logo_path) }}" alt="{{ $school->name }}">
            @endif
            <span>{{ $school->name }}</span>
        </div>
        <div class="nav-links">
            <a href="#about">About</a>
            <a href="#notices">Notices</a>
            <a href="#contact">Contact</a>
            <a href="#enquiry">Admission</a>
            <a href="{{ route('auth.login') }}?school={{ $school->code }}" class="btn-login"><i class="bi bi-box-arrow-in-right"></i> Login to Portal</a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="hero-content">
        @if($school->logo_path)
        <div class="hero-logo"><img src="{{ asset('storage/'.$school->logo_path) }}" alt="{{ $school->name }}"></div>
        @endif
        <h1>{{ $school->name }}</h1>
        <p>{{ $school->city }}{{ $school->address ? ', '.$school->address : '' }}</p>
        @if($school->established_year)
            <p style="font-size:.85rem;opacity:.7">Established {{ $school->established_year }}</p>
        @endif
        <div class="hero-meta">
            @if($school->phone)<span><i class="bi bi-telephone"></i> {{ $school->phone }}</span>@endif
            @if($school->email)<span><i class="bi bi-envelope"></i> {{ $school->email }}</span>@endif
            @if($school->code)<span><i class="bi bi-hash"></i> {{ $school->code }}</span>@endif
        </div>
        <div class="hero-actions">
            <a href="{{ route('auth.login') }}?school={{ $school->code }}" class="btn-hero btn-hero-primary"><i class="bi bi-box-arrow-in-right"></i> Login to Portal</a>
            <a href="#enquiry" class="btn-hero btn-hero-outline"><i class="bi bi-pencil-square"></i> Admission Enquiry</a>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats">
    <div class="stats-grid">
        <div class="stat-card"><div class="num">{{ $studentCount }}</div><div class="lbl">Students</div></div>
        <div class="stat-card"><div class="num">{{ $teacherCount }}</div><div class="lbl">Teachers</div></div>
        @if($school->established_year)
        <div class="stat-card"><div class="num">{{ date('Y') - (int)$school->established_year }}+</div><div class="lbl">Years</div></div>
        @endif
        @if(count($facilities))
        <div class="stat-card"><div class="num">{{ count($facilities) }}</div><div class="lbl">Facilities</div></div>
        @endif
    </div>
</div>

{{-- ABOUT + PRINCIPAL --}}
<section class="section" id="about">
    <div class="section-title">About Our School</div>
    <div class="section-sub">Know more about our institution</div>
    <div class="about-grid">
        <div class="about-text">
            @if($school->about)
                {!! nl2br(e($school->about)) !!}
            @else
                <p>Welcome to <strong>{{ $school->name }}</strong>, located in {{ $school->city }}. We are committed to providing quality education and nurturing young minds for a brighter future.</p>
                <p>Our institution focuses on academic excellence, character building, and holistic development of every student.</p>
            @endif
        </div>
        @if($school->principal_name)
        <div class="principal-card">
            @if($school->principal_photo)
                <img src="{{ asset('storage/'.$school->principal_photo) }}" alt="{{ $school->principal_name }}">
            @else
                <div style="width:100px;height:100px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#fff;font-size:2rem;font-weight:800">
                    {{ strtoupper(substr($school->principal_name, 0, 1)) }}
                </div>
            @endif
            <h4>{{ $school->principal_name }}</h4>
            <div style="font-size:.78rem;color:var(--accent);font-weight:600;margin-bottom:.8rem">PRINCIPAL</div>
            @if($school->principal_message)
                <p>"{{ $school->principal_message }}"</p>
            @endif
        </div>
        @endif
    </div>
</section>

{{-- FACILITIES --}}
@if(count($facilities))
<section class="section" style="background:#fff">
    <div class="section-title">Our Facilities</div>
    <div class="section-sub">What we offer to our students</div>
    <div class="facilities-grid">
        @php
            $icons = [
                'library' => 'bi-book', 'computer' => 'bi-pc-display', 'lab' => 'bi-eyedropper',
                'science' => 'bi-eyedropper', 'sports' => 'bi-trophy', 'playground' => 'bi-tree',
                'transport' => 'bi-bus-front', 'hostel' => 'bi-building', 'wifi' => 'bi-wifi',
                'smart class' => 'bi-display', 'auditorium' => 'bi-mic', 'cafeteria' => 'bi-cup-hot',
                'music' => 'bi-music-note-beamed', 'art' => 'bi-palette', 'dance' => 'bi-music-player',
                'yoga' => 'bi-heart-pulse', 'cctv' => 'bi-camera-video', 'medical' => 'bi-hospital',
            ];
        @endphp
        @foreach($facilities as $f)
            @php
                $icon = 'bi-check-circle';
                foreach ($icons as $key => $ic) { if (str_contains(strtolower($f), $key)) { $icon = $ic; break; } }
            @endphp
            <div class="facility-item"><i class="bi {{ $icon }}"></i>{{ $f }}</div>
        @endforeach
    </div>
</section>
@endif

{{-- NOTICES --}}
@if($notices->isNotEmpty())
<section class="section" id="notices">
    <div class="section-title">Latest Notices</div>
    <div class="section-sub">Stay updated with school announcements</div>
    <div class="notice-list">
        @foreach($notices as $notice)
        <div class="notice-item">
            <div>
                <h5>{{ $notice->title }}</h5>
                <p>{{ Str::limit(strip_tags($notice->content), 120) }}</p>
            </div>
            <div class="notice-date">{{ $notice->created_at->format('d M Y') }}</div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ADMISSION ENQUIRY --}}
<section class="enquiry-section" id="enquiry">
    <div class="enquiry-inner">
        <h3>Admission Enquiry</h3>
        <div class="sub">Interested in enrolling your child? Fill the form below.</div>
        <div class="enquiry-form">
            @if(session('enquiry_success'))
                <div class="alert-success-custom"><i class="bi bi-check-circle"></i> {{ session('enquiry_success') }}</div>
            @endif
            <form method="POST" action="{{ route('school.enquiry', $school->code) }}">
                @csrf
                <label>Student Name *</label>
                <input type="text" name="student_name" required placeholder="Enter student's full name" value="{{ old('student_name') }}">

                <label>Guardian Name *</label>
                <input type="text" name="guardian_name" required placeholder="Father / Mother / Guardian name" value="{{ old('guardian_name') }}">

                <label>Phone Number *</label>
                <input type="tel" name="phone" required placeholder="e.g. 9876543210" value="{{ old('phone') }}">

                <label>Class Seeking Admission *</label>
                <select name="class_seeking" required>
                    <option value="">Select class</option>
                    @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                        <option value="{{ $c }}" @selected(old('class_seeking')==$c)>{{ is_numeric($c) ? 'Class '.$c : $c }}</option>
                    @endforeach
                </select>

                <label>Message (Optional)</label>
                <textarea name="message" rows="3" placeholder="Any specific query...">{{ old('message') }}</textarea>

                <button type="submit" class="btn-enquiry"><i class="bi bi-send"></i> Submit Enquiry</button>
            </form>
        </div>
    </div>
</section>

{{-- CONTACT --}}
<section class="section" id="contact">
    <div class="section-title">Contact Us</div>
    <div class="section-sub">Get in touch with us</div>
    <div class="contact-grid">
        @if($school->address || $school->city)
        <div class="contact-item">
            <i class="bi bi-geo-alt"></i>
            <div><h5>Address</h5><p>{{ $school->address ?? '' }} {{ $school->city ?? '' }}</p></div>
        </div>
        @endif
        @if($school->phone)
        <div class="contact-item">
            <i class="bi bi-telephone"></i>
            <div><h5>Phone</h5><p>{{ $school->phone }}</p></div>
        </div>
        @endif
        @if($school->email)
        <div class="contact-item">
            <i class="bi bi-envelope"></i>
            <div><h5>Email</h5><p>{{ $school->email }}</p></div>
        </div>
        @endif
        @if($school->website)
        <div class="contact-item">
            <i class="bi bi-globe"></i>
            <div><h5>Website</h5><p><a href="{{ $school->website }}" target="_blank">{{ $school->website }}</a></p></div>
        </div>
        @endif
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer">
    <div class="social-links">
        @if($school->facebook)<a href="{{ $school->facebook }}" target="_blank"><i class="bi bi-facebook"></i></a>@endif
        @if($school->youtube)<a href="{{ $school->youtube }}" target="_blank"><i class="bi bi-youtube"></i></a>@endif
        @if($school->instagram)<a href="{{ $school->instagram }}" target="_blank"><i class="bi bi-instagram"></i></a>@endif
        @if($school->phone)
        <a href="https://wa.me/91{{ preg_replace('/[^0-9]/','',$school->phone) }}" target="_blank"><i class="bi bi-whatsapp"></i></a>
        @endif
    </div>
    <p>&copy; {{ date('Y') }} {{ $school->name }}. All rights reserved.</p>
    <p style="margin-top:.3rem;opacity:.6">Powered by School Portal</p>
</footer>

{{-- Smooth scroll --}}
<script>
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const t = document.querySelector(a.getAttribute('href'));
        if (t) t.scrollIntoView({ behavior:'smooth', block:'start' });
    });
});
</script>
</body>
</html>

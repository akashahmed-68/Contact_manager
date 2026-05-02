<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Contact Manager') }} — Contacts that work for you</title>
    <meta name="description" content="A fast, private, and beautiful contact manager. Store, search, and manage your contacts with full CRUD control.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ── CSS Variables ── */
        :root {
            --bg-primary:    #09090F;
            --bg-card:       #1A1A2E;
            --bg-secondary:  #0F0F1A;
            --teal:          #00E5C3;
            --teal-dark:     #00B89A;
            --purple:        #9B7FFF;
            --pink:          #FF6B9D;
            --text-primary:  #F0F0FF;
            --text-secondary:#9898B8;
            --text-muted:    #5A5A7A;
            --border:        rgba(255,255,255,0.07);
            --border-accent: rgba(0,229,195,0.25);
            --nav-height:    70px;
        }

        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: var(--text-muted) var(--bg-secondary);
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-secondary); }
        ::-webkit-scrollbar-thumb { background: var(--text-muted); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--teal-dark); }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }
        em { font-style: italic; }

        /* ── Utility ── */
        .teal  { color: var(--teal); }
        .syne  { font-family: 'Syne', sans-serif; }

        /* ── Animations ── */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(1.4); }
        }
        @keyframes float-up {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-10px); }
        }
        @keyframes float-down {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(10px); }
        }
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ════════════════════════════════════════
           NAVBAR
        ════════════════════════════════════════ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--nav-height);
            z-index: 1000;
            background: rgba(9,9,15,0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
        }
        .navbar__inner {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar__brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.3px;
            color: var(--text-primary);
        }
        .navbar__logo-wrap {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--teal), var(--purple));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .navbar__logo-wrap svg {
            width: 20px;
            height: 20px;
            fill: #fff;
        }
        .navbar__nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            white-space: nowrap;
        }
        .btn-ghost {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover {
            color: var(--text-primary);
            border-color: rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.04);
        }
        .btn-teal {
            background: linear-gradient(135deg, var(--teal), var(--teal-dark));
            color: #09090F;
            font-weight: 700;
        }
        .btn-teal:hover {
            background: linear-gradient(135deg, #1fffd6, var(--teal));
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(0,229,195,0.3);
        }
        .btn-lg {
            padding: 13px 28px;
            font-size: 1rem;
            border-radius: 12px;
        }

        /* ════════════════════════════════════════
           HERO
        ════════════════════════════════════════ */
        .hero {
            padding-top: calc(var(--nav-height) + 80px);
            padding-bottom: 100px;
            padding-left: 24px;
            padding-right: 24px;
        }
        .hero__inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }
        .hero__left {
            animation: fade-in-up 0.7s ease both;
        }
        .hero__badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,229,195,0.08);
            border: 1px solid var(--border-accent);
            border-radius: 100px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--teal);
            letter-spacing: 0.5px;
            margin-bottom: 28px;
        }
        .hero__badge-dot {
            width: 7px;
            height: 7px;
            background: var(--teal);
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        .hero__h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(2.8rem, 5vw, 5rem);
            line-height: 1.08;
            letter-spacing: -2px;
            color: var(--text-primary);
            margin-bottom: 24px;
        }
        .hero__h1 em {
            color: var(--teal);
            font-style: italic;
        }
        .hero__sub {
            font-size: 1.1rem;
            font-weight: 300;
            color: var(--text-secondary);
            line-height: 1.7;
            max-width: 480px;
            margin-bottom: 36px;
        }
        .hero__cta {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }
        .hero__stats {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        }
        .hero__stat {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .hero__stat-num {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--teal);
            line-height: 1;
        }
        .hero__stat-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .hero__stat-divider {
            width: 1px;
            height: 36px;
            background: var(--border);
            align-self: center;
        }

        /* ── Hero Visual (right column) ── */
        .hero__right {
            position: relative;
            animation: fade-in-up 0.7s 0.15s ease both;
        }
        .dashboard-window {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.04);
        }
        .window-titlebar {
            background: var(--bg-secondary);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--border);
        }
        .window-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .dot-red    { background: #FF5F57; }
        .dot-yellow { background: #FEBC2E; }
        .dot-green  { background: #28C840; }
        .window-title {
            margin-left: 8px;
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        .window-body { padding: 18px; }

        .mock-search {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .mock-search-icon { color: var(--text-muted); font-size: 0.9rem; }
        .mock-search-text { font-size: 0.82rem; color: var(--text-muted); }
        .mock-search-kbd {
            margin-left: auto;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            border-radius: 5px;
            padding: 2px 7px;
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        .contact-list { display: flex; flex-direction: column; gap: 4px; }
        .contact-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 10px;
            border-radius: 10px;
            transition: background 0.15s;
        }
        .contact-row:hover { background: rgba(255,255,255,0.04); }
        .contact-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
            flex-shrink: 0;
            color: #09090F;
        }
        .av-teal   { background: linear-gradient(135deg, var(--teal), var(--teal-dark)); }
        .av-purple { background: linear-gradient(135deg, var(--purple), #7B5FDF); }
        .av-pink   { background: linear-gradient(135deg, var(--pink), #E0508A); }
        .av-blue   { background: linear-gradient(135deg, #60A5FA, #3B82F6); color: #fff; }
        .av-orange { background: linear-gradient(135deg, #FB923C, #EA580C); color: #fff; }

        .contact-info { flex: 1; min-width: 0; }
        .contact-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .contact-role {
            font-size: 0.72rem;
            color: var(--text-muted);
        }
        .contact-tag {
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 100px;
            white-space: nowrap;
        }
        .tag-teal   { background: rgba(0,229,195,0.12); color: var(--teal); }
        .tag-purple { background: rgba(155,127,255,0.12); color: var(--purple); }
        .tag-pink   { background: rgba(255,107,157,0.12); color: var(--pink); }
        .tag-blue   { background: rgba(96,165,250,0.12); color: #60A5FA; }
        .tag-orange { background: rgba(251,146,60,0.12); color: #FB923C; }

        /* Floating cards */
        .float-card {
            position: absolute;
            background: var(--bg-card);
            border: 1px solid var(--border-accent);
            border-radius: 14px;
            padding: 12px 16px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 160px;
        }
        .float-card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .float-card-icon-teal   { background: rgba(0,229,195,0.15); }
        .float-card-icon-purple { background: rgba(155,127,255,0.15); }
        .float-card-num {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            color: var(--text-primary);
            line-height: 1;
        }
        .float-card-label {
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        .float-top-right {
            top: -20px;
            right: -20px;
            animation: float-up 3.5s ease-in-out infinite;
        }
        .float-bottom-left {
            bottom: -20px;
            left: -20px;
            animation: float-down 4s ease-in-out infinite;
        }

        /* ════════════════════════════════════════
           STATS BAND
        ════════════════════════════════════════ */
        .stats-band {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 48px 24px;
        }
        .stats-band__inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            text-align: center;
        }
        .stat-item {}
        .stat-item__num {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.8rem;
            color: var(--teal);
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-item__label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
        .stat-item__sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ════════════════════════════════════════
           FEATURES
        ════════════════════════════════════════ */
        .features {
            padding: 100px 24px;
        }
        .section-header {
            text-align: center;
            margin-bottom: 64px;
        }
        .section-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 14px;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            letter-spacing: -1px;
            color: var(--text-primary);
            margin-bottom: 16px;
        }
        .section-sub {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 300;
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
        }
        .features__grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--teal), var(--purple));
            opacity: 0;
            transition: opacity 0.25s;
        }
        .feature-card:hover {
            border-color: var(--border-accent);
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(0,0,0,0.35);
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 18px;
            display: block;
        }
        .feature-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        .feature-desc {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.65;
            font-weight: 300;
        }

        /* ════════════════════════════════════════
           TESTIMONIALS
        ════════════════════════════════════════ */
        .testimonials {
            padding: 0 24px 100px;
            background: var(--bg-primary);
        }
        .testimonials__grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .testimonial-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            transition: border-color 0.25s, transform 0.25s;
        }
        .testimonial-card:hover {
            border-color: var(--border-accent);
            transform: translateY(-3px);
        }
        .testimonial-stars {
            color: var(--teal);
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }
        .testimonial-quote {
            font-size: 0.92rem;
            color: var(--text-secondary);
            font-style: italic;
            line-height: 1.7;
            margin-bottom: 22px;
            font-weight: 300;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .testimonial-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal), var(--teal-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: #09090F;
            flex-shrink: 0;
        }
        .testimonial-name {
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--text-primary);
        }
        .testimonial-role {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* ════════════════════════════════════════
           BOTTOM CTA
        ════════════════════════════════════════ */
        .cta-section {
            padding: 100px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 400px;
            background: radial-gradient(ellipse, rgba(0,229,195,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .cta-section__inner {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        .cta-section__title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            letter-spacing: -1.5px;
            color: var(--text-primary);
            margin-bottom: 20px;
            line-height: 1.1;
        }
        .cta-section__sub {
            font-size: 1.05rem;
            color: var(--text-secondary);
            font-weight: 300;
            line-height: 1.7;
            margin-bottom: 40px;
        }
        .cta-section__buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* ════════════════════════════════════════
           FOOTER
        ════════════════════════════════════════ */
        .footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            padding: 28px 24px;
        }
        .footer__inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .footer__copy {
            font-size: 0.82rem;
            color: var(--text-muted);
        }
        .footer__links {
            display: flex;
            gap: 20px;
        }
        .footer__link {
            font-size: 0.82rem;
            color: var(--text-muted);
            transition: color 0.2s;
        }
        .footer__link:hover { color: var(--teal); }

        /* ════════════════════════════════════════
           RESPONSIVE
        ════════════════════════════════════════ */
        @media (max-width: 1024px) {
            .features__grid,
            .testimonials__grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .stats-band__inner {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero__inner {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .hero__right { display: none; }
            .hero__h1 { font-size: 2.8rem; letter-spacing: -1px; }
            .features__grid { grid-template-columns: 1fr; }
            .testimonials__grid { grid-template-columns: 1fr; }
            .stats-band__inner { grid-template-columns: repeat(2, 1fr); }
            .navbar__nav .btn-ghost { display: none; }
        }

        @media (max-width: 480px) {
            .stats-band__inner { grid-template-columns: 1fr 1fr; gap: 24px; }
            .hero__stats { gap: 20px; }
            .hero__stat-divider { display: none; }
            .footer__inner { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<!-- ════════════════════════════════════════
     NAVBAR
════════════════════════════════════════ -->
<nav class="navbar">
    <div class="navbar__inner">
        <!-- Brand -->
        <a href="{{ url('/') }}" class="navbar__brand">
            <div class="navbar__logo-wrap">
                <x-application-logo style="width:20px;height:20px;fill:#fff;" />
            </div>
            {{ config('app.name', 'Contact') }}&nbsp;<span class="teal">Manager</span>
        </a>

        <!-- Nav links -->
        <div class="navbar__nav">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-ghost">Dashboard</a>
                <a href="{{ url('/contacts') }}" class="btn btn-teal">My Contacts</a>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-ghost">Sign in</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-teal">Get started free</a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<!-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ -->
<section class="hero">
    <div class="hero__inner">

        <!-- Left: Text -->
        <div class="hero__left">
            <div class="hero__badge">
                <span class="hero__badge-dot"></span>
                Simple &middot; Secure &middot; Yours
            </div>

            <h1 class="hero__h1">
                Contacts that<br>
                <em>work for you,</em><br>
                not against you
            </h1>

            <p class="hero__sub">
                A clean, private contact manager built for people who value speed and simplicity.
                Store, search, and manage every contact — all in one place, all yours.
            </p>

            <div class="hero__cta">
                @auth
                    <a href="{{ url('/contacts') }}" class="btn btn-teal btn-lg">My Contacts</a>
                    <a href="{{ url('/dashboard') }}" class="btn btn-ghost btn-lg">Dashboard &rarr;</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-teal btn-lg">Start free</a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-lg">Sign in &rarr;</a>
                    @endif
                @endauth
            </div>

            <div class="hero__stats">
                <div class="hero__stat">
                    <span class="hero__stat-num">Fast</span>
                    <span class="hero__stat-label">Instant search</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <span class="hero__stat-num">100%</span>
                    <span class="hero__stat-label">Private to you</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <span class="hero__stat-num">CRUD</span>
                    <span class="hero__stat-label">Full control</span>
                </div>
            </div>
        </div>

        <!-- Right: Dashboard mockup -->
        <div class="hero__right">
            <div class="dashboard-window">
                <!-- Title bar -->
                <div class="window-titlebar">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                    <span class="window-title">contacts — My Contacts</span>
                </div>

                <!-- Body -->
                <div class="window-body">
                    <!-- Search bar -->
                    <div class="mock-search">
                        <span class="mock-search-icon">&#128269;</span>
                        <span class="mock-search-text">Search contacts…</span>
                        <span class="mock-search-kbd">⌘K</span>
                    </div>

                    <!-- Contact rows -->
                    <div class="contact-list">
                        <div class="contact-row">
                            <div class="contact-avatar av-teal">AJ</div>
                            <div class="contact-info">
                                <div class="contact-name">Alex Johnson</div>
                                <div class="contact-role">Product Designer</div>
                            </div>
                            <span class="contact-tag tag-teal">Design</span>
                        </div>
                        <div class="contact-row">
                            <div class="contact-avatar av-purple">SM</div>
                            <div class="contact-info">
                                <div class="contact-name">Sara Mitchell</div>
                                <div class="contact-role">Engineering Lead</div>
                            </div>
                            <span class="contact-tag tag-purple">Dev</span>
                        </div>
                        <div class="contact-row">
                            <div class="contact-avatar av-pink">RK</div>
                            <div class="contact-info">
                                <div class="contact-name">Ryan Kim</div>
                                <div class="contact-role">Marketing Manager</div>
                            </div>
                            <span class="contact-tag tag-pink">Marketing</span>
                        </div>
                        <div class="contact-row">
                            <div class="contact-avatar av-blue">LP</div>
                            <div class="contact-info">
                                <div class="contact-name">Laura Perez</div>
                                <div class="contact-role">Sales Director</div>
                            </div>
                            <span class="contact-tag tag-blue">Sales</span>
                        </div>
                        <div class="contact-row">
                            <div class="contact-avatar av-orange">TN</div>
                            <div class="contact-info">
                                <div class="contact-name">Tom Nguyen</div>
                                <div class="contact-role">DevOps Engineer</div>
                            </div>
                            <span class="contact-tag tag-orange">Ops</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating card: top-right -->
            <div class="float-card float-top-right">
                <div class="float-card-icon float-card-icon-teal">&#128101;</div>
                <div>
                    <div class="float-card-num">+12 contacts</div>
                    <div class="float-card-label">Added this week</div>
                </div>
            </div>

            <!-- Floating card: bottom-left -->
            <div class="float-card float-bottom-left">
                <div class="float-card-icon float-card-icon-purple">&#10024;</div>
                <div>
                    <div class="float-card-num">3 new today</div>
                    <div class="float-card-label">Latest additions</div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ════════════════════════════════════════
     STATS BAND
════════════════════════════════════════ -->
<section class="stats-band">
    <div class="stats-band__inner">
        <div class="stat-item">
            <div class="stat-item__num">10&times;</div>
            <div class="stat-item__label">Faster lookup</div>
            <div class="stat-item__sub">vs. spreadsheets</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">100%</div>
            <div class="stat-item__label">Private</div>
            <div class="stat-item__sub">Your data, your rules</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">5min</div>
            <div class="stat-item__label">Setup time</div>
            <div class="stat-item__sub">Register and go</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">CRUD</div>
            <div class="stat-item__label">Full control</div>
            <div class="stat-item__sub">Create, read, update, delete</div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     FEATURES
════════════════════════════════════════ -->
<section class="features">
    <div class="section-header">
        <span class="section-label">Features</span>
        <h2 class="section-title">Everything you need, nothing you don't</h2>
        <p class="section-sub">Built with a focus on speed, privacy, and a clean interface that stays out of your way.</p>
    </div>

    <div class="features__grid">
        <div class="feature-card">
            <span class="feature-icon">&#128100;</span>
            <div class="feature-title">Rich Profiles</div>
            <p class="feature-desc">Store names, emails, phone numbers, roles, and social links — everything in one structured profile per contact.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#128269;</span>
            <div class="feature-title">Instant Search</div>
            <p class="feature-desc">Find any contact in milliseconds. Search by name, role, or any field — results appear as you type.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#128274;</span>
            <div class="feature-title">Private by Default</div>
            <p class="feature-desc">Your contacts are visible only to you. No sharing, no leaking, no surprises. Full data isolation per user.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#128737;</span>
            <div class="feature-title">Role-Based Access</div>
            <p class="feature-desc">Admin and user roles keep things organized. Admins get a full overview; users manage only their own contacts.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#9997;</span>
            <div class="feature-title">Full CRUD</div>
            <p class="feature-desc">Create, view, edit, and delete contacts with a clean UI. Every action is one click away, no friction.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#128279;</span>
            <div class="feature-title">Social Links</div>
            <p class="feature-desc">Attach LinkedIn, Twitter, GitHub, or any URL to a contact. Keep all their online presence in one place.</p>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════ -->
<section class="testimonials">
    <div class="section-header">
        <span class="section-label">Testimonials</span>
        <h2 class="section-title">Loved by people who value simplicity</h2>
        <p class="section-sub">Here's what a few early users had to say after switching to Contact Manager.</p>
    </div>

    <div class="testimonials__grid">
        <div class="testimonial-card">
            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">"Finally a contact manager that doesn't try to be a CRM. It's fast, clean, and everything I add stays exactly where I left it."</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">JL</div>
                <div>
                    <div class="testimonial-name">Jamie Lee</div>
                    <div class="testimonial-role">Freelance Developer</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">"I moved all my networking contacts here after a conference. The search is instant and the interface is genuinely beautiful."</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar" style="background: linear-gradient(135deg, var(--purple), #7B5FDF);">MR</div>
                <div>
                    <div class="testimonial-name">Maya Rodriguez</div>
                    <div class="testimonial-role">Startup Founder</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">"Setup took under five minutes. I love that my data is private and the dark theme is easy on the eyes during late-night sessions."</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar" style="background: linear-gradient(135deg, var(--pink), #E0508A);">DK</div>
                <div>
                    <div class="testimonial-name">David Kim</div>
                    <div class="testimonial-role">Product Manager</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     BOTTOM CTA
════════════════════════════════════════ -->
<section class="cta-section">
    <div class="cta-section__inner">
        <span class="section-label">Get started</span>
        <h2 class="cta-section__title">Your contacts deserve a better home</h2>
        <p class="cta-section__sub">
            Stop juggling spreadsheets and scattered notes. Bring all your contacts into one fast,
            private, and beautifully designed space — in minutes.
        </p>
        <div class="cta-section__buttons">
            @auth
                <a href="{{ url('/contacts') }}" class="btn btn-teal btn-lg">My Contacts</a>
                <a href="{{ url('/dashboard') }}" class="btn btn-ghost btn-lg">Dashboard &rarr;</a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-teal btn-lg">Create free account</a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-lg">Sign in &rarr;</a>
                @endif
            @endauth
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     FOOTER
════════════════════════════════════════ -->
<footer class="footer">
    <div class="footer__inner">
        <span class="footer__copy">
            &copy; {{ date('Y') }} {{ config('app.name', 'Contact Manager') }}. All rights reserved.
        </span>
        <div class="footer__links">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="footer__link">Login</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="footer__link">Register</a>
            @endif
        </div>
    </div>
</footer>

</body>
</html>

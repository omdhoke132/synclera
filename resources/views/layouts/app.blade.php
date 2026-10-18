<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- SYNCLERA THEME PRELOAD FIX v2 -->
    <script>(function(){try{var t=localStorage.getItem('synclera-theme');if(t!=='dark'&&t!=='light'){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}document.documentElement.setAttribute('data-theme',t);}catch(e){document.documentElement.setAttribute('data-theme','light');}})();</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172554">
    <meta name="description" content="Synclera — attendance intelligence and academic progress in one connected workspace.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('synclera-mark.svg') }}">
    <title>@yield('title', 'Workspace') · Synclera</title>
    <link rel="stylesheet" href="{{ asset('synclera.css') }}">
    <script defer src="{{ asset('synclera.js') }}?v={{ filemtime(public_path('synclera.js')) }}"></script>
</head>
<body class="synclera-app">
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="app-shell" data-app-shell>
    <aside class="sidebar" id="sidebar" aria-label="Main sidebar">
        <div class="sidebar-brand-row">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="Synclera home">
                <img class="brand-mark-img" src="{{ asset('synclera-mark.svg') }}" alt="">
                <span class="brand-copy"><strong>Synclera</strong><small>ACADEMIC INTELLIGENCE</small></span>
            </a>
            <button class="sidebar-close" type="button" data-menu-close aria-label="Close navigation">×</button>
        </div>

        <div class="nav-caption"><span>WORKSPACE</span><i></i></div>
        <nav class="side-nav" aria-label="Primary navigation">
            <a class="nav-link {{ request()->routeIs('dashboard', 'admin.dashboard', 'faculty.dashboard', 'student.dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10.5 8.5-7 8.5 7M5.5 9.5v10h13v-10M9.5 19.5v-6h5v6"/></svg>
                <span class="nav-link-copy">{{ auth()->user()->role === 'student' ? 'My attendance' : 'Overview' }}</span><span class="nav-active-mark"></span>
            </a>

            @if(in_array(auth()->user()->role, ['admin', 'faculty'], true))
                @if(\Illuminate\Support\Facades\Route::has('sessions.index'))
                <a class="nav-link {{ request()->routeIs('sessions.*') ? 'active' : '' }}" href="{{ route('sessions.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="15" rx="3"/><path d="M7.5 3.5v4M16.5 3.5v4M3.5 10h17M8 14h3M8 17h6"/></svg>
                    <span class="nav-link-copy">Class sessions</span><span class="nav-active-mark"></span>
                </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('subjects.manage.index'))
                <a class="nav-link {{ request()->routeIs('subjects.manage.*') ? 'active' : '' }}" href="{{ route('subjects.manage.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/><path d="m4 12 8 4.5 8-4.5M4 16.5 12 21l8-4.5"/></svg>
                    <span class="nav-link-copy">Subjects</span><span class="nav-active-mark"></span>
                </a>
                @endif
                @if(auth()->user()->role === 'admin' && \Illuminate\Support\Facades\Route::has('admin.students.index'))
                <a class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.8a4.2 4.2 0 0 0-4.2-4.2H7.7a4.2 4.2 0 0 0-4.2 4.2V20M9.8 10.8a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6ZM16 3.5a3.8 3.8 0 0 1 0 7.3M17 14h.3a4.2 4.2 0 0 1 4.2 4.2V20"/></svg>
                    <span class="nav-link-copy">Students</span><span class="nav-active-mark"></span>
                </a>
                @elseif(\Illuminate\Support\Facades\Route::has('students.index'))
                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.8a4.2 4.2 0 0 0-4.2-4.2H7.7a4.2 4.2 0 0 0-4.2 4.2V20M9.8 10.8a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6ZM16 3.5a3.8 3.8 0 0 1 0 7.3M17 14h.3a4.2 4.2 0 0 1 4.2 4.2V20"/></svg>
                    <span class="nav-link-copy">Students</span><span class="nav-active-mark"></span>
                </a>
                @endif
                @if(auth()->user()->role === 'admin' && \Illuminate\Support\Facades\Route::has('admin.faculty.index'))
                <a class="nav-link {{ request()->routeIs('admin.faculty.*') ? 'active' : '' }}" href="{{ route('admin.faculty.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.8a4.2 4.2 0 0 0-4.2-4.2H7.7a4.2 4.2 0 0 0-4.2 4.2V20M9.8 10.8a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6ZM17 8h5M19.5 5.5v5"/></svg>
                    <span class="nav-link-copy">Faculty</span><span class="nav-active-mark"></span>
                </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('reports.index'))
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V12M10 20V5M16 20v-9M22 20H2"/></svg>
                    <span class="nav-link-copy">Reports & insights</span><span class="nav-active-mark"></span>
                </a>
                @endif
                <a class="nav-link {{ request()->routeIs('corrections.*') ? 'active' : '' }}" href="{{ route('corrections.index') }}"><span class="nav-icon">↺</span><span class="nav-link-copy">Correction requests</span></a>
            @endif
            @if(auth()->user()->role === 'student')
                <a class="nav-link {{ request()->routeIs('student.corrections.*') ? 'active' : '' }}" href="{{ route('student.corrections.index') }}"><span class="nav-icon">↺</span><span class="nav-link-copy">Correction requests</span></a>
            @endif
                    @if(auth()->user()->role === 'admin')
                <a class="nav-link {{ request()->routeIs('admin.administrators.*') ? 'active' : '' }}" href="{{ route('admin.administrators.index') }}"><span class="nav-icon">♙</span>Administrators</a>
                @if(\Illuminate\Support\Facades\Route::has('admin.faculty.index'))
                    <a class="nav-link {{ request()->routeIs('admin.faculty.*') ? 'active' : '' }}" href="{{ route('admin.faculty.index') }}"><span class="nav-icon">♧</span>Faculty management</a>
                @endif
            @endif
</nav>

        <div class="sidebar-bottom">
            <div class="sidebar-foot"><span class="status-dot"></span><span>Synclera workspace</span><span class="version-tag">DEMO</span></div>
        </div>
    </aside>

    <main class="main-area" id="main-content">
        <header class="topbar">
            <div class="topbar-start">
                <button type="button" class="mobile-menu" data-menu-toggle aria-controls="sidebar" aria-expanded="false" aria-label="Open navigation"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
                <div class="crumb"><span class="crumb-home">Synclera</span><span class="crumb-slash">/</span><strong>@yield('section', 'Overview')</strong></div>
            </div>
            <div class="topbar-right">
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true" data-theme-icon="moon"><path d="M20.5 15.2A8.4 8.4 0 0 1 8.8 3.5 8.5 8.5 0 1 0 20.5 15.2Z"/></svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true" data-theme-icon="sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <span class="sr-only">Toggle light or dark theme</span>
                </button>
                <span class="local-chip"><span class="status-dot"></span>{{ ucfirst(auth()->user()->role) }} workspace</span>
                <span class="topbar-divider"></span>
                <span class="top-user-name">{{ auth()->user()->name }}</span>
                <span class="top-avatar" aria-label="{{ auth()->user()->name }}">{{ collect(explode(' ', auth()->user()->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit"><span>Sign out</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10M14 8l4 4-4 4M18 12H9"/></svg></button></form>
            </div>
        </header>
        <div class="content-wrap">
            <div class="page-transition">@yield('content')</div>
            <footer class="app-footer"><span><strong>Synclera</strong><span class="footer-sep">·</span> Academic intelligence</span><span>Prototype deployment <span class="footer-sep">•</span> Use demonstration data only</span></footer>
        </div>
    </main>
</div>

<!-- SYNCLERA LOGIN WELCOME OVERLAY -->
@if (session()->has('synclera_welcome'))
    @php($syncleraWelcome = session('synclera_welcome'))
    <div class="synclera-welcome" data-synclera-welcome hidden role="status" aria-live="polite" aria-atomic="true">
        <div class="synclera-welcome__backdrop" data-welcome-dismiss></div>
        <section class="synclera-welcome__card" aria-label="Welcome to Synclera">
            <button class="synclera-welcome__skip" type="button" data-welcome-dismiss aria-label="Skip welcome animation">Skip</button>
            <div class="synclera-welcome__mark" aria-hidden="true">
                <svg viewBox="0 0 72 72" focusable="false">
                    <defs><linearGradient id="syncleraWelcomeGradient" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient></defs>
                    <circle class="synclera-welcome__orbit synclera-welcome__orbit--one" cx="36" cy="36" r="25"/>
                    <ellipse class="synclera-welcome__orbit synclera-welcome__orbit--two" cx="36" cy="36" rx="14" ry="27" transform="rotate(50 36 36)"/>
                    <circle cx="36" cy="36" r="16" fill="url(#syncleraWelcomeGradient)"/>
                    <path d="M44 27.5c-2.1-2-4.7-3-7.9-3-4.8 0-8.1 2.4-8.1 6.2 0 3.4 2.5 4.8 7.7 5.8 4 .8 5.6 1.4 5.6 3 0 1.7-1.8 2.8-4.5 2.8-3 0-5.8-1.2-8.1-3.3" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="56" cy="20" r="3.2" fill="#93c5fd"/><circle cx="14" cy="48" r="2.5" fill="#60a5fa"/>
                </svg>
            </div>
            <p class="synclera-welcome__eyebrow">YOUR ACADEMIC WORKSPACE</p>
            <h1>Welcome to <span>Synclera</span><i>.</i></h1>
            <p class="synclera-welcome__name">{{ $syncleraWelcome['name'] ?? 'there' }}</p>
            <div class="synclera-welcome__role">{{ $syncleraWelcome['role'] ?? 'Your workspace' }}</div>
            <div class="synclera-welcome__progress" aria-hidden="true"><span></span></div>
            <p class="synclera-welcome__caption">A clearer view of what comes next.</p>
        </section>
    </div>
@endif

</body>
</html>

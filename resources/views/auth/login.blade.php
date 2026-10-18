<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- SYNCLERA THEME PRELOAD FIX v2 -->
    <script>(function(){try{var t=localStorage.getItem('synclera-theme');if(t!=='dark'&&t!=='light'){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}document.documentElement.setAttribute('data-theme',t);}catch(e){document.documentElement.setAttribute('data-theme','light');}})();</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172554">
    <meta name="description" content="Sign in to Synclera academic intelligence workspace.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('synclera-mark.svg') }}">
    <title>Sign in · Synclera</title>
    <link rel="stylesheet" href="{{ asset('synclera.css') }}">
    <script defer src="{{ asset('synclera.js') }}?v={{ filemtime(public_path('synclera.js')) }}"></script>
</head>
<body class="auth-body synclera-auth">
    <main class="auth-shell">
        <section class="auth-art" aria-label="Synclera introduction">
            <div class="auth-ambient auth-ambient-one"></div><div class="auth-ambient auth-ambient-two"></div>
            <a class="auth-brand" href="{{ url('/') }}"><img class="auth-brand-mark" src="{{ asset('synclera-mark.svg') }}" alt=""><span><strong>Synclera</strong><small>ACADEMIC INTELLIGENCE</small></span></a>
            <div class="auth-art-copy">
                <div class="auth-eyebrow"><span class="auth-eyebrow-dot"></span> ATTENDANCE, WITH CONTEXT</div>
                <h1>Your campus.<br><span>In sync.</span></h1>
                <p>One connected workspace for attendance, academic signals, and more confident next steps.</p>
                <div class="auth-visual" aria-hidden="true">
                    <div class="visual-orbit orbit-a"></div><div class="visual-orbit orbit-b"></div><div class="visual-orbit orbit-c"></div>
                    <div class="visual-center"><img src="{{ asset('synclera-mark.svg') }}" alt=""></div>
                    <span class="visual-node node-a"></span><span class="visual-node node-b"></span><span class="visual-node node-c"></span>
                    <div class="visual-float-card float-card-top"><span class="float-card-icon">↗</span><span><b>Progress, made visible</b><small>Small steps add up</small></span></div>
                    <div class="visual-float-card float-card-bottom"><span class="float-mini-bars"><i></i><i></i><i></i><i></i><i></i></span><span><b>Attendance insights</b><small>Better signals · earlier support</small></span></div>
                </div>
            </div>
            <div class="auth-art-foot"><span class="auth-orb"></span><span>Designed for learning communities</span><span class="auth-foot-right">01 / CONNECTED</span></div>
        </section>

        <section class="auth-form-side">
            <button type="button" class="theme-toggle auth-theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true" data-theme-icon="moon"><path d="M20.5 15.2A8.4 8.4 0 0 1 8.8 3.5 8.5 8.5 0 1 0 20.5 15.2Z"/></svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true" data-theme-icon="sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <span class="sr-only">Toggle light or dark theme</span>
                </button>
            <div class="auth-form-card">
                <div class="auth-mobile-brand"><img src="{{ asset('synclera-mark.svg') }}" alt=""><span><strong>Synclera</strong><small>ACADEMIC INTELLIGENCE</small></span></div>
                <div class="auth-form-heading">
                    <div class="auth-form-eyebrow">YOUR WORKSPACE AWAITS</div>
                    <h2>Welcome <span>back.</span></h2>
                    <p>Sign in with your college workspace account to continue.</p>
                </div>
                @if (session('status'))<div class="auth-success" role="status">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="auth-error" role="alert"><strong>We couldn't sign you in.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                    @csrf
                    <label for="email">Email address</label>
                    <div class="auth-input-wrap"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@college.edu" required autofocus></div>
                    <div class="auth-label-row"><label for="password">Password</label><span class="auth-secure-note"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Secure sign in</span></div>
                    <div class="auth-input-wrap"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required></div>
                    <label class="remember-row"><input type="checkbox" name="remember" value="1"><span>Keep me signed in on this device</span></label>
                    <button class="btn btn-primary auth-submit" type="submit"><span>Open my workspace</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"/></svg></button>
                </form>
<div class="auth-privacy"><span class="privacy-shield"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v5c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span><span>Your academic workspace, protected.</span></div>
                <a class="btn btn-primary auth-submit"
                   href="https://drive.google.com/file/d/1NwrFkMamlUw8a8oPGisd0X6b_w7XU-4r/view?usp=drive_link"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Open the Synclera project report in a new tab">
                    <span>View Project Report</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14 3h7v7M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                    </svg>
                </a>
            </div>
        </section>
    </main>
</body>
</html>

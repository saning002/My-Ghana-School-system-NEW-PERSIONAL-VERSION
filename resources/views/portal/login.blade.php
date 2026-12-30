<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal — {{ $schoolName ?? 'School' }}</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $th = $loginTheme ?? ['primary'=>'#e9a422','secondary'=>'#0a1f44','navBg'=>'#0a1f44'];
        $bg1 = $th['secondary']; $bg2 = $th['navBg']; $accent = $th['primary'];
    @endphp
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;
               background: linear-gradient(150deg, {{ $bg1 }} 0%, {{ $bg2 }} 100%); position: relative; overflow: hidden; }
        .mesh { position: fixed; inset: 0; pointer-events: none; z-index: 0; }
        .mesh .orb { position: absolute; border-radius: 50%; filter: blur(70px); animation: orb 9s ease-in-out infinite; }
        .mesh .o1 { width: 460px; height: 460px; background: {{ $accent }}30; top: -120px; right: -90px; }
        .mesh .o2 { width: 360px; height: 360px; background: rgba(8,145,178,.18); bottom: -90px; left: -70px; animation-delay: 4s; }
        @keyframes orb { 0%,100%{transform:scale(1);opacity:.8} 50%{transform:scale(1.18);opacity:1} }
        .mesh .dot { position: absolute; border-radius: 50%; background: {{ $accent }}b0; animation: rise linear infinite; }
        @keyframes rise { 0%{transform:translateY(0);opacity:.7} 100%{transform:translateY(-90vh);opacity:0} }

        .card { position: relative; z-index: 2; width: 100%; max-width: 420px; background: #fff; border-radius: 14px;
                padding: 40px 36px 28px; box-shadow: 0 30px 80px rgba(0,0,0,.4); animation: cardIn .5s cubic-bezier(.22,1,.36,1) both; }
        @keyframes cardIn { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
        .logo-row { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 22px; }
        .logo-row img { width: 58px; height: 58px; object-fit: contain; margin-bottom: 11px; }
        .logo-badge { width: 58px; height: 58px; border-radius: 15px; background: {{ $bg1 }}; color: {{ $accent }};
                      display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 11px; }
        .school-name { font-size: 1rem; font-weight: 800; color: {{ $bg1 }}; }
        .school-sub { font-size: .7rem; color: #8a94a6; margin-top: 2px; }
        .log-title { text-align: center; font-size: .82rem; font-weight: 800; letter-spacing: .34em; color: {{ $bg1 }};
                     text-transform: uppercase; margin-bottom: 4px; }
        .log-sub { text-align: center; font-size: .78rem; color: #8a94a6; margin-bottom: 24px; }
        .fld { margin-bottom: 18px; }
        .fld label { display: block; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: {{ $bg1 }}; margin-bottom: 6px; }
        .fld input { width: 100%; border: none; border-bottom: 2px solid #e2e8f0; padding: 10px 2px; font-size: .95rem;
                     color: #111827; outline: none; background: transparent; transition: border-color .2s; font-family: inherit; }
        .fld input:focus { border-bottom-color: {{ $accent }}; }
        .fld input::placeholder { color: #b6bfcc; }
        .fld .hint { font-size: .66rem; color: #b6bfcc; margin-top: 4px; }
        .err { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 11px 14px; color: #b91c1c;
               font-size: .8rem; margin-bottom: 18px; display: flex; gap: 8px; align-items: flex-start; }
        .ok { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 11px 14px; color: #166534;
              font-size: .8rem; margin-bottom: 18px; display: flex; gap: 8px; align-items: flex-start; }
        .closed { background: #fff7ed; border: 1.5px solid #fdba74; border-radius: 12px; padding: 28px 22px; text-align: center; margin-bottom: 20px; }
        .closed i { font-size: 1.6rem; color: #ea580c; display: block; margin-bottom: 10px; }
        .closed h3 { font-size: .95rem; font-weight: 800; color: #9a3412; margin-bottom: 6px; }
        .closed p { font-size: .8rem; color: #7c2d12; line-height: 1.55; }
        .opts { display: flex; align-items: center; justify-content: space-between; margin: 16px 0 20px; }
        .opts span { font-size: .76rem; color: #b6bfcc; }
        .btn { width: 100%; background: {{ $accent }}; color: {{ $bg1 }}; border: none; border-radius: 8px; padding: 14px;
               font-size: .88rem; font-weight: 800; letter-spacing: .05em; cursor: pointer; transition: filter .15s, transform .15s; font-family: inherit; }
        .btn:hover { filter: brightness(.92); transform: translateY(-1px); }
        .back { text-align: center; margin-top: 18px; }
        .back a { font-size: .76rem; color: #8a94a6; text-decoration: none; font-weight: 600; }
        .back a:hover { color: {{ $bg1 }}; }
        .credit { text-align: center; margin-top: 14px; font-size: .68rem; color: #c3cad4; }
        @media (max-width: 440px) { .card { padding: 30px 20px 22px; } }
    </style>
</head>
<body>

<div class="mesh">
    <div class="orb o1"></div><div class="orb o2"></div>
    @for($i = 0; $i < 10; $i++)
    <div class="dot" style="width:{{ 4 + $i % 4 }}px;height:{{ 4 + $i % 4 }}px;left:{{ ($i * 67) % 96 + 2 }}%;bottom:{{ ($i * 31) % 40 + 4 }}%;animation-duration:{{ 8 + ($i * 3) % 8 }}s;animation-delay:-{{ ($i * 5) % 12 }}s;"></div>
    @endfor
</div>

<div class="card">

    <div class="logo-row">
        @if(!empty($siteLogoUrl))
            <img src="{{ $siteLogoUrl }}" alt="{{ $schoolName ?? 'Logo' }}">
        @else
            <div class="logo-badge"><i class="fas fa-user-graduate"></i></div>
        @endif
        <div class="school-name">{{ $schoolName ?? 'School' }}</div>
        @if(!empty($schoolSubtitle))<div class="school-sub">{{ $schoolSubtitle }}</div>@endif
    </div>

    @if(!$portalOpen)
    <div class="closed">
        <i class="fas fa-lock"></i>
        <h3>Portal Currently Closed</h3>
        <p>@if($portalMessage){{ $portalMessage }}@else The student portal is not currently available. Please check back later.@endif</p>
    </div>
    @else

    <div class="log-title">Log In</div>
    <div class="log-sub">Sign in to the student portal</div>

    @if($errors->has('credentials'))
    <div class="err"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('credentials') }}</div>
    @endif
    @if(session('error'))
    <div class="err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @if(session('success'))
    <div class="ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('student-portal.login.submit') }}{{ request()->has('tenant') ? '?tenant=' . request()->query('tenant') : '' }}">
        @csrf

        <div class="fld">
            <label>Registration Number</label>
            <input type="text" name="student_id" value="{{ old('student_id') }}" placeholder="e.g. KMC/KA/PC/001" required autofocus>
        </div>

        <div class="fld">
            <label>Full Name</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Enter your full name as registered" required>
            <div class="hint">Must match your registered name exactly.</div>
        </div>

        <div class="fld">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
            <div class="hint">Set by your administrator or changed by you.</div>
        </div>

        <div class="opts">
            <span>Forgot password? Contact admin</span>
        </div>

        <button type="submit" class="btn"><i class="fas fa-graduation-cap" style="margin-right:6px;"></i> Access Student Portal</button>
    </form>
    @endif

    <div class="back"><a href="{{ route('student-portal.login') }}{{ request()->has('tenant') ? '' : '' }}{{ substr(url()->current(), 0, strrpos(url()->current(), '/login')) ?: url('/') }}">← Back to main portals</a></div>
    <div class="credit">&copy; {{ date('Y') }} {{ $schoolName ?? 'School' }}{{ !empty($schoolSubtitle) ? ' — ' . $schoolSubtitle : '' }}</div>
</div>

</body>
</html>

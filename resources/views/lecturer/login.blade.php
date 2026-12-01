<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Portal — {{ $schoolName ?? 'School' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $th = ['primary'=>'#e9a422','secondary'=>'#0a1f44','navBg'=>'#0a1f44'];
        try { $th = array_merge($th, \App\Models\Website\SiteSetting::instance()->websiteTheme ?? []); } catch (\Throwable $e) {}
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
                padding: 42px 38px 30px; box-shadow: 0 30px 80px rgba(0,0,0,.4); animation: cardIn .5s cubic-bezier(.22,1,.36,1) both; }
        @keyframes cardIn { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
        .logo-row { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 24px; }
        .logo-row img { width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px; }
        .logo-badge { width: 60px; height: 60px; border-radius: 15px; background: {{ $bg1 }}; color: {{ $accent }};
                      display: flex; align-items: center; justify-content: center; font-size: 1.45rem; margin-bottom: 12px; }
        .school-name { font-size: 1rem; font-weight: 800; color: {{ $bg1 }}; }
        .school-sub { font-size: .7rem; color: #8a94a6; margin-top: 3px; }
        .log-title { text-align: center; font-size: .82rem; font-weight: 800; letter-spacing: .34em; color: {{ $bg1 }};
                     text-transform: uppercase; margin-bottom: 4px; }
        .log-sub { text-align: center; font-size: .78rem; color: #8a94a6; margin-bottom: 26px; }
        .fld { margin-bottom: 20px; }
        .fld label { display: block; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: {{ $bg1 }}; margin-bottom: 6px; }
        .fld input { width: 100%; border: none; border-bottom: 2px solid #e2e8f0; padding: 10px 2px; font-size: .95rem;
                     color: #111827; outline: none; background: transparent; transition: border-color .2s; font-family: inherit; }
        .fld input:focus { border-bottom-color: {{ $accent }}; }
        .fld input::placeholder { color: #b6bfcc; }
        .err { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 11px 14px; color: #b91c1c;
               font-size: .8rem; margin-bottom: 18px; display: flex; gap: 8px; align-items: flex-start; }
        .closed { background: #fef2f2; border: 1.5px solid #fca5a5; border-radius: 12px; padding: 28px 22px; text-align: center; margin-bottom: 20px; }
        .closed i { font-size: 1.6rem; color: #dc2626; display: block; margin-bottom: 10px; }
        .closed h3 { font-size: .95rem; font-weight: 800; color: #991b1b; margin-bottom: 6px; }
        .closed p { font-size: .8rem; color: #7f1d1d; line-height: 1.55; }
        .opts { display: flex; align-items: center; justify-content: space-between; margin: 18px 0 22px; }
        .opts label { display: flex; align-items: center; gap: 7px; font-size: .78rem; color: #64748b; cursor: pointer; }
        .opts input[type=checkbox] { width: 15px; height: 15px; accent-color: {{ $accent }}; cursor: pointer; }
        .btn { width: 100%; background: {{ $accent }}; color: {{ $bg1 }}; border: none; border-radius: 8px; padding: 14px;
               font-size: .88rem; font-weight: 800; letter-spacing: .05em; cursor: pointer; transition: filter .15s, transform .15s; font-family: inherit; }
        .btn:hover { filter: brightness(.92); transform: translateY(-1px); }
        .back { text-align: center; margin-top: 20px; }
        .back a { font-size: .76rem; color: #8a94a6; text-decoration: none; font-weight: 600; }
        .back a:hover { color: {{ $bg1 }}; }
        .help { text-align: center; font-size: .72rem; color: #b6bfcc; margin-top: 14px; }
        @media (max-width: 440px) { .card { padding: 30px 20px 24px; } }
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
            <div class="logo-badge"><i class="fas fa-chalkboard-user"></i></div>
        @endif
        <div class="school-name">{{ $schoolName ?? 'School' }}</div>
        @if(!empty($schoolSubtitle))<div class="school-sub">{{ $schoolSubtitle }}</div>@endif
    </div>

    @if(isset($teachersPortalOpen) && !$teachersPortalOpen)
        <div class="closed">
            <i class="fas fa-lock"></i>
            <h3>Teachers Portal is Closed</h3>
            <p>{{ $teachersPortalMessage ?: 'The teachers portal is currently closed for score entry and maintenance.' }}</p>
        </div>
    @else

        <div class="log-title">Log In</div>
        <div class="log-sub">Sign in to your teacher account</div>

        @if($errors->has('email') || $errors->has('password'))
        <div class="err"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('email') ?: 'Invalid email or password' }}</div>
        @endif

        <form action="{{ route('lecturer.login.submit') }}{{ request()->has('tenant') ? '?tenant=' . request()->query('tenant') : '' }}" method="POST">
            @csrf

            <div class="fld">
                <label>Username</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
            </div>

            <div class="fld">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="opts">
                <label><input type="checkbox" name="remember"> Stay signed in</label>
                <span style="font-size:.76rem;color:#b6bfcc;">Forgot password? Contact admin</span>
            </div>

            <button type="submit" class="btn"><i class="fas fa-right-to-bracket" style="margin-right:6px;"></i> Sign In</button>
        </form>
    @endif

    <div class="help">Need help? Contact your administrator</div>
    <div class="back"><a href="{{ route('login') }}">← Back to main portals</a></div>
</div>

</body>
</html>

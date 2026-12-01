<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($role ?? 'Staff') }} Portal — {{ \App\Models\Setting::get('school_name', config('app.name')) }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $th = ['primary'=>'#e9a422','secondary'=>'#0a1f44','navBg'=>'#0a1f44'];
        try { $th = array_merge($th, \App\Models\Website\SiteSetting::instance()->websiteTheme ?? []); } catch (\Throwable $e) {}
        $bg1 = $th['secondary']; $bg2 = $th['navBg']; $accent = $th['primary'];
        $roleConfig = [
            'accountant'  => ['label'=>'Accountant Portal',  'icon'=>'fa-coins'],
            'headmaster'  => ['label'=>'Headmaster Portal',  'icon'=>'fa-crown'],
            'headteacher' => ['label'=>'Headteacher Portal', 'icon'=>'fa-chalkboard-user'],
            'deputy'      => ['label'=>'Deputy Head Portal', 'icon'=>'fa-user-tie'],
            'secretary'   => ['label'=>'Secretary Portal',   'icon'=>'fa-file-alt'],
            'staff'       => ['label'=>'Staff Portal',       'icon'=>'fa-user-shield'],
        ];
        $rc = $roleConfig[$role ?? 'staff'] ?? $roleConfig['staff'];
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
                padding: 40px 36px 26px; box-shadow: 0 30px 80px rgba(0,0,0,.4); animation: cardIn .5s cubic-bezier(.22,1,.36,1) both; }
        @keyframes cardIn { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
        .logo-row { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 22px; }
        .logo-row img { width: 58px; height: 58px; object-fit: contain; margin-bottom: 11px; }
        .logo-badge { width: 58px; height: 58px; border-radius: 15px; background: {{ $bg1 }}; color: {{ $accent }};
                      display: flex; align-items: center; justify-content: center; font-size: 1.35rem; margin-bottom: 11px; }
        .school-name { font-size: 1rem; font-weight: 800; color: {{ $bg1 }}; }
        .school-sub { font-size: .7rem; color: #8a94a6; margin-top: 2px; }
        .log-title { text-align: center; font-size: .82rem; font-weight: 800; letter-spacing: .34em; color: {{ $bg1 }};
                     text-transform: uppercase; margin-bottom: 4px; }
        .log-sub { text-align: center; font-size: .78rem; color: #8a94a6; margin-bottom: 24px; }
        .role-chip { display: inline-flex; align-items: center; gap: 7px; background: {{ $bg1 }}08; border: 1px solid {{ $bg1 }}22;
                     color: {{ $bg1 }}; font-size: .72rem; font-weight: 700; padding: 5px 14px; border-radius: 100px; margin: 0 auto 22px; }
        .role-chip-wrap { text-align: center; }
        .fld { margin-bottom: 20px; }
        .fld label { display: block; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: {{ $bg1 }}; margin-bottom: 6px; }
        .fld input { width: 100%; border: none; border-bottom: 2px solid #e2e8f0; padding: 10px 2px; font-size: .95rem;
                     color: #111827; outline: none; background: transparent; transition: border-color .2s; font-family: inherit; }
        .fld input:focus { border-bottom-color: {{ $accent }}; }
        .fld input::placeholder { color: #b6bfcc; }
        .err { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 11px 14px; color: #b91c1c;
               font-size: .8rem; margin-bottom: 18px; display: flex; gap: 8px; align-items: flex-start; }
        .btn { width: 100%; background: {{ $accent }}; color: {{ $bg1 }}; border: none; border-radius: 8px; padding: 14px;
               font-size: .88rem; font-weight: 800; letter-spacing: .05em; cursor: pointer; transition: filter .15s, transform .15s; font-family: inherit; }
        .btn:hover { filter: brightness(.92); transform: translateY(-1px); }
        .other-roles { display: flex; flex-wrap: wrap; gap: 8px 14px; justify-content: center; margin-top: 22px; padding-top: 18px; border-top: 1px solid #f1f5f9; }
        .other-roles a { font-size: .72rem; font-weight: 700; color: #8a94a6; text-decoration: none; transition: color .15s; }
        .other-roles a:hover { color: {{ $bg1 }}; }
        .note { text-align: center; font-size: .68rem; color: #b6bfcc; margin-top: 14px; }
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
        @php $logoUrl = \App\Models\Setting::get('site_logo_url'); @endphp
        @if($logoUrl)
            <img src="{{ filter_var($logoUrl, FILTER_VALIDATE_URL) ? $logoUrl : \Illuminate\Support\Facades\Storage::disk('public')->url($logoUrl) }}" alt="Logo">
        @else
            <div class="logo-badge"><i class="fas {{ $rc['icon'] }}"></i></div>
        @endif
        <div class="school-name">{{ \App\Models\Setting::get('school_name', config('app.name')) }}</div>
        <div class="school-sub">Staff Portal Access</div>
    </div>

    <div class="role-chip-wrap">
        <span class="role-chip"><i class="fas {{ $rc['icon'] }}"></i> {{ $rc['label'] }}</span>
    </div>

    <div class="log-title">Log In</div>
    <div class="log-sub">Sign in to your {{ strtolower($rc['label'] ?? 'staff') }}</div>

    @if($errors->any())
    <div class="err"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('staff-portal.login.submit') }}{{ request()->has('tenant') ? '?tenant=' . request()->query('tenant') : '' }}">
        @csrf
        <input type="hidden" name="role" value="{{ $role ?? '' }}">

        <div class="fld">
            <label>Username</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
        </div>

        <div class="fld">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="opts" style="margin:16px 0 20px;text-align:right;">
            <span style="font-size:.76rem;color:#b6bfcc;">Forgot password? Contact admin</span>
        </div>

        <button type="submit" class="btn"><i class="fas fa-right-to-bracket" style="margin-right:6px;"></i> Sign In</button>
    </form>

    <div class="other-roles">
        @foreach(\App\Models\StaffPortalUser::$roleLabels as $r => $lbl)
        @if($r !== ($role ?? 'staff'))
        <a href="{{ route('staff-portal.login.role', $r) }}{{ request()->has('tenant') ? '?tenant=' . request()->query('tenant') : '' }}">{{ $lbl }} →</a>
        @endif
        @endforeach
    </div>

    <div class="note">Staff only. Unauthorised access is prohibited.</div>
</div>

</body>
</html>

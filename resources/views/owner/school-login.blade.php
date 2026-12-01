<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $schoolName ?? $tenant->name }} — Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

        .card { position: relative; z-index: 2; width: 100%; max-width: 430px; background: #fff; border-radius: 14px;
                padding: 42px 38px 34px; box-shadow: 0 30px 80px rgba(0,0,0,.4); animation: cardIn .5s cubic-bezier(.22,1,.36,1) both; }
        @keyframes cardIn { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
        .logo-row { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 26px; }
        .logo-row img { width: 64px; height: 64px; object-fit: contain; margin-bottom: 12px; }
        .logo-badge { width: 64px; height: 64px; border-radius: 16px; background: {{ $bg1 }}; color: {{ $accent }};
                      display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 12px; }
        .school-name { font-size: 1.05rem; font-weight: 800; color: {{ $bg1 }}; line-height: 1.2; }
        .school-sub { font-size: .72rem; color: #8a94a6; margin-top: 3px; letter-spacing: .04em; }
        .log-title { text-align: center; font-size: .82rem; font-weight: 800; letter-spacing: .34em; color: {{ $bg1 }};
                     text-transform: uppercase; margin-bottom: 4px; }
        .log-sub { text-align: center; font-size: .78rem; color: #8a94a6; margin-bottom: 28px; }
        .role-tabs { display: flex; gap: 6px; background: #f1f5f9; border-radius: 10px; padding: 4px; margin-bottom: 24px; }
        .role-tab { flex: 1; border: none; background: transparent; border-radius: 8px; padding: 9px 4px; font-size: .72rem;
                    font-weight: 700; color: #64748b; cursor: pointer; transition: all .18s; font-family: inherit; }
        .role-tab i { display: block; font-size: .95rem; margin-bottom: 3px; }
        .role-tab.active { background: #fff; color: {{ $bg1 }}; box-shadow: 0 2px 8px rgba(15,23,42,.12); }
        .fld { margin-bottom: 20px; }
        .fld label { display: block; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: {{ $bg1 }}; margin-bottom: 6px; }
        .fld input { width: 100%; border: none; border-bottom: 2px solid #e2e8f0; padding: 10px 2px; font-size: .95rem;
                     color: #111827; outline: none; background: transparent; transition: border-color .2s; font-family: inherit; }
        .fld input:focus { border-bottom-color: {{ $accent }}; }
        .fld input::placeholder { color: #b6bfcc; }
        .err { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 11px 14px; color: #b91c1c;
               font-size: .8rem; margin-bottom: 18px; display: flex; gap: 8px; align-items: flex-start; }
        .trial { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 8px; padding: 9px 12px;
                 font-size: .76rem; text-align: center; margin-bottom: 18px; }
        .opts { display: flex; align-items: center; justify-content: space-between; margin: 18px 0 24px; }
        .opts label { display: flex; align-items: center; gap: 7px; font-size: .78rem; color: #64748b; cursor: pointer; }
        .opts input[type=checkbox] { width: 15px; height: 15px; accent-color: {{ $accent }}; cursor: pointer; }
        .btn { width: 100%; background: {{ $accent }}; color: {{ $bg1 }}; border: none; border-radius: 8px; padding: 14px;
               font-size: .88rem; font-weight: 800; letter-spacing: .05em; cursor: pointer; transition: filter .15s, transform .15s; font-family: inherit; }
        .btn:hover { filter: brightness(.92); transform: translateY(-1px); }
        .back { text-align: center; margin-top: 22px; }
        .back a { font-size: .76rem; color: #8a94a6; text-decoration: none; font-weight: 600; }
        .back a:hover { color: {{ $bg1 }}; }
        .credit { text-align: center; margin-top: 16px; font-size: .68rem; color: #c3cad4; }
        @media (max-width: 440px) { .card { padding: 32px 22px 26px; } .role-tab { font-size: .64rem; } }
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
            <img src="{{ $siteLogoUrl }}" alt="logo">
        @else
            <div class="logo-badge" id="schoolLogo"><i class="fas fa-school"></i></div>
        @endif
        <div class="school-name">{{ $schoolName ?? $tenant->name }}</div>
        @if(!empty($schoolSubtitle))<div class="school-sub">{{ $schoolSubtitle }}</div>@endif
    </div>

    @if($tenant->isOnTrial())
    <div class="trial"><i class="fas fa-clock"></i> Trial: {{ $tenant->trialDaysRemaining() }} day{{ $tenant->trialDaysRemaining() === 1 ? '' : 's' }} remaining</div>
    @endif

    @if($errors->any())
    <div class="err"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div class="log-title">Log In</div>
    <div class="log-sub" id="roleSubtitle">Select your account type and sign in</div>

    <div class="role-tabs">
        <button type="button" class="role-tab active" id="tab-superadmin" onclick="setRole('superadmin')"><i class="fas fa-crown"></i>Super Admin</button>
        <button type="button" class="role-tab" id="tab-admin" onclick="setRole('admin')"><i class="fas fa-user-shield"></i>Admin</button>
        <button type="button" class="role-tab" id="tab-lecturer" onclick="setRole('lecturer')"><i class="fas fa-chalkboard-user"></i>Lecturer</button>
    </div>

    <form method="POST" action="{{ route('school.login.submit', $tenant->slug) }}" id="loginForm">
        @csrf
        <input type="hidden" name="login_role" id="loginRoleField" value="{{ old('login_role', $role ?? 'superadmin') }}">

        <div class="fld">
            <label>Username</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" autofocus required>
        </div>

        <div class="fld">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="opts">
            <label><input type="checkbox" name="remember" id="remember"> Stay signed in</label>
            <span style="font-size:.76rem;color:#b6bfcc;">Forgot password? Contact admin</span>
        </div>

        <button type="submit" class="btn" id="loginBtn">
            <i class="fas fa-crown" style="margin-right:6px;"></i> Sign In as Super Admin
        </button>
    </form>

    <div class="back">
        <a href="{{ route('website.portal') }}">← Back to Portal</a>
    </div>
    <div class="credit">Powered by School Management Platform</div>
</div>

<script>
const roles = {
    superadmin: { subtitle: 'Full system access — manage everything', btnText: 'Sign In as Super Admin', btnIcon: 'fa-crown' },
    admin:      { subtitle: 'Standard administrator access',           btnText: 'Sign In as Admin',      btnIcon: 'fa-user-shield' },
    lecturer:   { subtitle: 'Attendance, exams and reports',           btnText: 'Sign In as Lecturer',   btnIcon: 'fa-chalkboard-user' },
};
function setRole(role) {
    const cfg = roles[role] || roles.superadmin;
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + role)?.classList.add('active');
    document.getElementById('roleSubtitle').textContent = cfg.subtitle;
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = `<i class="fas ${cfg.btnIcon}" style="margin-right:6px;"></i> ${cfg.btnText}`;
    document.getElementById('loginRoleField').value = role;
}
setRole('{{ old('login_role', $role ?? 'superadmin') }}');
</script>
</body>
</html>

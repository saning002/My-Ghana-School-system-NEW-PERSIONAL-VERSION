<!DOCTYPE html>
<html lang="en">
<head>
@php
    // = Slug-aware URL helper =
    // If the current URL contains /school/{slug}/website, use slug-based
    // routes so the URL stays as /school/{slug}/website/* during navigation.
    // Otherwise fall back to the session-based /website/* routes.
    $urlSlug = null;
    $path = request()->path(); // e.g. "school/saning-academy/website/about"
    if (preg_match('#^school/([^/]+)/website#', $path, $m)) {
        $urlSlug = $m[1];
    }
    // Helper closure: generate URL using slug if available
    $wu = function(string $page, string $extra = '') use ($urlSlug): string {
        if ($urlSlug) {
            $base = url('/school/' . $urlSlug . '/website');
            return $page === '' ? $base : $base . '/' . $page . $extra;
        }
        $map = [
            ''          => wu('home'),
            'home'      => wu('home'),
            'about'     => wu('about'),
            'academics' => wu('academics'),
            'admissions'=> wu('admissions'),
            'gallery'   => wu('gallery'),
            'events'    => wu('events'),
            'blog'      => wu('blog'),
            'staff'     => wu('staff'),
            'contact'   => wu('contact'),
            'portal'    => wu('portal'),
            'apply'     => wu('apply'),
        ];
        return $map[$page] ?? wu('home');
    };
@endphp
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@hasSection('page_title'){{ $site->site_name ?? 'School' }} – @yield('page_title')@else{{ $site->site_name ?? 'School' }}@endif</title>
  <meta name="description" content="@yield('meta_description', $site->tagline ?? 'Welcome to our school.')" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;1,9..144,300&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  @php
    $theme = ['primary'=>'#e9a422','secondary'=>'#0a1f44','accent'=>'#0891b2','text'=>'#3a3830','bg'=>'#ffffff','navBg'=>'#0a1f44'];
    try {
        $theme = ($site ?? \App\Models\Website\SiteSetting::instance())->websiteTheme;
    } catch (\Throwable $__e) {}

    // Auto-contrast: given a hex colour, return '#fff' or '#111' for readable text
    $contrastColor = function(string $hex): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6) return '#ffffff';
        $r = hexdec(substr($hex,0,2)) / 255;
        $g = hexdec(substr($hex,2,2)) / 255;
        $b = hexdec(substr($hex,4,2)) / 255;
        // sRGB luminance
        $r = $r <= 0.04045 ? $r/12.92 : pow(($r+0.055)/1.055, 2.4);
        $g = $g <= 0.04045 ? $g/12.92 : pow(($g+0.055)/1.055, 2.4);
        $b = $b <= 0.04045 ? $b/12.92 : pow(($b+0.055)/1.055, 2.4);
        $L = 0.2126*$r + 0.7152*$g + 0.0722*$b;
        return $L > 0.35 ? '#111827' : '#ffffff';
    };

    $navTextColor  = $contrastColor($theme['navBg']     ?? '#0a1f44');
    $heroTextColor = $contrastColor($theme['secondary']  ?? '#0a1f44');
    $navTextRgba   = $navTextColor === '#ffffff'
        ? 'rgba(255,255,255,.78)' : 'rgba(17,24,39,.75)';
    $navTextWhite  = $navTextColor === '#ffffff'
        ? '#ffffff' : '#111827';
    $navBorderColor = $navTextColor === '#ffffff'
        ? 'rgba(255,255,255,.25)' : 'rgba(17,24,39,.2)';
  @endphp
  <style>
    :root {
      --gold:       {{ $theme['primary'] }};
      --gold-dark:  {{ \App\Http\Controllers\Admin\ThemeController::darken($theme['primary'], 15) }};
      --gold-pale:  {{ \App\Http\Controllers\Admin\ThemeController::lighten($theme['primary'], 85) }};
      --navy:       {{ $theme['secondary'] }};
      --navy-mid:   {{ \App\Http\Controllers\Admin\ThemeController::lighten($theme['secondary'], 15) }};
      --navy-light: {{ \App\Http\Controllers\Admin\ThemeController::lighten($theme['secondary'], 30) }};
      --teal:       {{ $theme['accent'] }};
      --gray-700:   {{ $theme['text'] }};
      --white:      {{ $theme['bg'] }};
      --nav-bg:     {{ $theme['navBg'] }};
      --nav-text:   {{ $navTextColor }};
      --nav-text-muted: {{ $navTextRgba }};
      --hero-text:  {{ $heroTextColor }};
      --hero-text-muted: {{ $heroTextColor === '#ffffff' ? 'rgba(255,255,255,.6)' : 'rgba(17,24,39,.62)' }};
      --hero-text-faint: {{ $heroTextColor === '#ffffff' ? 'rgba(255,255,255,.42)' : 'rgba(17,24,39,.45)' }};
      --hero-border: {{ $heroTextColor === '#ffffff' ? 'rgba(255,255,255,.12)' : 'rgba(17,24,39,.12)' }};
      --nav-border: {{ $navBorderColor }};
      /* Animation colours — adapt to light/dark theme automatically */
      --mesh-line:  {{ $heroTextColor === '#ffffff' ? 'rgba(255,255,255,.08)' : 'rgba(233,164,34,.15)' }};
      --mesh-dot:   {{ $heroTextColor === '#ffffff' ? 'rgba(233,164,34,.95)' : 'rgba(233,164,34,.85)' }};
      --ring-color: {{ $heroTextColor === '#ffffff' ? 'rgba(233,164,34,.45)' : 'rgba(233,164,34,.50)' }};
      --wave-color: {{ $heroTextColor === '#ffffff' ? 'rgba(255,255,255,.10)' : 'rgba(233,164,34,.08)' }};
      --orb-gold:   {{ $heroTextColor === '#ffffff' ? 'rgba(233,164,34,.50)' : 'rgba(233,164,34,.38)' }};
      --orb-teal:   {{ $heroTextColor === '#ffffff' ? 'rgba(8,145,178,.42)' : 'rgba(8,145,178,.30)' }};
      /* "?"? Static design tokens "?"?"? */
      --off-white:  #f8f7f4;
      --gray-100:   #f1f0ed;
      --gray-200:   #e4e2dd;
      --gray-400:   #a09e97;
      --gray-500:   #6e6c65;
      --gray-900:   #1a1814;
      --green:      #16a34a;
      --red:        #dc2626;
      --shadow-xs:  0 1px 2px rgba(0,0,0,.06);
      --shadow-sm:  0 2px 8px rgba(0,0,0,.08);
      --shadow:     0 4px 20px rgba(0,0,0,.09);
      --shadow-lg:  0 12px 48px rgba(0,0,0,.13);
      --shadow-xl:  0 24px 72px rgba(0,0,0,.16);
      --r-sm: 8px; --r: 14px; --r-lg: 22px; --r-xl: 32px;
      --ease: cubic-bezier(.4,0,.2,1);
      --trans: all .28s var(--ease);
    }
    /* "?"? Reset "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; -webkit-text-size-adjust: 100%; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--gray-700); background: var(--white); line-height: 1.7; overflow-x: hidden; }
    h1,h2,h3,h4,h5,h6 { font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.25; color: var(--gray-900); font-weight: 800; }
    a { text-decoration: none; color: inherit; }
    img { max-width: 100%; display: block; }
    ul { list-style: none; }
    button { font-family: inherit; cursor: pointer; }
    /* "?"? Utilities "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    .container { max-width: 1180px; margin: 0 auto; padding: 0 28px; }
    .section    { padding: 100px 0; }
    .section-sm { padding: 64px 0; }
    .section-header { text-align: center; margin-bottom: 60px; display: flex; flex-direction: column; align-items: center; gap: 0; }
    .section-header .eyebrow { display: inline-flex; font-size: .7rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--gold-dark); margin-bottom: 14px; }
    .section-header h2 { font-size: clamp(1.9rem, 3.5vw, 2.6rem); color: var(--navy); margin-bottom: 14px; display: block; position: relative; }
    .section-header h2::after { content:''; position:absolute; left:50%; bottom:-10px; transform:translateX(-50%); width:0; height:3px; border-radius:3px; background:linear-gradient(90deg,var(--gold),transparent); transition:width .6s cubic-bezier(.22,1,.36,1); }
    .section-header.visible h2::after { width:60px; }
    .section-header p { font-size: 1.05rem; color: var(--gray-500); max-width: 540px; margin: 14px auto 0; line-height: 1.75; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; border-radius: 100px; font-weight: 700; font-size: .9rem; border: 2px solid transparent; transition: var(--trans); white-space: nowrap; letter-spacing: .01em; }
    .btn-primary { background: var(--gold); color: var(--navy); box-shadow: 0 4px 18px rgba(233,164,34,.38); }
    .btn-primary:hover { background: var(--gold-dark); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(233,164,34,.45); }
    .btn-navy { background: var(--navy); color: var(--white); box-shadow: 0 4px 18px rgba(0,0,0,.28); }
    .btn-navy:hover { background: var(--navy-mid); transform: translateY(-2px); }
    .btn-outline-white { background: transparent; color: var(--white); border-color: rgba(255,255,255,.45); }
    .btn-outline-white:hover { background: rgba(255,255,255,.1); border-color: var(--white); }
    .btn-ghost { background: transparent; color: var(--gray-700); border-color: var(--gray-200); }
    .btn-ghost:hover { background: var(--gray-100); border-color: var(--gray-400); }
    .btn-sm { padding: 9px 20px; font-size: .82rem; }

    /* Cards */
    .card { background: var(--white); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); transition: var(--trans); border: 1px solid var(--gray-200); }
    .card-hover:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: transparent; }
    /* Announcement bar — scrolling ticker (like UG) */
    .ann-bar { position: relative; z-index: 1001; background: var(--gold); color: #fff; font-size: .82rem; font-weight: 700; line-height: 1.4; display: flex; align-items: center; height: 40px; overflow: hidden; }
    .ann-bar .ann-ico { flex-shrink: 0; padding: 0 12px 0 16px; font-size: .9rem; opacity: .8; }
    .ann-track { flex: 1; overflow: hidden; position: relative; }
    .ann-move { display: flex; width: max-content; animation: ann-marquee 22s linear infinite; }
    .ann-move .ann-seg { display: flex; align-items: center; white-space: nowrap; font-size: .82rem; font-weight: 700; }
    .ann-move .ann-seg .ann-sep { display: inline-block; margin: 0 30px; opacity: .5; }
    @keyframes ann-marquee {
      from { transform: translateX(0); }
      to   { transform: translateX(-50%); }
    }
    /* Pause on hover */
    .ann-bar:hover .ann-move { animation-play-state: paused; }
    .ann-bar .ann-close { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: rgba(10,31,68,.08); border: none; cursor: pointer; font-size: .95rem; color: var(--navy); opacity: .75; padding: 3px 8px; border-radius: 6px; transition: all .15s; z-index: 2; }
    .ann-bar .ann-close:hover { opacity: 1; background: rgba(10,31,68,.16); }
    /* Navbar — ALWAYS solid, visible on every page immediately */
    .nav { position: sticky; top: 0; left: 0; right: 0; z-index: 1000; transition: box-shadow .3s; }
    .nav .nav-inner { background: var(--nav-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); box-shadow: 0 2px 24px rgba(0,0,0,.2); }
    /* nav--scrolled just adds a stronger shadow — no transparency ever */
    .nav--scrolled .nav-inner { box-shadow: 0 4px 28px rgba(0,0,0,.3) !important; }
    .nav-inner { max-width: 1180px; margin: 0 auto; padding: 0 28px; height: 72px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid transparent; transition: var(--trans); }
    .nav-brand { display: flex; align-items: center; gap: 11px; text-decoration: none; }
    .nav-logo { width: 42px; height: 42px; flex-shrink: 0; }
    .nav-brand-text { display: flex; flex-direction: column; }
    .nav-brand-name { font-size: 1.05rem; font-weight: 800; color: var(--nav-text); line-height: 1.15; letter-spacing: -.01em; }
    .nav-brand-sub  { font-size: .62rem; color: var(--nav-text-muted); text-transform: uppercase; letter-spacing: .1em; }
    .nav-links { display: flex; align-items: center; gap: 2px; }
    .nav-links a { padding: 7px 13px; border-radius: 8px; color: var(--nav-text-muted); font-size: .86rem; font-weight: 600; transition: var(--trans); }
    .nav-links a:hover, .nav-links a.active { color: var(--nav-text); background: rgba(128,128,128,.1); }
    .nav-actions { display: flex; align-items: center; gap: 8px; margin-left: 16px; }
    .nav-cta-ghost { padding: 8px 18px; border-radius: 100px; border: 1.5px solid var(--nav-border); color: var(--nav-text); font-size: .84rem; font-weight: 700; transition: var(--trans); }
    .nav-cta-ghost:hover { border-color: var(--nav-text); background: rgba(128,128,128,.08); }
    .nav-cta-primary { padding: 9px 20px; border-radius: 100px; background: var(--gold); color: var(--navy); font-size: .84rem; font-weight: 700; transition: var(--trans); box-shadow: 0 3px 14px rgba(233,164,34,.38); }
    .nav-cta-primary:hover { background: var(--gold-dark); transform: translateY(-1px); }
    .hamburger { display: none; flex-direction: column; gap: 5px; padding: 8px; border: none; background: none; cursor: pointer; }
    .hamburger span { display: block; width: 22px; height: 2px; background: var(--nav-text); border-radius: 2px; transition: var(--trans); }
    .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
    /* Mobile nav */
    .mobile-nav { display: none; position: fixed; inset: 0; top: 72px; background: var(--nav-bg); opacity:.98; backdrop-filter: blur(20px); padding: 20px; z-index: 998; flex-direction: column; }
    .mobile-nav.open { display: flex; }

    /* ═══ PAGE TRANSITIONS & GLOBAL ANIMATIONS ═══════════════════════════ */
    /* Page enter animation */
    #page-wrapper { animation: page-in .45s cubic-bezier(.22,1,.36,1) both; }
    @keyframes page-in { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

    /* Scroll reveal — MORE visible: bigger travel, longer ease */
    .reveal { opacity: 0; transform: translateY(44px) scale(.985); transition: opacity .8s cubic-bezier(.22,1,.36,1), transform .8s cubic-bezier(.22,1,.36,1); }
    .reveal.visible { opacity: 1; transform: translateY(0) scale(1); }
    .reveal-left { opacity: 0; transform: translateX(-56px); transition: opacity .8s cubic-bezier(.22,1,.36,1), transform .8s cubic-bezier(.22,1,.36,1); }
    .reveal-left.visible { opacity: 1; transform: translateX(0); }
    .reveal-right { opacity: 0; transform: translateX(56px); transition: opacity .8s cubic-bezier(.22,1,.36,1), transform .8s cubic-bezier(.22,1,.36,1); }
    .reveal-right.visible { opacity: 1; transform: translateX(0); }
    .reveal-scale { opacity: 0; transform: scale(.88); transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1); }
    .reveal-scale.visible { opacity: 1; transform: scale(1); }

    /* Stagger delays */
    .reveal:nth-child(1),.reveal-left:nth-child(1),.reveal-right:nth-child(1){ transition-delay:.05s }
    .reveal:nth-child(2),.reveal-left:nth-child(2),.reveal-right:nth-child(2){ transition-delay:.12s }
    .reveal:nth-child(3),.reveal-left:nth-child(3),.reveal-right:nth-child(3){ transition-delay:.19s }
    .reveal:nth-child(4),.reveal-left:nth-child(4),.reveal-right:nth-child(4){ transition-delay:.26s }
    .reveal:nth-child(5){ transition-delay:.33s }
    .reveal:nth-child(6){ transition-delay:.40s }

    /* Section entrance */
    .section-header { animation: none; }
    .section-header.visible { animation: none; }

    /* Counter animation */
    .count-up { display: block; }

    /* Hover lift */
    .hover-lift { transition: transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s; }
    .hover-lift:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.14); }

    /* Shimmer on cards */
    .shimmer-card { position: relative; overflow: hidden; }
    .shimmer-card::after { content:''; position:absolute; inset:0; background:linear-gradient(105deg,transparent 40%,rgba(255,255,255,.12) 50%,transparent 60%); transform:translateX(-100%); transition:transform .6s ease; }
    .shimmer-card:hover::after { transform:translateX(100%); }

    /* Button pulse */
    .btn-primary { position: relative; overflow: hidden; }
    .btn-primary::after { content:''; position:absolute; inset:0; background:rgba(255,255,255,.18); transform:scaleX(0); transform-origin:left; transition:transform .3s ease; border-radius:inherit; }
    .btn-primary:hover::after { transform:scaleX(1); }

    /* Eyebrow badge entrance */
    .eyebrow { display: inline-flex; align-items: center; gap: 7px; background: rgba(233,164,34,.1); border: 1px solid rgba(233,164,34,.25); color: var(--gold-dark); padding: 5px 14px; border-radius: 100px; font-size: .72rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }

    /* Floating particles (background) */
    @keyframes float-y { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-18px)} }
    @keyframes float-x { 0%,100%{transform:translateX(0)} 50%{transform:translateX(14px)} }
    @keyframes spin-slow { from{transform:rotate(0)} to{transform:rotate(360deg)} }
    @keyframes pulse-ring { 0%{transform:scale(1);opacity:.6} 100%{transform:scale(1.8);opacity:0} }

    /* Page transition overlay — instant */
    #page-transition { position: fixed; inset: 0; z-index: 9999; background: var(--nav-bg); pointer-events: none; opacity: 0; }

    /* ═══ PORTAL-STYLE RICH ANIMATIONS (all pages, theme-aware) ═══════ */
    /* Animated gradient mesh background for heroes */
    .hero-mesh { position: absolute; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .hero-mesh .hm-grid {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(var(--mesh-line, rgba(255,255,255,.05)) 1px, transparent 1px),
        linear-gradient(90deg, var(--mesh-line, rgba(255,255,255,.05)) 1px, transparent 1px);
      background-size: 52px 52px;
      animation: hm-grid-drift 22s linear infinite;
    }
    @keyframes hm-grid-drift { from { background-position: 0 0; } to { background-position: 52px 52px; } }
    .hero-mesh .hm-orb {
      position: absolute; border-radius: 50%; filter: blur(50px); pointer-events: none;
      animation: hm-orb-float 8s ease-in-out infinite;
    }
    .hero-mesh .hm-orb-gold { width: 560px; height: 560px; background: radial-gradient(circle, var(--orb-gold, rgba(233,164,34,.50)) 0%, transparent 65%); top: -130px; right: -100px; }
    .hero-mesh .hm-orb-teal { width: 440px; height: 440px; background: radial-gradient(circle, var(--orb-teal, rgba(8,145,178,.42)) 0%, transparent 65%); bottom: -80px; left: -60px; animation-delay: 4s; }
    @keyframes hm-orb-float { 0%,100% { transform: scale(1); opacity: .9; } 50% { transform: scale(1.25); opacity: 1; } }

    /* Floating particles — bigger, more visible */
    .hm-dot { position: absolute; border-radius: 50%; pointer-events: none; background: var(--mesh-dot, rgba(233,164,34,.95)); animation: hm-dot-rise linear infinite; box-shadow: 0 0 12px 3px var(--mesh-dot, rgba(233,164,34,.6)); }
    @keyframes hm-dot-rise {
      0%   { transform: translateY(0) scale(1); opacity: .9; }
      100% { transform: translateY(-55vh) scale(.3); opacity: 0; }
    }

    /* Rotating rings — thicker, more visible */
    .hm-ring { position: absolute; border-radius: 50%; border: 2px solid var(--ring-color, rgba(233,164,34,.45)); animation: hm-ring-spin linear infinite; pointer-events: none; }
    @keyframes hm-ring-spin { from { transform: rotate(0); } to { transform: rotate(360deg); } }

    /* Wave sweep — stronger */
    .hm-wave { position: absolute; left: -60%; top: 0; width: 50%; height: 100%; background: linear-gradient(90deg, transparent, var(--wave-color, rgba(255,255,255,.10)), transparent); animation: hm-wave-sweep 9s ease-in-out infinite; pointer-events: none; }
    .hm-wave.w2 { animation-delay: 4.5s; width: 35%; }
    @keyframes hm-wave-sweep { 0% { left: -60%; } 100% { left: 115%; } }

    /* Gradient text for headings */
    .grad-text { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }

    /* Animated underline for section titles */
    .section-header h2 { position: relative; display: inline-block; }
    .section-header h2::after { content:''; position:absolute; left:50%; bottom:-14px; transform:translateX(-50%); width:0; height:3px; border-radius:3px; background:linear-gradient(90deg,var(--gold),transparent); transition:width .6s cubic-bezier(.22,1,.36,1); }
    .section-header.visible h2::after, .section-header h2:hover::after { width:64px; }

    /* Pulsing accent dot */
    .pulse-dot { display:inline-block; width:8px; height:8px; border-radius:50%; background:var(--gold); position:relative; }
    .pulse-dot::after { content:''; position:absolute; inset:0; border-radius:50%; background:var(--gold); animation:pulse-ring 1.6s ease-out infinite; }

    /* Card entrance variants */
    @keyframes card-pop { 0% { opacity:0; transform:translateY(24px) scale(.96); } 100% { opacity:1; transform:translateY(0) scale(1); } }
    .card-pop { animation: card-pop .55s cubic-bezier(.22,1,.36,1) both; }

    /* Icon float */
    @keyframes icon-float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
    .float-ico { animation: icon-float 3.5s ease-in-out infinite; }

    /* Shimmering badge */
    @keyframes badge-glow { 0%,100%{box-shadow:0 0 12px rgba(233,164,34,.25)} 50%{box-shadow:0 0 24px rgba(233,164,34,.5)} }
    .badge-glow { animation: badge-glow 2.8s ease-in-out infinite; }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
      .reveal, .reveal-left, .reveal-right, .reveal-scale { opacity: 1 !important; transform: none !important; }
    }
    .mobile-nav a { display: flex; align-items: center; gap: 14px; padding: 15px 16px; color: var(--nav-text-muted); font-size: .98rem; font-weight: 600; border-radius: 12px; transition: var(--trans); }
    .mobile-nav a:hover { background: rgba(128,128,128,.07); color: var(--nav-text); }
    .mobile-nav a i { width: 18px; text-align: center; color: var(--gold); opacity: .85; font-size: .9rem; }
    .mobile-nav-divider { height: 1px; background: var(--nav-border); margin: 10px 0; }
    .mobile-nav-actions { display: flex; flex-direction: column; gap: 10px; padding: 10px 0; }
    .mobile-nav-actions a { border-radius: 14px; padding: 14px 16px; text-align: center; font-weight: 700; }
    /* "?"? Page hero banner "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    .page-hero { padding: 148px 0 72px; text-align: center; background: linear-gradient(155deg, var(--navy) 0%, var(--navy-mid) 60%, var(--nav-bg) 100%); position: relative; overflow: hidden; }
    .page-hero::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Ccircle cx='40' cy='40' r='1.5'/%3E%3C/g%3E%3C/svg%3E"); }
    .page-hero-inner { position: relative; z-index: 2; }
    .page-hero h1 { font-size: clamp(2rem, 4.5vw, 3.2rem); color: var(--hero-text); margin-bottom: 14px; font-weight: 800; }
    .page-hero h1 em { font-style: normal; color: var(--gold); }
    .page-hero p { color: var(--hero-text-muted); font-size: 1.05rem; max-width: 520px; margin: 0 auto 22px; }
    .breadcrumb { display: flex; align-items: center; justify-content: center; gap: 8px; font-size: .8rem; color: var(--hero-text-faint); }
    .breadcrumb a { color: var(--hero-text-muted); transition: var(--trans); }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb i { font-size: .6rem; }

    /* "?"? Flash messages "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    .flash-wrap { position: fixed; top: 84px; right: 24px; z-index: 2000; width: 360px; }
    .flash { display: flex; align-items: flex-start; gap: 12px; padding: 15px 18px; border-radius: var(--r); margin-bottom: 10px; box-shadow: var(--shadow-lg); animation: slideIn .35s var(--ease); }
    .flash.success { background: #f0fdf4; border-left: 4px solid var(--green); color: #14532d; }
    .flash.error   { background: #fef2f2; border-left: 4px solid var(--red);   color: #7f1d1d; }
    .flash-close   { margin-left: auto; background: none; border: none; font-size: .95rem; opacity: .5; cursor: pointer; color: inherit; }
    @keyframes slideIn { from { transform: translateX(110%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

    /* ── Footer ── */
    .footer { background: #060d1f; color: rgba(255,255,255,.58); padding: 52px 0 0; }
    /* Top accent line */
    .footer::before { content:''; display:block; height:3px; background:linear-gradient(90deg,var(--gold),var(--navy-mid),var(--gold)); margin-bottom:0; }
    .footer-inner { padding: 44px 0 32px; }
    .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 36px; padding-bottom: 32px; border-bottom: 1px solid rgba(255,255,255,.07); }
    /* Brand column */
    .footer-logo-row { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .footer-brand-name { font-size: 1rem; font-weight: 800; color: #fff; letter-spacing:-.01em; }
    .footer-desc { font-size: .82rem; line-height: 1.72; margin-bottom: 16px; color: rgba(255,255,255,.42); max-width: 260px; }
    .footer-socials { display: flex; gap: 6px; }
    .footer-social { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,.07); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.55); font-size: .8rem; transition: var(--trans); }
    .footer-social:hover { background: var(--gold); color: var(--navy); transform: translateY(-2px); }
    /* Nav/links columns */
    .footer-col h5 { font-size: .72rem; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: .12em; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid rgba(255,255,255,.08); }
    .footer-col ul li { margin-bottom: 7px; }
    .footer-col ul li a { font-size: .82rem; color: rgba(255,255,255,.46); transition: var(--trans); display: flex; align-items: center; gap: 6px; }
    .footer-col ul li a:hover { color: var(--gold); padding-left: 2px; }
    .footer-col ul li a i { font-size: .6rem; opacity: .5; }
    /* Contact column */
    .footer-contact-item { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 10px; }
    .footer-contact-item i { color: var(--gold); width: 14px; margin-top: 3px; flex-shrink: 0; font-size: .78rem; }
    .footer-contact-item span { font-size: .82rem; color: rgba(255,255,255,.46); line-height: 1.55; }
    .footer-contact-item a { color: rgba(255,255,255,.46); transition: color .2s; }
    .footer-contact-item a:hover { color: var(--gold); }
    /* Bottom bar */
    .footer-bottom { padding: 14px 0 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
    .footer-bottom p { font-size: .75rem; color: rgba(255,255,255,.25); }
    .footer-bottom-links { display: flex; gap: 16px; }
    .footer-bottom-links a { font-size: .75rem; color: rgba(255,255,255,.28); transition: var(--trans); }
    .footer-bottom-links a:hover { color: var(--gold); }
    /* Powered by */
    .footer-powered { text-align:center; padding: 10px 0 16px; }
    .footer-powered p { font-size:.72rem; color:rgba(255,255,255,.22); letter-spacing:.02em; }

    /* "?"? Scroll-to-top "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    .scroll-top { position: fixed; bottom: 28px; right: 28px; z-index: 990; width: 44px; height: 44px; border-radius: 50%; background: var(--gold); color: var(--navy); display: flex; align-items: center; justify-content: center; border: none; font-size: 1rem; box-shadow: 0 4px 18px rgba(233,164,34,.4); cursor: pointer; transition: var(--trans); opacity: 0; transform: translateY(12px) scale(.9); pointer-events: none; }
    .scroll-top.show { opacity: 1; transform: translateY(0) scale(1); pointer-events: auto; }
    .scroll-top:hover { transform: translateY(-3px) scale(1.05); }

    /* Scroll-reveal — single definition, more visible travel */
    .reveal { opacity: 0; transform: translateY(44px) scale(.985); transition: opacity .8s cubic-bezier(.22,1,.36,1), transform .8s cubic-bezier(.22,1,.36,1); }
    .reveal.visible, .reveal.in { opacity: 1; transform: translateY(0) scale(1); }
    .reveal-delay-1 { transition-delay: .1s; }
    .reveal-delay-2 { transition-delay: .2s; }
    .reveal-delay-3 { transition-delay: .3s; }

    /* "?"? Responsive "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? */
    @media (max-width: 1024px) { .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; } }
    @media (max-width: 768px) {
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 24px; }
      .footer-bottom { flex-direction: column; text-align: center; }
      .footer-bottom-links { flex-wrap: wrap; justify-content: center; gap: 12px; }
      .footer { padding: 0; }
      .footer-inner { padding: 32px 0 24px; }
    }
    @media (max-width: 480px) {
      .footer-grid { grid-template-columns: 1fr; gap: 20px; }
    }
      .hamburger { display: flex; }
      .section { padding: 60px 0; }
      .section-sm { padding: 44px 0; }
      .section-header { margin-bottom: 40px; }
      .section-header h2 { font-size: 1.7rem; }
      .section-header p { font-size: .95rem; }
      .container { padding: 0 18px; }
      .footer-grid { grid-template-columns: 1fr; gap: 28px; }
      .footer-bottom { flex-direction: column; text-align: center; }
      .footer-bottom-links { flex-wrap: wrap; justify-content: center; gap: 12px; }
      .footer { padding: 52px 0 0; }
      .page-hero { padding: 110px 0 52px; }
      .page-hero h1 { font-size: 1.9rem; }
      .page-hero p { font-size: .93rem; }
      .btn { padding: 11px 22px; font-size: .85rem; }
      .flash-wrap { width: calc(100vw - 32px); right: 16px; }
    }
    @media (max-width: 480px) {
      .container { padding: 0 16px; }
      .section { padding: 48px 0; }
      .section-header h2 { font-size: 1.5rem; }
      .page-hero { padding: 96px 0 44px; }
      .page-hero h1 { font-size: 1.65rem; }
      .btn { padding: 10px 18px; font-size: .82rem; }
      .scroll-top { bottom: 16px; right: 16px; width: 40px; height: 40px; }
    }

    @yield('extra_css')
  </style>
</head>
<body>

{{-- Announcement bar — scrolling ticker like UG (moves left, loops from right) --}}
@if(!empty($site->announcement_text ?? $site->tagline))
@php $annText = trim($site->announcement_text ?? $site->tagline); @endphp
<div class="ann-bar" id="ann-bar">
  <span class="ann-ico"><i class="fas fa-bullhorn"></i></span>
  <div class="ann-track">
    <div class="ann-move">
      <span class="ann-seg">{{ $annText }}<span class="ann-sep">•</span></span>
      <span class="ann-seg" aria-hidden="true">{{ $annText }}<span class="ann-sep">•</span></span>
    </div>
  </div>
  <button onclick="document.getElementById('ann-bar').style.display='none'" class="ann-close" aria-label="Dismiss">&times;</button>
</div>
@endif

{{-- NAVBAR --}}
<nav class="nav nav--top" id="mainNav" role="navigation" aria-label="Main navigation">
  <div class="nav-inner">
    <a href="{{ $wu('') }}" class="nav-brand" aria-label="{{ $site->site_name ?? 'School' }} home">
      @if(isset($site) && $site->logo_url)
        <img src="{{ $site->logo_url }}" alt="{{ $site->site_name }}" class="nav-logo">
      @else
        <svg class="nav-logo" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M40 4L10 22v22c0 20 30 32 30 32s30-12 30-32V22L40 4z" fill="#0a1f44" stroke="#e9a422" stroke-width="2.5"/>
          <path d="M28 40l12-8 12 8v14l-12 8-12-8V40z" fill="#e9a422"/>
          <rect x="36" y="36" width="8" height="18" rx="1" fill="#0a1f44"/>
          <circle cx="40" cy="26" r="4" fill="#e9a422"/>
        </svg>
      @endif
      <div class="nav-brand-text">
        <span class="nav-brand-name">{{ $site->site_name ?? 'School' }}</span>
        <span class="nav-brand-sub">{{ $site->nav_brand_sub ?? 'Education &amp; Excellence' }}</span>
      </div>
    </a>

    <div class="nav-links">
      <a href="{{ $wu('home') }}"       @class(['active' => request()->routeIs('website.home','school.website.home')])>{{ $site->nav_home_text ?? 'Home' }}</a>
      <a href="{{ $wu('about') }}"      @class(['active' => request()->routeIs('website.about','school.website.about')])>{{ $site->nav_about_text ?? 'About' }}</a>
      <a href="{{ $wu('academics') }}"  @class(['active' => request()->routeIs('website.academics','school.website.academics')])>{{ $site->nav_academics_text ?? 'Academics' }}</a>
      <a href="{{ $wu('admissions') }}" @class(['active' => request()->routeIs('website.admissions','school.website.admissions')])>{{ $site->nav_admissions_text ?? 'Admissions' }}</a>
      <a href="{{ $wu('gallery') }}"    @class(['active' => request()->routeIs('website.gallery','school.website.gallery')])>{{ $site->nav_gallery_text ?? 'Gallery' }}</a>
      <a href="{{ $wu('events') }}"     @class(['active' => request()->routeIs('website.events','school.website.events')])>{{ $site->nav_events_text ?? 'Events' }}</a>
      <a href="{{ $wu('contact') }}"    @class(['active' => request()->routeIs('website.contact','school.website.contact')])>{{ $site->nav_contact_text ?? 'Contact' }}</a>
    </div>
    <div class="nav-actions">
      <a href="{{ $wu('portal') }}" class="nav-cta-ghost"><i class="fas fa-shield-halved"></i> {{ $site->nav_portal_text ?? 'Portals' }}</a>
      <a href="{{ $wu('apply') }}"  class="nav-cta-primary">{{ $site->nav_enroll_text ?? 'Enroll Now' }}</a>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

{{-- Mobile nav --}}
<div class="mobile-nav" id="mobileNav" role="dialog" aria-label="Mobile navigation">
  <a href="{{ $wu('home') }}"><i class="fas fa-home"></i> {{ $site->nav_home_text ?? 'Home' }}</a>
  <a href="{{ $wu('about') }}"><i class="fas fa-school"></i> {{ $site->nav_about_text ?? 'About' }}</a>
  <a href="{{ $wu('academics') }}"><i class="fas fa-graduation-cap"></i> {{ $site->nav_academics_text ?? 'Academics' }}</a>
  <a href="{{ $wu('admissions') }}"><i class="fas fa-file-alt"></i> {{ $site->nav_admissions_text ?? 'Admissions' }}</a>
  <a href="{{ $wu('gallery') }}"><i class="fas fa-images"></i> {{ $site->nav_gallery_text ?? 'Gallery' }}</a>
  <a href="{{ $wu('events') }}"><i class="fas fa-calendar-alt"></i> {{ $site->nav_events_text ?? 'Events' }}</a>
  <a href="{{ $wu('contact') }}"><i class="fas fa-envelope"></i> {{ $site->nav_contact_text ?? 'Contact' }}</a>
  <div class="mobile-nav-divider"></div>
  <div class="mobile-nav-actions">
    <a href="{{ $wu('portal') }}" style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.85);"><i class="fas fa-shield-halved" style="color:var(--gold);"></i> View Portals</a>
    <a href="{{ $wu('apply') }}"  style="background:var(--gold);color:var(--navy);"><i class="fas fa-star"></i> Enroll Now</a>
  </div>
</div>

{{-- Flash messages --}}
@if(session('success') || session('error'))
<div class="flash-wrap">
  @if(session('success'))
  <div class="flash success">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
    <button class="flash-close" onclick="this.closest('.flash').remove()"><i class="fas fa-times"></i></button>
  </div>
  @endif
  @if(session('error'))
  <div class="flash error">
    <i class="fas fa-times-circle"></i>
    <span>{{ session('error') }}</span>
    <button class="flash-close" onclick="this.closest('.flash').remove()"><i class="fas fa-times"></i></button>
  </div>
  @endif
</div>
@endif

{{-- Page transition overlay --}}
<div id="page-transition"></div>

<main id="main" id="page-wrapper">@yield('content')</main>

{{-- "?"? FOOTER "?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"?"? --}}
<footer class="footer">
  <div class="footer-inner">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-logo-row">
          @if(isset($site) && $site->logo_url)
            <img src="{{ $site->logo_url }}" alt="{{ $site->footer_site_name ?? $site->site_name }}" style="height:30px;width:auto;object-fit:contain;">
          @else
            <svg width="30" height="30" viewBox="0 0 80 80" fill="none"><path d="M40 4L10 22v22c0 20 30 32 30 32s30-12 30-32V22L40 4z" fill="rgba(255,255,255,.08)" stroke="#e9a422" stroke-width="2"/><path d="M28 40l12-8 12 8v14l-12 8-12-8V40z" fill="#e9a422"/><rect x="36" y="36" width="8" height="18" rx="1" fill="#060d1f"/></svg>
          @endif
          <span class="footer-brand-name">{{ $site->footer_site_name ?? $site->site_name ?? 'School' }}</span>
        </div>
        <p class="footer-desc">{{ $site->footer_tagline ?? $site->tagline ?? 'A nurturing environment where every learner is celebrated and inspired to reach their full potential.' }}</p>
        <div class="footer-socials">
          @if(isset($site) && $site->facebook)<a href="{{ $site->facebook }}" class="footer-social" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
          @if(isset($site) && $site->instagram)<a href="{{ $site->instagram }}" class="footer-social" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
          @if(isset($site) && $site->twitter)<a href="{{ $site->twitter }}" class="footer-social" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>@endif
          @if(isset($site) && $site->youtube)<a href="{{ $site->youtube }}" class="footer-social" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>@endif
        </div>
      </div>

      <div class="footer-col">
        <h5>{{ $site->footer_nav_title ?? 'Quick Links' }}</h5>
        <ul>
          <li><a href="{{ wu('home') }}"><i class="fas fa-chevron-right"></i>Home</a></li>
          <li><a href="{{ wu('about') }}"><i class="fas fa-chevron-right"></i>About Us</a></li>
          <li><a href="{{ wu('academics') }}"><i class="fas fa-chevron-right"></i>Academics</a></li>
          <li><a href="{{ wu('admissions') }}"><i class="fas fa-chevron-right"></i>Admissions</a></li>
          <li><a href="{{ wu('events') }}"><i class="fas fa-chevron-right"></i>Events</a></li>
          <li><a href="{{ wu('gallery') }}"><i class="fas fa-chevron-right"></i>Gallery</a></li>
          <li><a href="{{ wu('contact') }}"><i class="fas fa-chevron-right"></i>Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>{{ $site->footer_programs_title ?? 'Programs' }}</h5>
        <ul>
          @php
          $footerPrograms = $site->footer_programs ?? [
            ['name'=>'Day Care','href'=>wu('academics')],
            ['name'=>'Nursery','href'=>wu('academics')],
            ['name'=>'Preschool','href'=>wu('academics')],
            ['name'=>'Kindergarten','href'=>wu('academics')],
          ];
          @endphp
          @foreach($footerPrograms as $fp)
          <li><a href="{{ $fp['href'] ?? wu('academics') }}"><i class="fas fa-chevron-right"></i>{{ $fp['name'] }}</a></li>
          @endforeach
          <li><a href="{{ wu('apply') }}" style="color:var(--gold);font-weight:700;"><i class="fas fa-chevron-right"></i>{{ $site->footer_apply_text ?? 'Apply Now' }}</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>{{ $site->footer_contact_title ?? 'Contact Us' }}</h5>
        @if(!empty($site->footer_address) || !empty($site->address))
        <div class="footer-contact-item"><i class="fas fa-map-marker-alt"></i><span>{{ $site->footer_address ?: $site->address }}</span></div>
        @endif
        @if(!empty($site->footer_phone) || !empty($site->contact_phone))
        @php $fPhone = $site->footer_phone ?: $site->contact_phone; @endphp
        <div class="footer-contact-item"><i class="fas fa-phone"></i><span><a href="tel:{{ $fPhone }}">{{ $fPhone }}</a></span></div>
        @endif
        @if(!empty($site->footer_email) || !empty($site->contact_email))
        @php $fEmail = $site->footer_email ?: $site->contact_email; @endphp
        <div class="footer-contact-item"><i class="fas fa-envelope"></i><span><a href="mailto:{{ $fEmail }}">{{ $fEmail }}</a></span></div>
        @endif
        <div class="footer-contact-item"><i class="fas fa-clock"></i><span>{{ $site->footer_office_hours ?? $site->office_hours ?? 'Mon–Fri: 7:00 AM – 5:00 PM' }}</span></div>
        <a href="{{ wu('portal') }}" style="display:inline-flex;align-items:center;gap:5px;margin-top:12px;font-size:.78rem;font-weight:700;color:var(--gold);"><i class="fas fa-shield-halved"></i>{{ $site->footer_portal_text ?? 'Staff Portals' }}</a>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; {{ date('Y') }} {{ $site->footer_site_name ?? $site->site_name ?? 'School' }}. {{ $site->footer_copyright ?? 'All rights reserved.' }}</p>
      <div class="footer-bottom-links">
        <a href="{{ $site->footer_privacy_url ?: '#' }}">{{ $site->footer_privacy_text ?? 'Privacy Policy' }}</a>
        <a href="{{ $site->footer_terms_url ?: '#' }}">{{ $site->footer_terms_text ?? 'Terms of Use' }}</a>
        <a href="{{ $site->footer_support_url ?: wu('contact') }}">{{ $site->footer_support_text ?? 'Support' }}</a>
      </div>
    </div>
  </div>
  </div>
  <div class="footer-powered">
    <p>Powered by <a href="https://saningtech.com" target="_blank" rel="noopener" style="color:rgba(255,255,255,.38);font-weight:700;transition:color .2s;" onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='rgba(255,255,255,.38)'">SaningTech Solutions</a></p>
  </div>
</footer>

<button class="scroll-top" id="scrollTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

<script>
(function(){
  var nav  = document.getElementById('mainNav');
  var hbg  = document.getElementById('hamburger');
  var mob  = document.getElementById('mobileNav');
  var st   = document.getElementById('scrollTop');
  var pt   = document.getElementById('page-transition');

  function onScroll() {
    var y = window.scrollY;
    // Nav is ALWAYS solid — only strengthen shadow on scroll
    nav.classList.remove('nav--hero-top');
    nav.classList.toggle('nav--scrolled', y > 24);
    if (st) st.classList.toggle('show', y > 320);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (hbg) hbg.addEventListener('click', function() {
    var open = mob.classList.toggle('open');
    hbg.classList.toggle('open', open);
    hbg.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  if (mob) mob.querySelectorAll('a').forEach(function(a){
    a.addEventListener('click', function(){ mob.classList.remove('open'); hbg.classList.remove('open'); document.body.style.overflow = ''; });
  });
  if (st) st.addEventListener('click', function(){ window.scrollTo({ top: 0, behavior: 'smooth' }); });

  // ── Page transition — INSTANT on click, no waiting ─────────────────────
  if (pt) {
    document.querySelectorAll('a[href]').forEach(function(link) {
      var href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript') || link.target === '_blank') return;
      link.addEventListener('click', function(e) {
        var dest = link.href;
        if (dest && dest !== window.location.href && !dest.includes('#')) {
          // Instant flash — no blocking delay
          pt.style.transitionDuration = '0s';
          pt.classList.add('leaving');
          setTimeout(function(){ pt.classList.remove('leaving'); }, 50);
          // Navigate immediately — browser shows loading, new page fades in
          // (do NOT preventDefault so navigation is instant)
        }
      });
    });
  }

  // ── Scroll-reveal IntersectionObserver ───────────────────────────────
  var revealClasses = ['.reveal', '.reveal-left', '.reveal-right', '.reveal-scale', '.section-header'];
  var revealEls = document.querySelectorAll(revealClasses.join(','));

  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(function(el) { io.observe(el); });
  } else {
    // Fallback: show everything
    revealEls.forEach(function(el) { el.classList.add('visible'); });
  }

  // ── Animated counter (count-up) ───────────────────────────────────────
  function animateCounter(el) {
    var target = parseFloat(el.dataset.target || el.textContent.replace(/[^0-9.]/g,''));
    var suffix = el.textContent.replace(/[0-9.]/g,'').trim();
    if (isNaN(target)) return;
    var duration = 1600;
    var start = performance.now();
    function step(now) {
      var elapsed = now - start;
      var progress = Math.min(elapsed / duration, 1);
      var ease = 1 - Math.pow(1 - progress, 3); // ease-out cubic
      var current = Math.round(ease * target * 10) / 10;
      el.textContent = (Number.isInteger(target) ? Math.round(current) : current.toFixed(1)) + suffix;
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  var cio = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        cio.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('.stats-val, .ast-val, .hero-mini-val, .hero-stat strong').forEach(function(el) {
    var raw = el.textContent.trim();
    var num = parseFloat(raw.replace(/[^0-9.]/g,''));
    if (!isNaN(num) && num > 0) {
      el.dataset.target = num;
      cio.observe(el);
    }
  });

  // ── Tilt effect (program/news cards only — subtle) ─────────────────────
  document.querySelectorAll('.prog-card, .news-main, .pc-card').forEach(function(card) {
    card.addEventListener('mousemove', function(e) {
      var rect = card.getBoundingClientRect();
      var x = (e.clientX - rect.left) / rect.width  - 0.5;
      var y = (e.clientY - rect.top)  / rect.height - 0.5;
      card.style.transform = 'perspective(600px) rotateY(' + (x * 6) + 'deg) rotateX(' + (-y * 6) + 'deg) translateY(-4px)';
      card.style.transition = 'transform .1s ease';
    });
    card.addEventListener('mouseleave', function() {
      card.style.transform = '';
      card.style.transition = 'transform .4s cubic-bezier(.22,1,.36,1)';
    });
  });

  // ── Inject portal-style animated mesh into every page hero ────────────
  (function injectMesh() {
    document.querySelectorAll('.ab-hero,.ac-hero,.adm-hero,.ct-hero,.page-hero,.events-sec').forEach(function(hero) {
      if (hero.dataset.meshed) return;
      hero.dataset.meshed = '1';
      var m = document.createElement('div');
      m.className = 'hero-mesh';
      m.innerHTML = '<div class="hm-grid"></div>'
        + '<div class="hm-orb hm-orb-gold"></div><div class="hm-orb hm-orb-teal"></div>'
        + '<div class="hm-wave"></div><div class="hm-wave w2"></div>'
        + '<div class="hm-ring" style="width:280px;height:280px;top:12%;right:6%;animation-duration:24s;"></div>'
        + '<div class="hm-ring" style="width:170px;height:170px;top:18%;right:10%;animation-duration:17s;animation-direction:reverse;border-color:rgba(8,145,178,.12);"></div>';
      var colors=['rgba(233,164,34,.55)','rgba(255,255,255,.35)','rgba(8,145,178,.5)'],sizes=[4,5,6,7];
      for(var i=0;i<14;i++){
        var d=document.createElement('div');d.className='hm-dot';
        d.style.cssText='width:'+sizes[i%4]+'px;height:'+sizes[i%4]+'px;background:'+colors[i%3]+';'
          +'left:'+(((i*61)%95)+3)+'%;bottom:'+(((i*37)%40)+4)+'%;'
          +'animation-duration:'+(8+(i*3)%9)+'s;animation-delay:-'+((i*7)%15)+'s;';
        m.appendChild(d);
      }
      hero.prepend(m);
    });
  })();

})();
</script>
@stack('scripts')
@yield('extra_js')
</body>
</html>

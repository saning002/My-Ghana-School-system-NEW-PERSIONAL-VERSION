@extends('website.layout')
@section('page_title', $site->home_page_title ?? 'Welcome')
@section('meta_description', $site->tagline ?? 'A nurturing, joyful environment where every child thrives.')

@section('extra_css')
@php
$heroBgType = $site->hero_bg_type   ?? 'default';
$heroLayout = $site->hero_layout    ?? 'split';
$rawOpacity = (int)($site->hero_overlay_opacity ?? 0);
$wt = (array)($site->websiteTheme ?? []);
$themePrimary   = $wt['primary']   ?? '#e9a422';
$themeSecondary = $wt['secondary'] ?? '#0a1f44';
$themeNavBg     = $wt['navBg']     ?? '#0a1f44';

// ── Hero eyebrow badge — derives from the SECONDARY theme colour ──────
// The pill is an auto-tint of secondary (lighter on dark themes, darker on
// light ones) so it always reads as the school's secondary colour while
// staying visible on the secondary-coloured hero background.
$secHex = ltrim($themeSecondary, '#');
if (strlen($secHex) === 3) $secHex = $secHex[0].$secHex[0].$secHex[1].$secHex[1].$secHex[2].$secHex[2];
$sr = hexdec(substr($secHex,0,2))/255; $sg = hexdec(substr($secHex,2,2))/255; $sb = hexdec(substr($secHex,4,2))/255;
$secLum = 0.2126*$sr + 0.7152*$sg + 0.0722*$sb;
if ($secLum > 0.45) {
    // Light secondary → pill is the secondary itself, dark text
    $eyebrowBg  = '#'.$secHex;
    $eyebrowTxt = '#ffffff';
    $eyebrowDot = '#ffffff';
} else {
    // Dark secondary → pill is a pale tint of secondary, secondary text
    $r = hexdec(substr($secHex,0,2)); $g = hexdec(substr($secHex,2,2)); $b = hexdec(substr($secHex,4,2));
    $mix = fn($c) => (int)round($c + (255 - $c) * 0.85); // 85% toward white
    $eyebrowBg  = sprintf('#%02x%02x%02x', $mix($r), $mix($g), $mix($b));
    $eyebrowTxt = '#'.$secHex;
    $eyebrowDot = '#'.$secHex;
}
// ── Secondary-coloured overlay (GCSL-style deep brand tint) ──────────
$secHex2 = ltrim($themeSecondary, '#');
if (strlen($secHex2) === 3) $secHex2 = $secHex2[0].$secHex2[0].$secHex2[1].$secHex2[1].$secHex2[2].$secHex2[2];
$secR = strlen($secHex2) === 6 ? hexdec(substr($secHex2,0,2)) : 10;
$secG = strlen($secHex2) === 6 ? hexdec(substr($secHex2,2,2)) : 31;
$secB = strlen($secHex2) === 6 ? hexdec(substr($secHex2,4,2)) : 68;

// ── Multi-image slideshow: hero_bg_images JSON array ──────────────────
$heroBgImagesRaw = $site->hero_bg_images ?? null;
$heroBgImages = [];
if ($heroBgImagesRaw) {
    $decoded = is_array($heroBgImagesRaw)
        ? $heroBgImagesRaw
        : json_decode(is_string($heroBgImagesRaw) ? $heroBgImagesRaw : json_encode($heroBgImagesRaw), true);
    if (is_array($decoded)) {
        foreach ($decoded as $u) {
            $u = trim((string)$u);
            if ($u && filter_var($u, FILTER_VALIDATE_URL)) $heroBgImages[] = $u;
        }
    }
}
// Fall back to single hero_bg_image if no multi-images set
if (empty($heroBgImages) && !empty($site->hero_bg_image)) {
    $single = img_url($site->hero_bg_image);
    if ($single) $heroBgImages[] = $single;
}
$hasSlideshow = !empty($heroBgImages);
$overlayOpVal = $rawOpacity > 0 ? $rawOpacity : ($hasSlideshow ? 55 : 0);
$overlayOp    = $overlayOpVal / 100;

// ── Per-slide text content ────────────────────────────────────────────
$slideTextsRaw = $site->hero_slide_texts ?? null;
$slideTexts = [];
if ($slideTextsRaw) {
    $dec = is_array($slideTextsRaw) ? $slideTextsRaw
        : json_decode(is_string($slideTextsRaw) ? $slideTextsRaw : json_encode($slideTextsRaw), true);
    if (is_array($dec)) {
        foreach ($dec as $st) {
            $t  = trim((string)($st['title']       ?? ''));
            $s  = trim((string)($st['subtitle']    ?? ''));
            $aw = trim((string)($st['accent_word'] ?? ''));
            // If accent_word set, wrap it in <em> inside the title
            if ($aw && $t && str_contains($t, $aw)) {
                $t = str_replace($aw, '<em>' . $aw . '</em>', $t);
            }
            $slideTexts[] = ['title' => $t, 'subtitle' => $s];
        }
    }
}
$hasSlideTexts = !empty(array_filter($slideTexts, fn($st) => !empty($st['title'])));

if ($heroBgType === 'solid') {
    $heroBg = 'background:' . ($site->hero_bg_solid_color ?? $themeSecondary) . ';';
} elseif ($heroBgType === 'gradient') {
    $via  = $site->hero_gradient_via ? ',' . $site->hero_gradient_via : '';
    $heroBg = 'background:linear-gradient(' . ($site->hero_gradient_angle ?? 150) . 'deg,' . ($site->hero_gradient_from ?? $themeSecondary) . $via . ',' . ($site->hero_gradient_to ?? $themeNavBg) . ');';
} elseif ($heroBgType === 'glassmorphism') {
    $heroBg = 'background:linear-gradient(' . ($site->hero_gradient_angle ?? 135) . 'deg,' . ($site->hero_gradient_from ?? $themeSecondary) . '80,' . ($site->hero_gradient_to ?? $themeNavBg) . 'c0);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);';
} elseif ($hasSlideshow) {
    // First image as CSS fallback; JS will handle the crossfade
    $heroBg = 'background:url(' . $heroBgImages[0] . ') center/cover no-repeat;';
} elseif ($heroBgType === 'video') {
    $heroBg = 'background:' . $themeSecondary . ';'; $overlayOp = $rawOpacity > 0 ? $rawOpacity / 100 : 0.45;
} else {
    $heroBg = 'background:linear-gradient(150deg,' . $themeSecondary . ' 0%,' . $themeNavBg . ' 45%,' . $themeNavBg . ' 100%);';
}
if ($heroLayout === 'centered') {
    $innerCss='max-width:800px;text-align:center;'; $ctasCss='justify-content:center;'; $statsCss='justify-content:center;';
    $panelShow='display:none;'; $descExtra='max-width:none;margin-left:auto;margin-right:auto;'; $gridCols='1fr'; $showStats=true; $showCtasBool=true;
} elseif ($heroLayout === 'fullscreen') {
    $innerCss='max-width:1000px;text-align:center;padding:160px 28px 120px;'; $ctasCss='justify-content:center;'; $statsCss='justify-content:center;';
    $panelShow='display:none;'; $descExtra='max-width:none;margin-left:auto;margin-right:auto;'; $gridCols='1fr'; $showStats=true; $showCtasBool=true;
} elseif ($heroLayout === 'minimal') {
    $innerCss='max-width:600px;text-align:center;padding:160px 28px;'; $ctasCss='display:none;'; $statsCss='display:none;';
    $panelShow='display:none;'; $descExtra='max-width:none;margin-left:auto;margin-right:auto;'; $gridCols='1fr'; $showStats=false; $showCtasBool=false;
} else {
    $innerCss='max-width:1180px;'; $ctasCss='justify-content:flex-start;'; $statsCss='justify-content:flex-start;';
    $panelShow='display:flex;'; $descExtra=''; $gridCols='1fr 1fr'; $showStats=true; $showCtasBool=true;
}
@endphp

/* ── HERO — left-aligned, Republic Academy style ── */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;{{ $heroBg }}}
.hero-video,.hero-vid-direct{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);min-width:100%;min-height:100%;width:auto;height:auto;object-fit:cover;z-index:0;}
iframe.hero-video{width:100vw;height:56.25vw;min-height:100vh;min-width:177.78vh;border:0;}
/* Theme-coloured overlay — heavier left so text always readable */
.hero-overlay{position:absolute;inset:0;background:rgba({{ $secR }},{{ $secG }},{{ $secB }},{{ $overlayOp }});z-index:1;pointer-events:none;}
.hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;
  background:linear-gradient(to right,rgba({{ $secR }},{{ $secG }},{{ $secB }},.85) 0%,rgba({{ $secR }},{{ $secG }},{{ $secB }},.62) 42%,rgba({{ $secR }},{{ $secG }},{{ $secB }},.2) 72%,rgba({{ $secR }},{{ $secG }},{{ $secB }},0) 100%);}
/* Multi-image slideshow */
.hero-slides{position:absolute;inset:0;z-index:0;}
.hero-slide{position:absolute;inset:0;background-size:cover;background-position:center;background-repeat:no-repeat;opacity:0;transition:opacity 1.6s ease-in-out;}
.hero-slide.active{opacity:1;}
.hero-noise{position:absolute;inset:0;opacity:.025;z-index:2;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");}
/* Inner wrapper — LEFT aligned */
.hero-inner{position:relative;z-index:10;width:100%;max-width:1180px;margin:0 auto;padding:0 60px 60px;display:flex;flex-direction:column;align-items:flex-start;text-align:left;}
/* Pill badge */
.hero-badge{display:inline-flex;align-items:center;gap:8px;border:1.5px solid rgba(255,255,255,.4);color:rgba(255,255,255,.88);background:rgba(255,255,255,.07);backdrop-filter:blur(6px);padding:5px 16px;border-radius:100px;font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:28px;}
.hero-badge-dot{width:6px;height:6px;border-radius:50%;background:var(--gold);display:inline-block;flex-shrink:0;}
/* Per-slide text — fixed height, no layout shift */
.hero-text-wrap{width:100%;max-width:680px;min-height:240px;position:relative;}
.hero-slide-text{position:absolute;top:0;left:0;width:100%;opacity:0;transition:opacity 1.4s ease-in-out;pointer-events:none;display:flex;flex-direction:column;align-items:flex-start;}
.hero-slide-text.active{opacity:1;pointer-events:auto;}
/* Static text */
.hero-static{width:100%;max-width:680px;display:flex;flex-direction:column;align-items:flex-start;}
/* Giant headline */
.hero h1{font-size:clamp(2.8rem,5.5vw,5.2rem);font-weight:900;color:#fff;line-height:1.03;margin-bottom:22px;letter-spacing:-.03em;text-shadow:0 2px 24px rgba(0,0,0,.55);}
.hero h1 em{font-style:normal;color:var(--gold);}
/* Subtitle */
.hero-desc{font-size:1rem;color:rgba(255,255,255,.8);line-height:1.78;margin:0;max-width:500px;text-shadow:0 1px 8px rgba(0,0,0,.4);}
/* CTA row */
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-top:40px;position:relative;z-index:11;}
/* Primary — filled pill */
.hero-btn-primary{display:inline-flex;align-items:center;gap:8px;background:var(--gold);color:#fff;font-size:.9rem;font-weight:700;padding:14px 30px;border-radius:100px;text-decoration:none;box-shadow:0 4px 20px rgba(0,0,0,.3);transition:all .2s;white-space:nowrap;}
.hero-btn-primary:hover{background:var(--primary-dark);transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.4);}
/* Secondary — dark outlined pill */
.hero-btn-secondary{display:inline-flex;align-items:center;gap:8px;background:rgba(0,0,0,.3);color:#fff;font-size:.9rem;font-weight:600;padding:13px 28px;border-radius:100px;border:1.5px solid rgba(255,255,255,.45);text-decoration:none;backdrop-filter:blur(6px);transition:all .2s;white-space:nowrap;}
.hero-btn-secondary:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.85);}
/* Slide dots bottom-left */
.hero-nav{position:absolute;bottom:28px;left:60px;z-index:20;display:flex;align-items:center;gap:8px;}
.hero-dot{width:30px;height:4px;border-radius:2px;background:rgba(255,255,255,.3);cursor:pointer;transition:all .35s;}
.hero-dot.active{background:var(--gold);width:44px;}
/* Prev/Next arrows */
.hero-arrow{position:absolute;top:50%;transform:translateY(-50%);z-index:20;width:46px;height:46px;border-radius:50%;border:1.5px solid rgba(255,255,255,.35);background:rgba(0,0,0,.22);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;color:#fff;cursor:pointer;transition:all .2s;font-size:.85rem;}
.hero-arrow:hover{background:rgba(255,255,255,.18);border-color:rgba(255,255,255,.8);}
.hero-arrow-prev{left:18px;}
.hero-arrow-next{right:18px;}
/* Panel hidden */
.hero-panel{display:none;}
/* Mobile */
@media(max-width:768px){
  .hero{min-height:100svh;}
  .hero-scrim{background:linear-gradient(to right,rgba({{ $secR }},{{ $secG }},{{ $secB }},.88) 0%,rgba({{ $secR }},{{ $secG }},{{ $secB }},.7) 60%,rgba({{ $secR }},{{ $secG }},{{ $secB }},.35) 100%);}
  .hero-inner{padding:0 20px 50px;}
  .hero h1{font-size:clamp(2rem,7.5vw,3rem);}
  .hero-text-wrap,.hero-static{max-width:100%;}
  .hero-text-wrap{min-height:200px;}
  .hero-desc{font-size:.92rem;max-width:100%;}
  .hero-ctas{margin-top:28px;gap:10px;}
  .hero-nav{left:20px;bottom:24px;}
  .hero-arrow{width:38px;height:38px;font-size:.78rem;}
}
@media(max-width:480px){
  .hero-inner{padding:0 16px 44px;}
  .hero h1{font-size:1.95rem;}
  .hero-ctas{flex-direction:column;align-items:flex-start;}
  .hero-btn-primary,.hero-btn-secondary{width:100%;justify-content:center;}
}

/* ── STATS BAND ── */
.stats-band{padding:0;background:#fff;}
.stats-band-inner{background:{{ $themeSecondary }};display:grid;grid-template-columns:repeat(4,1fr);}
.stats-item{text-align:center;padding:48px 20px;border-right:1px solid rgba(255,255,255,.12);}
.stats-item:last-child{border-right:none;}
.stats-val{font-size:clamp(2.2rem,3.5vw,3rem);font-weight:900;color:var(--gold);display:block;line-height:1;}
.stats-label{font-size:.75rem;color:var(--hero-text-muted);text-transform:uppercase;letter-spacing:.12em;margin-top:8px;display:block;}

/* ── WHY CHOOSE US ── */
.why{background:#f8fafc;padding:100px 0;}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;}
.why-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:32px 28px;transition:border-color .2s,box-shadow .2s;display:flex;flex-direction:column;position:relative;}
.why-card:hover{border-color:#cbd5e1;box-shadow:0 8px 28px rgba(15,23,42,.08);}
.why-card::before{content:'';position:absolute;top:0;left:28px;width:40px;height:3px;background:var(--gold);border-radius:0 0 3px 3px;}
.why-ico{width:48px;height:48px;border-radius:10px;background:var(--gold-pale);display:flex;align-items:center;justify-content:center;margin-bottom:20px;flex-shrink:0;}
.why-ico i{color:var(--gold-dark);font-size:1.1rem;}
.why-body h3{font-size:1rem;font-weight:800;color:var(--navy);margin-bottom:10px;letter-spacing:-.01em;}
.why-body p{font-size:.88rem;color:#64748b;line-height:1.75;margin:0;}

/* ── PROGRAMS ── */
.programs-sec{background:#fff;padding:100px 0;}
.prog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;}
.prog-card{border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;background:#fff;transition:all .25s;display:flex;flex-direction:column;}
.prog-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.prog-head{padding:28px 24px 22px;background:linear-gradient(140deg,{{ $themeSecondary }} 0%,{{ $themeNavBg }} 100%);position:relative;overflow:hidden;flex-shrink:0;}
.prog-head::after{content:'';position:absolute;bottom:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04);}
.prog-num{font-size:3.5rem;font-weight:900;color:rgba(233,164,34,.2);line-height:1;margin-bottom:4px;}
.prog-head h3{font-size:1.1rem;font-weight:800;color:var(--hero-text);margin-bottom:4px;position:relative;}
.prog-head p{font-size:.8rem;color:var(--hero-text-muted);position:relative;}
.prog-body{padding:20px 24px 26px;flex:1;display:flex;flex-direction:column;}
.prog-body p{font-size:.88rem;color:#64748b;line-height:1.75;margin-bottom:16px;flex:1;}
.prog-link{font-size:.82rem;font-weight:700;color:var(--gold-dark);display:inline-flex;align-items:center;gap:6px;transition:all .2s;margin-top:auto;}
.prog-link:hover{gap:9px;}

/* ── NEWS & BLOG ── */
.news-sec{background:#f8fafc;padding:100px 0;}
.news-layout{display:grid;grid-template-columns:1.5fr 1fr;gap:28px;align-items:start;}
.news-main{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;transition:all .25s;}
.news-main:hover{transform:translateY(-4px);box-shadow:0 16px 40px rgba(0,0,0,.1);}
.news-thumb{height:280px;overflow:hidden;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});position:relative;}
.news-thumb img{width:100%;height:100%;object-fit:cover;}
.news-cat-badge{position:absolute;top:14px;left:14px;background:var(--gold);color:{{ $themeSecondary }};font-size:.65rem;font-weight:800;padding:4px 12px;border-radius:100px;text-transform:uppercase;letter-spacing:.08em;}
.news-body{padding:28px;}
.news-date{font-size:.72rem;font-weight:700;color:var(--gold-dark);margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em;}
.news-body h3{font-size:1.15rem;font-weight:800;color:var(--navy);margin-bottom:10px;line-height:1.35;}
.news-body p{font-size:.9rem;color:#64748b;line-height:1.7;margin-bottom:16px;}
.news-link{font-size:.82rem;font-weight:700;color:var(--gold-dark);display:inline-flex;align-items:center;gap:5px;transition:all .2s;}
.news-link:hover{gap:8px;}
.news-side{display:flex;flex-direction:column;gap:14px;}
.news-side-item{background:#fff;border-radius:16px;overflow:hidden;border:1px solid #e8edf4;display:flex;transition:all .2s;}
.news-side-item:hover{border-color:var(--gold);box-shadow:0 4px 20px rgba(0,0,0,.08);}
.news-side-img{width:92px;min-height:92px;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});flex-shrink:0;overflow:hidden;}
.news-side-img img{width:100%;height:100%;object-fit:cover;}
.news-side-body{padding:14px 16px;}
.news-side-body .news-date{font-size:.68rem;margin-bottom:4px;}
.news-side-body h4{font-size:.86rem;font-weight:700;color:var(--navy);line-height:1.35;}

/* ── EVENTS ── */
.events-sec{background:{{ $themeSecondary }};padding:80px 0;}
.events-sec .section-header h2{color:var(--hero-text);}
.events-sec .section-header p{color:var(--hero-text-muted);}
.events-sec .eyebrow{background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);}
.events-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.event-card{background:var(--hero-text-faint);border:1px solid var(--hero-border);border-radius:20px;overflow:hidden;display:flex;flex-direction:column;transition:all .2s;}
.event-card:hover{background:var(--hero-text-muted);transform:translateY(-3px);}
.event-img{position:relative;height:150px;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});overflow:hidden;}
.event-img img{width:100%;height:100%;object-fit:cover;display:block;}
.event-img .event-date-box{position:absolute;bottom:12px;left:12px;margin:0;width:52px;text-align:center;background:var(--gold);border-radius:12px;padding:8px 6px;color:{{ $themeSecondary }};box-shadow:0 4px 14px rgba(0,0,0,.3);}
.event-date-box .edb-day{display:block;font-size:1.5rem;font-weight:900;line-height:1;}
.event-date-box .edb-mon{display:block;font-size:.6rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;}
.event-body{padding:18px 20px 20px;flex:1;display:flex;flex-direction:column;}
.event-info h4{font-size:.92rem;font-weight:700;color:var(--hero-text);margin-bottom:5px;line-height:1.35;}
.event-info p{font-size:.78rem;color:var(--hero-text-muted);line-height:1.5;flex:1;}
.event-loc{font-size:.72rem;color:var(--hero-text-faint);margin-top:10px;padding-top:10px;border-top:1px solid var(--hero-border);display:flex;align-items:center;gap:5px;}

/* ── TESTIMONIALS ── */
.testi-section{background:linear-gradient(160deg,{{ $themeSecondary }} 0%,{{ $themeNavBg }} 100%);}
.testi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;}
.testi-card{background:var(--hero-text-faint);border:1px solid var(--hero-border);border-radius:24px;padding:30px;transition:all .25s;display:flex;flex-direction:column;}
.testi-card:hover{background:var(--hero-text-muted);transform:translateY(-4px);}
.testi-stars{color:var(--gold);font-size:.9rem;letter-spacing:3px;margin-bottom:16px;}
.testi-text{font-size:.95rem;color:var(--hero-text-muted);line-height:1.82;margin-bottom:24px;font-style:italic;flex:1;}
.testi-author{display:flex;align-items:center;gap:14px;padding-top:20px;border-top:1px solid var(--hero-border);}
.testi-avatar{width:48px;height:48px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:900;color:{{ $themeSecondary }};font-size:1.1rem;flex-shrink:0;overflow:hidden;}
.testi-avatar img{width:100%;height:100%;object-fit:cover;}
.testi-name{font-size:.92rem;font-weight:800;color:var(--hero-text);}
.testi-role{font-size:.75rem;color:var(--hero-text-faint);margin-top:2px;}

/* ── CTA ── */
.cta-banner{padding:88px 0;background:var(--gold);position:relative;overflow:hidden;}
.cta-banner::before{content:'';position:absolute;inset:0;opacity:.06;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a1f44'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");}
.cta-banner-inner{position:relative;z-index:1;text-align:center;}
.cta-banner h2{font-size:clamp(1.9rem,3.5vw,2.8rem);font-weight:900;color:{{ $themeSecondary }};margin-bottom:12px;}
.cta-banner p{color:{{ $themeSecondary }};opacity:.65;margin-bottom:36px;font-size:1.05rem;}
.cta-banner-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;}

/* ── BLOG ── */
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.blog-card{border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;background:#fff;transition:all .25s;}
.blog-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.blog-thumb{height:200px;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});overflow:hidden;}
.blog-thumb img{width:100%;height:100%;object-fit:cover;}
.blog-body{padding:22px;}
.blog-date{font-size:.72rem;font-weight:700;color:var(--gold-dark);margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em;}
.blog-body h3{font-size:1rem;font-weight:800;color:var(--navy);margin-bottom:9px;line-height:1.4;}
.blog-body p{font-size:.88rem;color:#64748b;line-height:1.7;margin-bottom:14px;}
.blog-link{font-size:.82rem;font-weight:700;color:var(--gold-dark);display:inline-flex;align-items:center;gap:5px;transition:all .2s;}
.blog-link:hover{gap:8px;}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .stats-band-inner{grid-template-columns:repeat(2,1fr);}
  .why-grid{grid-template-columns:1fr 1fr;}
  .news-layout{grid-template-columns:1fr;}
  .events-grid{grid-template-columns:1fr 1fr;}
  .prog-grid{grid-template-columns:repeat(2,1fr);}
  .blog-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:768px){
  .stats-band-inner{grid-template-columns:repeat(2,1fr);}
  .why-grid,.blog-grid,.testi-grid{grid-template-columns:1fr;}
  .events-grid{grid-template-columns:1fr;}
  .cta-banner{padding:60px 0;}
  .prog-grid{grid-template-columns:1fr;}
  .news-layout{grid-template-columns:1fr;}
  .news-thumb{height:220px;}
}
@media(max-width:480px){
  .stats-band-inner{grid-template-columns:1fr 1fr;}
  .stats-item{padding:28px 12px;}
  .why-grid{grid-template-columns:1fr;}
  .prog-grid{grid-template-columns:1fr;}
  .blog-grid{grid-template-columns:1fr;}
  .events-grid{grid-template-columns:1fr;}
}
@endsection

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────── --}}
<section class="hero">
    @if($hasSlideshow)
    <div class="hero-slides" id="heroSlides">
        @foreach($heroBgImages as $i => $img)
        <div class="hero-slide{{ $i === 0 ? ' active' : '' }}" style="background-image:url('{{ $img }}');"></div>
        @endforeach
    </div>
    @endif

    @if($heroBgType === 'video' && $site->hero_bg_video_url)
        @php
            $videoUrl  = $site->hero_bg_video_url;
            $isYoutube = str_contains($videoUrl,'youtube.com') || str_contains($videoUrl,'youtu.be');
            if ($isYoutube) { preg_match('/(?:v=|youtu\.be\/|embed\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $m); $ytId = $m[1] ?? ''; }
        @endphp
        @if($isYoutube && !empty($ytId))
        <div id="yt-hero-wrap" style="position:absolute;inset:0;overflow:hidden;z-index:0;pointer-events:none;"><div id="yt-hero-player"></div></div>
        <script>
            window._ytHeroId='{{ $ytId }}';
            function onYouTubeIframeAPIReady(){new YT.Player('yt-hero-player',{videoId:window._ytHeroId,playerVars:{autoplay:1,mute:1,loop:1,playlist:window._ytHeroId,controls:0,showinfo:0,rel:0,modestbranding:1,iv_load_policy:3,disablekb:1,fs:0},events:{onReady:function(e){e.target.mute();e.target.playVideo();}}})}
            (function(){var t=document.createElement('script');t.src='https://www.youtube.com/iframe_api';document.head.appendChild(t);})();
        </script>
        <style>#yt-hero-player{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:100vw;height:56.25vw;min-height:100vh;min-width:177.78vh;pointer-events:none;}</style>
        @else
        <video class="hero-vid-direct" autoplay muted loop playsinline preload="auto" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);min-width:100%;min-height:100%;width:auto;height:auto;object-fit:cover;z-index:0;pointer-events:none;">
            <source src="{{ $videoUrl }}" type="video/mp4">
        </video>
        @endif
    @endif

    <div class="hero-overlay"></div>
    <div class="hero-scrim"></div>
    <div class="hero-noise"></div>

    {{-- Prev/Next arrows --}}
    @if($hasSlideshow && count($heroBgImages) > 1)
    <button class="hero-arrow hero-arrow-prev" id="heroPrev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
    <button class="hero-arrow hero-arrow-next" id="heroNext" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
    @endif

    <div class="hero-inner">
        {{-- Pill badge --}}
        <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            {{ $site->hero_eyebrow ?? $site->site_name ?? 'Welcome' }}
        </div>

        @if($hasSlideTexts)
        {{-- Fixed-height container so buttons never jump --}}
        <div class="hero-text-wrap" id="heroTextSlides">
            @foreach($slideTexts as $si => $st)
            @if(!empty($st['title']))
            <div class="hero-slide-text{{ $si === 0 ? ' active' : '' }}" data-slide="{{ $si }}">
                <h1>{!! $st['title'] !!}</h1>
                @if(!empty($st['subtitle']))<p class="hero-desc">{{ $st['subtitle'] }}</p>@endif
            </div>
            @endif
            @endforeach
        </div>
        @else
        <div class="hero-static">
            <h1>{!! $site->hero_title ?? 'Nurturing Young Minds for a <em>Bright Future</em>' !!}</h1>
            <p class="hero-desc">{{ $site->hero_subtitle ?? 'A premier learning environment where every student is known, loved and inspired.' }}</p>
        </div>
        @endif

        {{-- 3-button CTA row --}}
        <div class="hero-ctas">
            <a href="{{ wu('apply') }}" class="hero-btn-primary">
                {{ $site->hero_cta_primary_text ?? 'Apply Now' }} <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ wu('admissions') }}" class="hero-btn-secondary">
                {{ $site->hero_cta_secondary_text ?? 'Explore Admissions' }}
            </a>
            @if(!empty($site->contact_phone))
            <a href="tel:{{ $site->contact_phone }}" class="hero-btn-secondary">
                <i class="fas fa-phone-alt" style="color:var(--gold)"></i> {{ $site->contact_phone }}
            </a>
            @endif
        </div>
    </div>

    {{-- Slide dots bottom-left --}}
    @if($hasSlideshow && count($heroBgImages) > 1)
    <div class="hero-nav" id="heroDots">
        @foreach($heroBgImages as $i => $img)
        <div class="hero-dot{{ $i === 0 ? ' active' : '' }}" data-index="{{ $i }}"></div>
        @endforeach
    </div>
    @endif
</section>
</section>
@if($hasSlideshow && count($heroBgImages) > 1)
<script>
(function(){
    var slides    = document.querySelectorAll('#heroSlides .hero-slide');
    var textSls   = document.querySelectorAll('#heroTextSlides .hero-slide-text');
    var dots      = document.querySelectorAll('#heroDots .hero-dot');
    var prev      = document.getElementById('heroPrev');
    var next      = document.getElementById('heroNext');
    if (!slides.length) return;
    var cur = 0, total = slides.length, timer;

    function goTo(n) {
        slides[cur].classList.remove('active');
        if (textSls.length) textSls[cur % textSls.length].classList.remove('active');
        if (dots.length)    dots[cur].classList.remove('active');
        cur = (n + total) % total;
        slides[cur].classList.add('active');
        if (textSls.length) textSls[cur % textSls.length].classList.add('active');
        if (dots.length)    dots[cur].classList.add('active');
    }

    function startTimer() { timer = setInterval(function(){ goTo(cur + 1); }, 8000); }
    function resetTimer()  { clearInterval(timer); startTimer(); }

    if (prev) prev.addEventListener('click', function(){ goTo(cur - 1); resetTimer(); });
    if (next) next.addEventListener('click', function(){ goTo(cur + 1); resetTimer(); });
    dots.forEach(function(d, i){ d.addEventListener('click', function(){ goTo(i); resetTimer(); }); });

    startTimer();
})();
</script>
@endif

{{-- ── Stats Band ───────────────────────────────────────────────────── --}}
<section class="stats-band">
    <div class="stats-band-inner">
        @php $heroStats2 = $site->stats ?? [['val'=>'500+','label'=>'Students Enrolled'],['val'=>'40+','label'=>'Expert Lecturers'],['val'=>'15+','label'=>'Academic Programs'],['val'=>'10+','label'=>'Years of Excellence']]; @endphp
        @foreach($heroStats2 as $s)
        <div class="stats-item reveal">
            <span class="stats-val">{{ $s['val'] }}</span>
            <span class="stats-label">{{ $s['label'] }}</span>
        </div>
        @endforeach
    </div>
</section>

{{-- ── Why Choose Us ────────────────────────────────────────────────── --}}
@php
$whyFeatures = $site->why_features ?? [
    ['icon'=>'fa-award','title'=>'Academic Excellence','desc'=>'Our rigorous curriculum is built on proven teaching methods that deliver outstanding results year after year.'],
    ['icon'=>'fa-users','title'=>'Expert Faculty','desc'=>'Qualified, experienced lecturers and teachers dedicated to guiding every student to their full potential.'],
    ['icon'=>'fa-shield-alt','title'=>'Safe & Supportive','desc'=>'A secure, inclusive environment where every student feels valued, respected, and ready to learn.'],
    ['icon'=>'fa-flask','title'=>'Modern Facilities','desc'=>'Well-equipped classrooms, laboratories, and learning spaces designed for 21st-century education.'],
    ['icon'=>'fa-globe','title'=>'Holistic Development','desc'=>'Beyond academics — we nurture character, leadership, sports, arts, and community values.'],
    ['icon'=>'fa-handshake','title'=>'Community & Family','desc'=>'A strong partnership between school, parents, and community that supports every learner\'s journey.'],
];
@endphp
<section class="section why">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->why_eyebrow ?? 'Why Choose Us' }}</span>
      <h2>{{ $site->why_title ?? 'Education That Goes Beyond the Classroom' }}</h2>
      <p>{{ $site->why_subtitle ?? 'We combine academic rigour with holistic development to prepare students for life.' }}</p>
    </div>
    <div class="why-grid">
      @foreach($whyFeatures as $f)
      <div class="why-card reveal">
        <div class="why-ico"><i class="fas {{ $f['icon'] ?? 'fa-star' }}"></i></div>
        <div class="why-body">
          <h3>{{ $f['title'] }}</h3>
          <p>{{ $f['desc'] }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── Programs ─────────────────────────────────────────────────────── --}}
@if($programs->count())
<section class="section programs-sec" style="background:#fff;">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->programs_eyebrow ?? 'Our Programs' }}</span>
      <h2>{{ $site->programs_title ?? 'Programs Designed for Every Learner' }}</h2>
      <p>{{ $site->programs_subtitle ?? 'From foundational studies to professional training — a program for every goal.' }}</p>
    </div>
    <div class="prog-grid">
      @foreach($programs->take(6) as $i => $prog)
      <div class="prog-card reveal" style="transition-delay:{{ $loop->index * 0.07 }}s;">
        <div class="prog-head">
          <div class="prog-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
          <h3>{{ $prog->name }}</h3>
          <p>{{ ($prog->duration ?? null) ?: (($prog->level ?? null) ?: '') }}</p>
        </div>
        <div class="prog-body">
          <p>{{ Str::limit($prog->description ?? 'A comprehensive programme designed to equip students with the knowledge and skills needed for success.', 110) }}</p>
          <a href="{{ wu('academics') }}" class="prog-link">{{ $site->home_explore_text ?? 'Explore' }} <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      @endforeach
    </div>
    @if($programs->count() > 6)
    <div style="text-align:center;margin-top:40px;">
      <a href="{{ wu('academics') }}" class="btn btn-primary"><i class="fas fa-th-large"></i> {{ $site->home_view_all_programs_text ?? 'View All Programs' }}</a>
    </div>
    @endif
  </div>
</section>
@endif

{{-- ── News & Blog ──────────────────────────────────────────────────── --}}
@if($posts->count())
<section class="section news-sec">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->blog_eyebrow ?? 'Latest News' }}</span>
      <h2>{{ $site->blog_title ?? 'News & Updates' }}</h2>
      <p>{{ $site->blog_subtitle ?? 'Stay informed with the latest news, announcements and stories from our school.' }}</p>
    </div>
    @if($posts->count() === 1)
    {{-- Single post — full width --}}
    <div class="news-main reveal">
      @php $post = $posts->first(); @endphp
      <div class="news-thumb">
        @if($post->featured_image_path)<img src="{{ img_url($post->featured_image_path) }}" alt="{{ $post->title }}">@endif
        <span class="news-cat-badge">{{ $site->home_news_badge ?? 'News' }}</span>
      </div>
      <div class="news-body">
        <div class="news-date">{{ $post->created_at->format('M d, Y') }}</div>
        <h3>{{ $post->title }}</h3>
        <p>{{ Str::limit($post->excerpt ?? $post->content, 150) }}</p>
        <a href="{{ wu('blog', '/' . $post->slug) }}" class="news-link">{{ $site->home_read_more_text ?? 'Read more' }} <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
    @else
    <div class="news-layout">
      {{-- Main featured post --}}
      <div class="news-main reveal">
        @php $mainPost = $posts->first(); @endphp
        <div class="news-thumb">
          @if($mainPost->featured_image_path)<img src="{{ img_url($mainPost->featured_image_path) }}" alt="{{ $mainPost->title }}">@endif
          <span class="news-cat-badge">{{ $site->home_news_badge ?? 'News' }}</span>
        </div>
        <div class="news-body">
          <div class="news-date">{{ $mainPost->created_at->format('M d, Y') }}</div>
          <h3>{{ $mainPost->title }}</h3>
          <p>{{ Str::limit($mainPost->excerpt ?? $mainPost->content, 150) }}</p>
          <a href="{{ wu('blog', '/' . $mainPost->slug) }}" class="news-link">{{ $site->home_read_more_text ?? 'Read more' }} <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      {{-- Side posts --}}
      <div class="news-side">
        @foreach($posts->skip(1)->take(3) as $post)
        <a href="{{ wu('blog', '/' . $post->slug) }}" class="news-side-item reveal">
          <div class="news-side-img">
            @if($post->featured_image_path)<img src="{{ img_url($post->featured_image_path) }}" alt="{{ $post->title }}">@endif
          </div>
          <div class="news-side-body">
            <div class="news-date">{{ $post->created_at->format('M d, Y') }}</div>
            <h4>{{ $post->title }}</h4>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</section>
@endif

{{-- ── Events ───────────────────────────────────────────────────────── --}}
@if($events->count())
<section class="events-sec">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->events_eyebrow ?? 'School Calendar' }}</span>
      <h2>{{ $site->events_title ?? 'Upcoming Events' }}</h2>
      <p>{{ $site->events_subtitle ?? 'Mark your calendar — exciting events happening at our school.' }}</p>
    </div>
    <div class="events-grid">
      @foreach($events as $event)
      @php
        try { $evDate = \Carbon\Carbon::parse($event->start_date ?? $event->date); } catch(\Throwable $e) { $evDate = now(); }
      @endphp
      <div class="event-card reveal" style="transition-delay:{{ $loop->index * 0.08 }}s;">
        <div class="event-img">
          @if(!empty($event->image_path))
          <img src="{{ img_url($event->image_path) }}" alt="{{ $event->title }}" loading="lazy">
          @endif
          <div class="event-date-box">
            <span class="edb-day">{{ $evDate->format('d') }}</span>
            <span class="edb-mon">{{ $evDate->format('M') }}</span>
          </div>
        </div>
        <div class="event-body">
          <div class="event-info">
            <h4>{{ $event->title }}</h4>
            @if($event->description)<p>{{ Str::limit($event->description, 90) }}</p>@endif
          </div>
          @if(!empty($event->location))
          <p class="event-loc"><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</p>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ── Testimonials ─────────────────────────────────────────────────── --}}
@if($testimonials->count())
<section class="section testi-section">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);">{{ $site->testimonials_eyebrow ?? 'Testimonials' }}</span>
      <h2 style="color:var(--hero-text);">{{ $site->testimonials_title ?? 'What Our Community Says' }}</h2>
      <p style="color:var(--hero-text-muted);">{{ $site->testimonials_subtitle ?? 'Hear from students, parents and alumni about their experience.' }}</p>
    </div>
    <div class="testi-grid">
      @foreach($testimonials as $t)
      <div class="testi-card reveal">
        <div class="testi-stars">{{ str_repeat('★', min(5, $t->rating ?? 5)) }}{{ str_repeat('☆', max(0, 5 - ($t->rating ?? 5))) }}</div>
        <p class="testi-text">"{{ $t->message }}"</p>
        <div class="testi-author">
          <div class="testi-avatar">{{ strtoupper(substr($t->parent_name ?? $t->name ?? 'P', 0, 1)) }}</div>
          <div>
            <div class="testi-name">{{ $t->parent_name ?? $t->name }}</div>
            @if(!empty($t->child_name))<div class="testi-role">Parent of {{ $t->child_name }}</div>@endif
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ── CTA Banner ───────────────────────────────────────────────────── --}}
<section class="cta-banner">
  <div class="container cta-banner-inner">
    <h2>{{ $site->cta_title ?? 'Ready to Begin Your Journey?' }}</h2>
    <p>{{ $site->cta_subtitle ?? 'Applications are open. Join our community of learners and achievers today.' }}</p>
    <div class="cta-banner-btns">
      <a href="{{ wu('apply') }}" class="btn btn-navy btn-lg"><i class="fas fa-file-alt"></i> {{ $site->cta_primary_text ?? 'Apply Now' }}</a>
      <a href="{{ wu('contact') }}" class="btn btn-outline-navy btn-lg"><i class="fas fa-envelope"></i> {{ $site->cta_secondary_text ?? 'Contact Us' }}</a>
    </div>
  </div>
</section>

@endsection

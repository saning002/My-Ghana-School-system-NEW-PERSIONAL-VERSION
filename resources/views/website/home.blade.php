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
            $t = trim((string)($st['title']    ?? ''));
            $s = trim((string)($st['subtitle'] ?? ''));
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

/* ── HERO ── */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;{{ $heroBg }}}
.hero-video,.hero-vid-direct{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);min-width:100%;min-height:100%;width:auto;height:auto;object-fit:cover;z-index:0;}
iframe.hero-video{width:100vw;height:56.25vw;min-height:100vh;min-width:177.78vh;border:0;}
/* Layer 1 — brand colour tint (configured by slider) */
.hero-overlay{position:absolute;inset:0;background:rgba({{ $secR }},{{ $secG }},{{ $secB }},{{ $overlayOp }});z-index:1;pointer-events:none;transition:opacity .8s ease;}
/* Layer 2 — directional scrim: dark at bottom-left (where text lives), clear at top-right */
.hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;
  background:linear-gradient(
    135deg,
    rgba(0,0,0,.72) 0%,
    rgba(0,0,0,.55) 30%,
    rgba(0,0,0,.18) 65%,
    rgba(0,0,0,0)   100%
  );}
/* Layer 3 — text shadow on all hero text so individual letters are always crisp */
.hero-inner{position:relative;z-index:10;}
.hero h1,.hero .hero-desc,.hero .hero-eyebrow{text-shadow:0 2px 12px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.7);}
.hero .btn{filter:drop-shadow(0 2px 8px rgba(0,0,0,.45));}
/* ── Multi-image slideshow ── */
.hero-slides{position:absolute;inset:0;z-index:0;}
.hero-slide{position:absolute;inset:0;background-size:cover;background-position:center;background-repeat:no-repeat;opacity:0;transition:opacity 1.6s ease-in-out;}
.hero-slide.active{opacity:1;}
/* ── Per-slide text crossfade ── */
.hero-slide-text{position:absolute;width:100%;opacity:0;transition:opacity 1.4s ease-in-out;pointer-events:none;}
.hero-slide-text.active{opacity:1;pointer-events:auto;}
.hero-noise{position:absolute;inset:0;opacity:.03;z-index:2;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");}
.hero-glow{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;z-index:2;}
.hero-glow-1{width:560px;height:560px;background:rgba(233,164,34,.12);top:-100px;right:-60px;}
.hero-glow-2{width:400px;height:400px;background:rgba(30,77,183,.16);bottom:-80px;left:-60px;}
.hero-inner{position:relative;z-index:10;margin:0 auto;padding:60px 28px 60px;display:grid;grid-template-columns:{{ $gridCols }};gap:72px;align-items:center;{{ $innerCss }}}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:{{ $eyebrowBg }};color:{{ $eyebrowTxt }};padding:6px 16px;border-radius:100px;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:22px;}
.hero h1{font-size:clamp(2.2rem,4.5vw,4rem);font-weight:900;color:var(--hero-text);line-height:1.08;margin-bottom:22px;letter-spacing:-.03em;}
.hero h1 em{font-style:normal;color:var(--gold);}
.hero-desc{font-size:1.05rem;color:var(--hero-text-muted);line-height:1.82;margin-bottom:36px;max-width:460px;{{ $descExtra }}}
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;{{ $ctasCss }}}
.hero-stats{display:flex;gap:36px;flex-wrap:wrap;padding-top:32px;border-top:1px solid var(--hero-border);{{ $statsCss }}}
.hero-stat strong{display:block;font-size:2.4rem;font-weight:900;color:var(--gold);line-height:1;}
.hero-stat span{font-size:.72rem;color:var(--hero-text-faint);margin-top:4px;display:block;text-transform:uppercase;letter-spacing:.08em;}
.hero-panel{flex-direction:column;gap:14px;{{ $panelShow }}}
.hero-card{background:var(--hero-text-faint);border:1px solid var(--hero-border);border-radius:20px;padding:22px;backdrop-filter:blur(12px);}
.hero-card-label{font-size:.72rem;font-weight:700;color:var(--hero-text-faint);text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px;}
.hero-card-value{font-size:1.05rem;font-weight:700;color:var(--hero-text);}
.hero-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.hero-mini{background:var(--hero-text-faint);border:1px solid var(--hero-border);border-radius:16px;padding:18px;text-align:center;backdrop-filter:blur(12px);}
.hero-mini-val{font-size:1.6rem;font-weight:900;color:var(--gold);line-height:1;}
.hero-mini-label{font-size:.72rem;color:var(--hero-text-faint);margin-top:6px;text-transform:uppercase;letter-spacing:.06em;}
/* ── Mobile hero ── */
@media(max-width:768px){
  .hero{min-height:100svh;align-items:flex-end;padding-bottom:0;}
  .hero-inner{grid-template-columns:1fr!important;gap:28px!important;padding:100px 20px 48px!important;text-align:center!important;}
  .hero h1{font-size:clamp(1.9rem,7vw,2.8rem);}
  .hero-desc{margin-left:auto;margin-right:auto;max-width:100%!important;font-size:.97rem;}
  .hero-ctas{justify-content:center!important;}
  .hero-panel{display:none!important;}
  .hero-glow-1,.hero-glow-2{display:none;}
  .hero-slide-text{position:static!important;}
}

/* ── STATS BAND ── */
.stats-band{padding:0;background:#fff;}
.stats-band-inner{background:{{ $themeSecondary }};display:grid;grid-template-columns:repeat(4,1fr);}
.stats-item{text-align:center;padding:44px 20px;border-right:1px solid var(--hero-border);}
.stats-item:last-child{border-right:none;}
.stats-val{font-size:clamp(2.2rem,3.5vw,3rem);font-weight:900;color:var(--gold);display:block;line-height:1;}
.stats-label{font-size:.75rem;color:var(--hero-text-muted);text-transform:uppercase;letter-spacing:.12em;margin-top:8px;display:block;}

/* ── WHY CHOOSE US — clean corporate cards ── */
.why{background:#f8fafc;}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.why-card{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:30px 28px;transition:border-color .2s, box-shadow .2s;display:flex;flex-direction:column;position:relative;}
.why-card:hover{border-color:#cbd5e1;box-shadow:0 8px 24px rgba(15,23,42,.07);}
.why-card::before{content:'';position:absolute;top:0;left:28px;width:36px;height:3px;background:var(--gold);border-radius:0 0 2px 2px;}
.why-ico{width:44px;height:44px;border-radius:8px;background:var(--gold-pale);display:flex;align-items:center;justify-content:center;margin-bottom:18px;}
.why-ico i{color:var(--gold-dark);font-size:1.05rem;}
.why-body h3{font-size:1rem;font-weight:800;color:var(--navy);margin-bottom:9px;letter-spacing:-.01em;}
.why-body p{font-size:.88rem;color:#64748b;line-height:1.75;}

/* ── PROGRAMS ── */
.programs-sec{background:#fff;}
.prog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;}
.prog-card{border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;background:#fff;transition:all .25s;}
.prog-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.prog-head{padding:28px 24px 22px;background:linear-gradient(140deg,{{ $themeSecondary }} 0%,{{ $themeNavBg }} 100%);position:relative;overflow:hidden;}
.prog-head::after{content:'';position:absolute;bottom:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04);}
.prog-num{font-size:3.5rem;font-weight:900;color:rgba(233,164,34,.2);line-height:1;margin-bottom:4px;}
.prog-head h3{font-size:1.1rem;font-weight:800;color:var(--hero-text);margin-bottom:4px;position:relative;}
.prog-head p{font-size:.8rem;color:var(--hero-text-muted);position:relative;}
.prog-body{padding:20px 24px 26px;}
.prog-body p{font-size:.88rem;color:#64748b;line-height:1.75;margin-bottom:16px;}
.prog-link{font-size:.82rem;font-weight:700;color:var(--gold-dark);display:inline-flex;align-items:center;gap:6px;transition:all .2s;}
.prog-link:hover{gap:9px;}

/* ── NEWS & EVENTS ── */
.news-sec{background:#f8fafc;}
.news-layout{display:grid;grid-template-columns:1.6fr 1fr;gap:28px;}
.news-main{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;transition:all .25s;}
.news-main:hover{transform:translateY(-4px);box-shadow:0 16px 40px rgba(0,0,0,.1);}
.news-thumb{height:260px;overflow:hidden;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});position:relative;}
.news-thumb img{width:100%;height:100%;object-fit:cover;}
.news-cat-badge{position:absolute;top:14px;left:14px;background:var(--gold);color:{{ $themeSecondary }};font-size:.65rem;font-weight:800;padding:4px 12px;border-radius:100px;text-transform:uppercase;letter-spacing:.08em;}
.news-body{padding:24px;}
.news-date{font-size:.72rem;font-weight:700;color:var(--gold-dark);margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em;}
.news-body h3{font-size:1.1rem;font-weight:800;color:var(--navy);margin-bottom:10px;line-height:1.35;}
.news-body p{font-size:.9rem;color:#64748b;line-height:1.7;margin-bottom:14px;}
.news-link{font-size:.82rem;font-weight:700;color:var(--gold-dark);display:inline-flex;align-items:center;gap:5px;transition:all .2s;}
.news-link:hover{gap:8px;}
.news-side{display:flex;flex-direction:column;gap:14px;}
.news-side-item{background:#fff;border-radius:16px;overflow:hidden;border:1px solid #e8edf4;display:flex;transition:all .2s;}
.news-side-item:hover{border-color:var(--gold);box-shadow:0 4px 20px rgba(0,0,0,.08);}
.news-side-img{width:88px;min-height:88px;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});flex-shrink:0;overflow:hidden;}
.news-side-img img{width:100%;height:100%;object-fit:cover;}
.news-side-body{padding:14px;}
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
  .hero-inner{grid-template-columns:1fr!important;gap:40px!important;}
  .hero-panel{display:none!important;}
  .stats-band-inner{grid-template-columns:repeat(2,1fr);}
  .why-grid{grid-template-columns:1fr 1fr;}
  .news-layout{grid-template-columns:1fr;}
  .events-grid{grid-template-columns:1fr 1fr;}
  .prog-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:768px){
  .hero-inner{padding:100px 18px 64px!important;}
  .hero h1{font-size:clamp(1.9rem,7vw,2.6rem);}
  .stats-band-inner{grid-template-columns:repeat(2,1fr);}
  .why-grid,.blog-grid,.testi-grid{grid-template-columns:1fr;}
  .events-grid{grid-template-columns:1fr;}
  .cta-banner{padding:60px 0;}
  .prog-grid{grid-template-columns:1fr;}
}
@media(max-width:480px){
  .hero-inner{padding:88px 16px 52px!important;}
  .hero h1{font-size:1.75rem;}
  .hero-ctas{flex-direction:column;}
  .hero-ctas .btn{width:100%;justify-content:center;}
  .stats-band-inner{grid-template-columns:1fr 1fr;}
  .stats-item{padding:28px 12px;}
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
            <source src="{{ $videoUrl }}" type="video/webm">
        </video>
        @endif
    @endif
    <div class="hero-overlay"></div>
    <div class="hero-scrim"></div>
    <div class="hero-noise"></div>
    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>

    <div class="hero-inner">
        <div>
            <div class="hero-eyebrow">
                <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $eyebrowDot }};margin-right:4px;animation:blink 1.6s ease-in-out infinite;"></span>
                {{ $site->hero_eyebrow ?? 'Welcome to ' . $site->site_name }}
            </div>

            @if($hasSlideTexts)
            {{-- Per-slide titles — stacked, crossfaded by JS --}}
            <div id="heroTextSlides" style="position:relative;min-height:1em;">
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
            <h1>{!! $site->hero_title ?? 'Nurturing Young Minds for a <em>Bright Future</em>' !!}</h1>
            <p class="hero-desc">{{ $site->hero_subtitle ?? 'A premier learning environment where every child thrives through play-based education, expert care, and endless possibilities.' }}</p>
            @endif

            @if($showCtasBool ?? true)
            <div class="hero-ctas">
                <a href="{{ wu('apply') }}" class="btn btn-primary"><i class="fas fa-graduation-cap"></i> {{ $site->hero_cta_primary_text ?? 'Apply Now' }}</a>
                <a href="{{ wu('about') }}" class="btn btn-outline"><i class="fas fa-arrow-right"></i> {{ $site->hero_cta_secondary_text ?? 'Learn More' }}</a>
            </div>
            @endif
            {{-- Stats removed from hero — shown in the stats band below instead --}}
        </div>

        <div class="hero-panel">
            <div class="hero-card">
                <div class="hero-card-label">{{ $site->hero_panel_title ?? 'Why Choose Us' }}</div>
                <div class="hero-card-value" style="font-size:1.15rem;line-height:1.4;">{{ $site->hero_panel_subtitle ?? 'Excellence in education, holistic development, and a community that cares.' }}</div>
            </div>
            <div class="hero-grid-2">
                @php $heroMinis = $site->hero_minis ?? [['val'=>'98%','label'=>'Satisfaction'],['val'=>'5:1','label'=>'Teacher Ratio'],['val'=>'24/7','label'=>'Support'],['val'=>'Safe','label'=>'Environment']]; @endphp
                @foreach($heroMinis as $mini)
                <div class="hero-mini"><div class="hero-mini-val">{{ $mini['val'] }}</div><div class="hero-mini-label">{{ $mini['label'] }}</div></div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@if($hasSlideshow && count($heroBgImages) > 1)
<script>
(function(){
    var slides = document.querySelectorAll('#heroSlides .hero-slide');
    if (!slides.length) return;
    var textSlides = document.querySelectorAll('#heroTextSlides .hero-slide-text');
    var cur = 0, total = slides.length;
    setInterval(function(){
        slides[cur].classList.remove('active');
        if (textSlides.length) textSlides[cur % textSlides.length].classList.remove('active');
        cur = (cur + 1) % total;
        slides[cur].classList.add('active');
        if (textSlides.length) textSlides[cur % textSlides.length].classList.add('active');
    }, 8000);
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

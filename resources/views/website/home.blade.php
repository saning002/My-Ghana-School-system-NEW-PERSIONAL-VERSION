@extends('website.layout')
@section('page_title','Welcome')
@section('meta_description', $site->tagline ?? 'A nurturing, joyful environment where every child thrives.')

@section('extra_css')
@php
$heroBgType = $site->hero_bg_type   ?? 'default';
$heroLayout = $site->hero_layout    ?? 'split';
$rawOpacity = (int)($site->hero_overlay_opacity ?? 0);
$wt = $site->websiteTheme;
$themePrimary   = $wt['primary']   ?? '#e9a422';
$themeSecondary = $wt['secondary'] ?? '#0a1f44';
$themeNavBg     = $wt['navBg']     ?? '#0a1f44';
if (in_array($heroBgType, ['image','video'])) { $overlayOp = $rawOpacity / 100; } else { $overlayOp = 0; }
if ($heroBgType === 'solid') {
    $heroBg = 'background:' . ($site->hero_bg_solid_color ?? $themeSecondary) . ';';
} elseif ($heroBgType === 'gradient') {
    $via  = $site->hero_gradient_via ? ',' . $site->hero_gradient_via : '';
    $heroBg = 'background:linear-gradient(' . ($site->hero_gradient_angle ?? 150) . 'deg,' . ($site->hero_gradient_from ?? $themeSecondary) . $via . ',' . ($site->hero_gradient_to ?? $themeNavBg) . ');';
} elseif ($heroBgType === 'glassmorphism') {
    $heroBg = 'background:linear-gradient(' . ($site->hero_gradient_angle ?? 135) . 'deg,' . ($site->hero_gradient_from ?? $themeSecondary) . '80,' . ($site->hero_gradient_to ?? $themeNavBg) . 'c0);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);';
} elseif ($heroBgType === 'image' && $site->hero_bg_image) {
    $imgUrl = img_url($site->hero_bg_image);
    $heroBg = $imgUrl ? 'background:url(' . $imgUrl . ') center/cover no-repeat;' : 'background:linear-gradient(150deg,' . $themeSecondary . ' 0%,' . $themeNavBg . ' 100%);';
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
.hero-overlay{position:absolute;inset:0;background:rgba(0,0,0,{{ $overlayOp }});z-index:1;pointer-events:none;}
.hero-noise{position:absolute;inset:0;opacity:.03;z-index:2;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");}
.hero-glow{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;z-index:2;}
.hero-glow-1{width:560px;height:560px;background:rgba(233,164,34,.12);top:-100px;right:-60px;}
.hero-glow-2{width:400px;height:400px;background:rgba(30,77,183,.16);bottom:-80px;left:-60px;}
.hero-inner{position:relative;z-index:10;margin:0 auto;padding:120px 28px 80px;display:grid;grid-template-columns:{{ $gridCols }};gap:72px;align-items:center;{{ $innerCss }}}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(233,164,34,.12);border:1px solid rgba(233,164,34,.3);color:var(--gold);padding:6px 16px;border-radius:100px;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:22px;}
.hero h1{font-size:clamp(2.4rem,5vw,4.2rem);font-weight:900;color:#fff;line-height:1.08;margin-bottom:22px;letter-spacing:-.03em;}
.hero h1 em{font-style:normal;color:var(--gold);}
.hero-desc{font-size:1.08rem;color:rgba(255,255,255,.65);line-height:1.82;margin-bottom:36px;max-width:460px;{{ $descExtra }}}
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:52px;{{ $ctasCss }}}
.hero-stats{display:flex;gap:36px;flex-wrap:wrap;padding-top:32px;border-top:1px solid rgba(255,255,255,.12);{{ $statsCss }}}
.hero-stat strong{display:block;font-size:2.4rem;font-weight:900;color:var(--gold);line-height:1;}
.hero-stat span{font-size:.72rem;color:rgba(255,255,255,.45);margin-top:4px;display:block;text-transform:uppercase;letter-spacing:.08em;}
.hero-panel{flex-direction:column;gap:14px;{{ $panelShow }}}
.hero-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:22px;backdrop-filter:blur(12px);}
.hero-card-label{font-size:.72rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px;}
.hero-card-value{font-size:1.05rem;font-weight:700;color:#fff;}
.hero-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.hero-mini{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:18px;text-align:center;backdrop-filter:blur(12px);}
.hero-mini-val{font-size:1.6rem;font-weight:900;color:var(--gold);line-height:1;}
.hero-mini-label{font-size:.72rem;color:rgba(255,255,255,.45);margin-top:6px;text-transform:uppercase;letter-spacing:.06em;}

/* ── STATS BAND ── */
.stats-band{padding:0;background:#fff;}
.stats-band-inner{background:{{ $themeSecondary }};display:grid;grid-template-columns:repeat(4,1fr);}
.stats-item{text-align:center;padding:44px 20px;border-right:1px solid rgba(255,255,255,.08);}
.stats-item:last-child{border-right:none;}
.stats-val{font-size:clamp(2.2rem,3.5vw,3rem);font-weight:900;color:var(--gold);display:block;line-height:1;}
.stats-label{font-size:.75rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.12em;margin-top:8px;display:block;}

/* ── WHY CHOOSE US ── */
.why{background:#f8fafc;}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;}
.why-card{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 2px 16px rgba(0,0,0,.06);border:1px solid #e8edf4;transition:all .25s;display:flex;flex-direction:column;}
.why-card:hover{transform:translateY(-6px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.why-card-accent{height:4px;background:linear-gradient(90deg,var(--gold),var(--gold-dark));}
.why-icon{width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,{{ $themeSecondary }},{{ $themeNavBg }});display:flex;align-items:center;justify-content:center;margin:28px 28px 0;font-size:1.4rem;color:var(--gold);}
.why-body{padding:20px 28px 32px;flex:1;}
.why-body h3{font-size:1.05rem;font-weight:800;color:var(--navy);margin-bottom:10px;}
.why-body p{font-size:.9rem;color:#64748b;line-height:1.75;}

/* ── PROGRAMS ── */
.programs-sec{background:#fff;}
.prog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;}
.prog-card{border-radius:20px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.07);border:1px solid #e8edf4;background:#fff;transition:all .25s;}
.prog-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.prog-head{padding:28px 24px 22px;background:linear-gradient(140deg,{{ $themeSecondary }} 0%,{{ $themeNavBg }} 100%);position:relative;overflow:hidden;}
.prog-head::after{content:'';position:absolute;bottom:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04);}
.prog-num{font-size:3.5rem;font-weight:900;color:rgba(233,164,34,.2);line-height:1;margin-bottom:4px;}
.prog-head h3{font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:4px;position:relative;}
.prog-head p{font-size:.8rem;color:rgba(255,255,255,.5);position:relative;}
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
.events-sec .section-header h2{color:#fff;}
.events-sec .section-header p{color:rgba(255,255,255,.55);}
.events-sec .eyebrow{background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);}
.events-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.event-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:24px;display:flex;gap:18px;align-items:flex-start;transition:all .2s;}
.event-card:hover{background:rgba(255,255,255,.12);transform:translateY(-3px);}
.event-date-box{flex-shrink:0;width:52px;text-align:center;background:var(--gold);border-radius:12px;padding:8px 6px;color:{{ $themeSecondary }};}
.event-date-box .edb-day{display:block;font-size:1.5rem;font-weight:900;line-height:1;}
.event-date-box .edb-mon{display:block;font-size:.6rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;}
.event-info h4{font-size:.92rem;font-weight:700;color:#fff;margin-bottom:5px;line-height:1.35;}
.event-info p{font-size:.78rem;color:rgba(255,255,255,.5);line-height:1.5;}
.event-loc{font-size:.72rem;color:rgba(255,255,255,.35);margin-top:6px;display:flex;align-items:center;gap:5px;}

/* ── TESTIMONIALS ── */
.testi-section{background:linear-gradient(160deg,{{ $themeSecondary }} 0%,{{ $themeNavBg }} 100%);}
.testi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;}
.testi-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:24px;padding:30px;transition:all .25s;display:flex;flex-direction:column;}
.testi-card:hover{background:rgba(255,255,255,.1);transform:translateY(-4px);}
.testi-stars{color:var(--gold);font-size:.9rem;letter-spacing:3px;margin-bottom:16px;}
.testi-text{font-size:.95rem;color:rgba(255,255,255,.8);line-height:1.82;margin-bottom:24px;font-style:italic;flex:1;}
.testi-author{display:flex;align-items:center;gap:14px;padding-top:20px;border-top:1px solid rgba(255,255,255,.08);}
.testi-avatar{width:48px;height:48px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:900;color:{{ $themeSecondary }};font-size:1.1rem;flex-shrink:0;overflow:hidden;}
.testi-avatar img{width:100%;height:100%;object-fit:cover;}
.testi-name{font-size:.92rem;font-weight:800;color:#fff;}
.testi-role{font-size:.75rem;color:rgba(255,255,255,.45);margin-top:2px;}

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

{{-- ── Tagline / Announcement bar ──────────────────────────────────── --}}
@if(!empty($site->tagline))
<div style="background:var(--gold);color:{{ $themeSecondary }};text-align:center;padding:9px 40px;font-size:.82rem;font-weight:700;position:relative;z-index:999;" id="ann-bar">
  <i class="fas fa-bullhorn" style="margin-right:7px;opacity:.7;"></i>
  {{ $site->tagline }}
  <button onclick="document.getElementById('ann-bar').style.display='none'" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem;color:{{ $themeSecondary }};opacity:.6;">&times;</button>
</div>
@endif

{{-- ── Hero ──────────────────────────────────────────────────────────── --}}
<section class="hero">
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
    <div class="hero-noise"></div>
    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>

    <div class="hero-inner">
        <div>
            <div class="hero-eyebrow">
                <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#34d399;margin-right:4px;"></span>
                {{ $site->hero_eyebrow ?? 'Welcome to ' . $site->site_name }}
            </div>
            <h1>{!! $site->hero_title ?? 'Nurturing Young Minds for a <em>Bright Future</em>' !!}</h1>
            <p class="hero-desc">{{ $site->hero_subtitle ?? 'A premier learning environment where every child thrives through play-based education, expert care, and endless possibilities.' }}</p>

            @if($showCtasBool ?? true)
            <div class="hero-ctas">
                <a href="{{ wu('apply') }}" class="btn btn-primary"><i class="fas fa-graduation-cap"></i> {{ $site->hero_cta_primary_text ?? 'Apply Now' }}</a>
                <a href="{{ wu('about') }}" class="btn btn-outline"><i class="fas fa-arrow-right"></i> {{ $site->hero_cta_secondary_text ?? 'Learn More' }}</a>
            </div>
            @endif

            @if($showStats ?? true)
            @php $heroStats = $site->stats ?? [['val'=>'500+','label'=>'Students'],['val'=>'40+','label'=>'Lecturers'],['val'=>'15+','label'=>'Programs'],['val'=>'10+','label'=>'Years']]; @endphp
            <div class="hero-stats">
                @foreach($heroStats as $stat)
                <div class="hero-stat"><strong>{{ $stat['val'] }}</strong><span>{{ $stat['label'] }}</span></div>
                @endforeach
            </div>
            @endif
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
        <div class="why-card-accent"></div>
        <div class="why-icon"><i class="fas {{ $f['icon'] ?? 'fa-star' }}"></i></div>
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
          <p>{{ $prog->duration ?? ($prog->level ?? '') }}</p>
        </div>
        <div class="prog-body">
          <p>{{ Str::limit($prog->description ?? 'A comprehensive programme designed to equip students with the knowledge and skills needed for success.', 110) }}</p>
          <a href="{{ wu('academics') }}" class="prog-link">Explore <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      @endforeach
    </div>
    @if($programs->count() > 6)
    <div style="text-align:center;margin-top:40px;">
      <a href="{{ wu('academics') }}" class="btn btn-primary"><i class="fas fa-th-large"></i> View All Programs</a>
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
        <span class="news-cat-badge">News</span>
      </div>
      <div class="news-body">
        <div class="news-date">{{ $post->created_at->format('M d, Y') }}</div>
        <h3>{{ $post->title }}</h3>
        <p>{{ Str::limit($post->excerpt ?? $post->content, 150) }}</p>
        <a href="{{ wu('blog', '/' . $post->slug) }}" class="news-link">Read more <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
    @else
    <div class="news-layout">
      {{-- Main featured post --}}
      <div class="news-main reveal">
        @php $mainPost = $posts->first(); @endphp
        <div class="news-thumb">
          @if($mainPost->featured_image_path)<img src="{{ img_url($mainPost->featured_image_path) }}" alt="{{ $mainPost->title }}">@endif
          <span class="news-cat-badge">News</span>
        </div>
        <div class="news-body">
          <div class="news-date">{{ $mainPost->created_at->format('M d, Y') }}</div>
          <h3>{{ $mainPost->title }}</h3>
          <p>{{ Str::limit($mainPost->excerpt ?? $mainPost->content, 150) }}</p>
          <a href="{{ wu('blog', '/' . $mainPost->slug) }}" class="news-link">Read more <i class="fas fa-arrow-right"></i></a>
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
        <div class="event-date-box">
          <span class="edb-day">{{ $evDate->format('d') }}</span>
          <span class="edb-mon">{{ $evDate->format('M') }}</span>
        </div>
        <div class="event-info">
          <h4>{{ $event->title }}</h4>
          @if($event->description)<p>{{ Str::limit($event->description, 80) }}</p>@endif
          @if(!empty($event->location))<p class="event-loc"><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</p>@endif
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
    <div class="section-header reveal" style="color:#fff;">
      <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);">{{ $site->testimonials_eyebrow ?? 'Testimonials' }}</span>
      <h2 style="color:#fff;">{{ $site->testimonials_title ?? 'What Our Community Says' }}</h2>
      <p style="color:rgba(255,255,255,.6);">{{ $site->testimonials_subtitle ?? 'Hear from students, parents and alumni about their experience.' }}</p>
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

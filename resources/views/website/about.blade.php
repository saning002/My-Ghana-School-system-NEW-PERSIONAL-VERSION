@extends('website.layout')
@section('page_title', $site->about_seo_title ?? 'About Us')
@section('meta_description', $site->about_seo_desc ?? 'Learn about '.($site->site_name ?? 'our school').' – mission, vision, history and team.')

@section('extra_css')
@php
$wt  = (array)($site->websiteTheme ?? []);
$sec = $wt['secondary'] ?? '#0a1f44';
$nav = $wt['navBg']     ?? '#0a1f44';
// Hero background: image if set, else theme gradient
function resolveHeroImg($raw) {
    if (!$raw) return null;
    if (filter_var($raw, FILTER_VALIDATE_URL)) return $raw;
    try { return \Illuminate\Support\Facades\Storage::disk('public')->url($raw); } catch(\Throwable $e) { return null; }
}
$aboutHeroImg = resolveHeroImg($site->about_hero_image ?? null);
$aboutHeroBg  = $aboutHeroImg
    ? 'background:url(' . $aboutHeroImg . ') center/cover no-repeat;'
    : 'background:linear-gradient(155deg,' . $sec . ' 0%,' . $nav . ' 100%);';
$secHx = ltrim($sec, '#');
if (strlen($secHx) === 3) $secHx = $secHx[0].$secHx[0].$secHx[1].$secHx[1].$secHx[2].$secHx[2];
$secR2 = hexdec(substr($secHx,0,2)); $secG2 = hexdec(substr($secHx,2,2)); $secB2 = hexdec(substr($secHx,4,2));
// Overlay always applies — use saved value; default 55 when image set, 0 when gradient only
$_aboutSaved = $site->about_hero_overlay ?? null;
$aboutOverlayOp = ($_aboutSaved !== null ? (int)$_aboutSaved : ($aboutHeroImg ? 55 : 0)) / 100;
$aboutOverlay = $aboutOverlayOp > 0
    ? 'background:rgba('.$secR2.','.$secG2.','.$secB2.','.$aboutOverlayOp.');'
    : 'background:transparent;';
@endphp
/* About page styles */
.ab-hero{padding:140px 0 80px;{{ $aboutHeroBg }}position:relative;overflow:hidden;text-align:center;}
.ab-hero .ab-hero-overlay{position:absolute;inset:0;{{ $aboutOverlay }}z-index:1;pointer-events:none;}
.ab-hero .ab-hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;background:linear-gradient(to bottom,rgba(0,0,0,.15) 0%,rgba(0,0,0,.55) 100%);}
.ab-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Ccircle cx='40' cy='40' r='1.5'/%3E%3C/g%3E%3C/svg%3E");z-index:0;}
.ab-hero-inner{position:relative;z-index:3;}
.ab-hero h1,.ab-hero p,.ab-hero .eyebrow{text-shadow:0 2px 12px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.7);}
.ab-hero h1{font-size:clamp(2rem,4.5vw,3.4rem);color:var(--hero-text);font-weight:900;margin-bottom:14px;letter-spacing:-.02em;}
.ab-hero h1 em{font-style:normal;color:var(--gold);}
.ab-hero p{color:var(--hero-text-muted);font-size:1.08rem;max-width:540px;margin:0 auto 22px;}
/* Mission/Vision */
.mv-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:80px;}
.mv-card{background:#fff;border-radius:24px;padding:40px 36px;box-shadow:0 4px 20px rgba(0,0,0,.07);border:1px solid #e8edf4;position:relative;overflow:hidden;}
.mv-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--gold),var(--gold-dark));}
.mv-icon{width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,{{ $sec }},{{ $nav }});display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--gold);margin-bottom:20px;}
.mv-card h3{font-size:1.1rem;font-weight:800;color:var(--navy);margin-bottom:12px;}
.mv-card p{color:#64748b;line-height:1.82;font-size:.95rem;}
/* Story */
.story-layout{display:grid;grid-template-columns:360px 1fr;gap:64px;align-items:start;}
.timeline{position:relative;padding-left:28px;}
.timeline::before{content:'';position:absolute;left:6px;top:4px;bottom:4px;width:2px;background:linear-gradient(to bottom,var(--gold),rgba(233,164,34,.1));}
.tl-item{position:relative;margin-bottom:32px;}
.tl-dot{position:absolute;left:-25px;top:5px;width:12px;height:12px;border-radius:50%;background:var(--gold);box-shadow:0 0 0 4px rgba(233,164,34,.2);}
.tl-year{font-size:.72rem;font-weight:700;color:var(--gold-dark);text-transform:uppercase;letter-spacing:.1em;margin-bottom:3px;}
.tl-text{font-size:.9rem;color:#64748b;line-height:1.7;}
.story-text{color:#475569;line-height:1.9;font-size:.97rem;}
/* Values */
.values-bg{background:#f8fafc;}
.values-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;}
.value-card{background:#fff;border-radius:20px;padding:28px 24px;border:1px solid #e8edf4;transition:all .25s;position:relative;overflow:hidden;}
.value-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--gold),var(--gold-dark));}
.value-card:hover{transform:translateY(-4px);box-shadow:0 16px 48px rgba(0,0,0,.1);border-color:transparent;}
.value-emoji{font-size:2rem;margin-bottom:14px;display:block;}
.value-card h4{font-size:.98rem;font-weight:800;color:var(--navy);margin-bottom:8px;}
.value-card p{font-size:.87rem;color:#64748b;line-height:1.7;}
/* Stats strip */
.about-stats{background:{{ $sec }};padding:64px 0;}
.about-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);}
.ast-item{text-align:center;padding:28px 20px;border-right:1px solid var(--hero-border);}
.ast-item:last-child{border-right:none;}
.ast-val{font-size:clamp(2rem,3.5vw,2.8rem);font-weight:900;color:var(--gold);display:block;line-height:1;}
.ast-label{font-size:.72rem;color:var(--hero-text-muted);text-transform:uppercase;letter-spacing:.1em;margin-top:7px;display:block;}
/* Staff */
.staff-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:22px;}
.staff-card{background:#fff;border-radius:24px;overflow:hidden;border:1px solid #e8edf4;text-align:center;transition:all .25s;}
.staff-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.staff-banner{height:72px;background:linear-gradient(135deg,{{ $sec }},{{ $nav }});}
.staff-photo{width:80px;height:80px;border-radius:50%;border:3px solid #fff;margin:-40px auto 14px;overflow:hidden;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;color:{{ $sec }};box-shadow:0 4px 16px rgba(0,0,0,.12);}
.staff-photo img{width:100%;height:100%;object-fit:cover;}
.staff-body{padding:0 18px 24px;}
.staff-body h3{font-size:.98rem;font-weight:800;color:var(--navy);margin-bottom:3px;}
.staff-pos{font-size:.72rem;font-weight:700;color:var(--gold-dark);text-transform:uppercase;letter-spacing:.07em;margin-bottom:9px;}
.staff-bio{font-size:.84rem;color:#64748b;line-height:1.65;}
/* CTA */
.about-cta{background:var(--gold);padding:88px 0;text-align:center;position:relative;overflow:hidden;}
.about-cta::before{content:'';position:absolute;inset:0;opacity:.05;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a1f44'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");}
.about-cta-inner{position:relative;z-index:1;}
.about-cta h2{font-size:clamp(1.8rem,3.5vw,2.6rem);font-weight:900;color:{{ $sec }};margin-bottom:12px;}
.about-cta p{color:{{ $sec }};opacity:.6;margin-bottom:32px;font-size:1.05rem;}
@media(max-width:1024px){.mv-grid{grid-template-columns:1fr;}.story-layout{grid-template-columns:1fr;gap:40px;}.about-stats-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:640px){.staff-grid{grid-template-columns:repeat(2,1fr);}.values-grid{grid-template-columns:repeat(2,1fr);}.about-cta{padding:60px 0;}.ab-hero{padding:110px 0 60px;}}
@media(max-width:420px){.staff-grid{grid-template-columns:1fr;}.values-grid{grid-template-columns:1fr;}.about-stats-grid{grid-template-columns:1fr 1fr;}}
@endsection

@section('content')

{{-- Hero --}}
<section class="ab-hero">
  <div class="ab-hero-overlay"></div>
  <div class="ab-hero-scrim"></div>
  <div class="container ab-hero-inner">
    <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);margin-bottom:18px;display:inline-flex;animation:fade-in .6s ease .2s both;">{{ $site->about_eyebrow ?? 'Who We Are' }}</span>
    <h1 class="reveal" style="animation:fade-in .7s ease .1s both;">{!! $site->about_hero_title ?? 'About <em>Our School</em>' !!}</h1>
    <p style="animation:fade-in .7s ease .25s both;">{{ $site->about_hero_subtitle ?? 'Learn more about our history, mission, values and the team behind our success.' }}</p>
    <div class="breadcrumb" style="justify-content:center;margin-top:28px;animation:fade-in .6s ease .4s both;">
      <a href="{{ wu('home') }}">{{ $site->nav_home_text ?? 'Home' }}</a>
      <i class="fas fa-chevron-right"></i><span>{{ $site->about_eyebrow ?? 'About Us' }}</span>
    </div>
  </div>
</section>

{{-- Stats strip removed from about page — not professional in hero area --}}

{{-- Mission & Vision --}}
<section class="section" style="background:#fff;">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->about_mv_title ?? 'Our Purpose' }}</span>
      <h2>{{ $site->about_mv_subtitle ?? 'Mission & Vision' }}</h2>
    </div>
    <div class="mv-grid">
      <div class="mv-card reveal">
        <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
        <h3>{{ $site->about_mission_card_title ?? 'Our Mission' }}</h3>
        <p>{{ $site->mission ?? 'To provide a safe, nurturing, and stimulating learning environment that fosters the holistic development of every student – intellectually, emotionally, socially, and physically – through innovative, evidence-based education.' }}</p>
      </div>
      <div class="mv-card reveal" style="transition-delay:.1s;">
        <div class="mv-icon"><i class="fas fa-eye"></i></div>
        <h3>{{ $site->about_vision_card_title ?? 'Our Vision' }}</h3>
        <p>{{ $site->vision ?? 'To be the leading educational institution recognised for academic excellence, holistic student development, and building the foundation for lifelong learning and responsible leadership.' }}</p>
      </div>
    </div>

    {{-- Story & Timeline --}}
    <div class="story-layout">
      <div class="reveal">
        <div class="section-header" style="text-align:left;margin-bottom:24px;">
          <span class="eyebrow">{{ $site->about_history_eyebrow ?? 'Our History' }}</span>
          <h2 style="font-size:1.5rem;">{{ $site->about_story_title ?? 'A Legacy of Excellence' }}</h2>
        </div>
        <div class="timeline">
          @php $timeline = $site->about_timeline ?? [
            ['year'=>'Founded',  'text'=>'Started with a small group of dedicated students and teachers.'],
            ['year'=>'Growth',   'text'=>'Expanded our programmes and campus facilities.'],
            ['year'=>'Milestones','text'=>'Celebrated hundreds of successful graduates.'],
            ['year'=>'Today',    'text'=>'Serving a thriving community of learners and families.'],
          ]; @endphp
          @foreach($timeline as $tl)
          <div class="tl-item"><div class="tl-dot"></div><div class="tl-year">{{ $tl['year'] }}</div><div class="tl-text">{{ $tl['text'] }}</div></div>
          @endforeach
        </div>
      </div>
      <div class="reveal" style="transition-delay:.15s;">
        <div class="section-header" style="text-align:left;margin-bottom:24px;">
          <span class="eyebrow">{{ $site->about_story_eyebrow ?? 'Our Story' }}</span>
          <h2 style="font-size:clamp(1.5rem,2.5vw,2rem);">{{ $site->about_story_title ?? 'Built on Excellence, Driven by Purpose' }}</h2>
        </div>
        <div class="story-text">
          {!! nl2br(e($site->about_story_text ?? $site->history ?? 'Our institution was founded with a simple but powerful belief: every student deserves a quality education that prepares them for life. What began as a small school has grown into a thriving institution serving hundreds of students and families, with a proud legacy of academic achievement and community impact.')) !!}
        </div>
        <a href="{{ wu('apply') }}" class="btn btn-primary" style="margin-top:28px;display:inline-flex;"><i class="fas fa-graduation-cap"></i> {{ $site->about_apply_btn_text ?? 'Apply Now' }}</a>
      </div>
    </div>
  </div>
</section>

{{-- Core Values --}}
<section class="section values-bg">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->about_values_eyebrow ?? 'What We Stand For' }}</span>
      <h2>{{ $site->core_values_title ?? 'Our Core Values' }}</h2>
      <p>{{ $site->core_values_subtitle ?? 'The principles that guide everything we do.' }}</p>
    </div>
    <div class="values-grid">
      @php $coreValues = $site->core_values ?? [
        ['emoji'=>'★','title'=>'Excellence','desc'=>'We hold ourselves to the highest standards in teaching, learning, and character.'],
        ['emoji'=>'♥','title'=>'Integrity','desc'=>'Honesty, transparency, and ethical conduct are at the heart of our community.'],
        ['emoji'=>'✦','title'=>'Innovation','desc'=>'We embrace modern methods that make learning relevant, engaging, and effective.'],
        ['emoji'=>'↑','title'=>'Growth','desc'=>'We celebrate progress and nurture every student\'s potential at their own pace.'],
        ['emoji'=>'✓','title'=>'Inclusivity','desc'=>'Every student is welcomed, respected, and given equal opportunity to succeed.'],
        ['emoji'=>'◎','title'=>'Community','desc'=>'We build strong partnerships between students, families, staff, and society.'],
      ]; @endphp
      @foreach($coreValues as $v)
      <div class="value-card reveal" style="transition-delay:{{ $loop->index * 0.07 }}s;">
        <span class="value-emoji">{{ $v['emoji'] }}</span>
        <h4>{{ $v['title'] }}</h4>
        <p>{{ $v['desc'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Staff --}}
@if($staff->count())
<section class="section" style="background:#fff;">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->staff_eyebrow ?? 'Meet the Team' }}</span>
      <h2>{{ $site->staff_title ?? 'Our Dedicated Educators' }}</h2>
      <p>{{ $site->staff_subtitle ?? 'Passionate professionals committed to every student\'s success.' }}</p>
    </div>
    <div class="staff-grid">
      @foreach($staff as $member)
      <div class="staff-card reveal" style="transition-delay:{{ $loop->index * 0.07 }}s;">
        <div class="staff-banner"></div>
        <div class="staff-photo">
          @if($member->photo_url)<img src="{{ $member->photo_url }}" alt="{{ $member->name }}">
          @else{{ strtoupper(substr($member->name,0,1)) }}@endif
        </div>
        <div class="staff-body">
          <h3>{{ $member->name }}</h3>
          <div class="staff-pos">{{ $member->position }}</div>
          @if($member->bio)<p class="staff-bio">{{ Str::limit($member->bio,90) }}</p>@endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- CTA --}}
<section class="about-cta">
  <div class="container about-cta-inner reveal">
    <h2>{{ $site->about_cta_title ?? 'Ready to Be Part of Our Story?' }}</h2>
    <p>{{ $site->about_cta_subtitle ?? 'Applications for the new academic year are now open.' }}</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
      <a href="{{ wu('apply') }}" class="btn btn-navy"><i class="fas fa-file-alt"></i> {{ $site->about_apply_btn_text ?? 'Apply Now' }}</a>
      <a href="{{ wu('contact') }}" class="btn btn-outline-navy"><i class="fas fa-envelope"></i> {{ $site->about_contact_btn_text ?? 'Contact Us' }}</a>
    </div>
  </div>
</section>

@endsection

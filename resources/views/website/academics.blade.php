@extends('website.layout')
@section('page_title', $site->academics_seo_title ?? 'Academics')
@section('meta_description', $site->academics_seo_desc ?? 'Academic programs at '.($site->site_name ?? 'our school').' – designed for excellence.')

@section('extra_css')
@php
$wt  = (array)($site->websiteTheme ?? []);
$sec = $wt['secondary'] ?? '#0a1f44';
$nav = $wt['navBg']     ?? '#0a1f44';
$acImg = !empty($site->academics_hero_image) ? $site->academics_hero_image : null;
if ($acImg && !filter_var($acImg, FILTER_VALIDATE_URL)) {
    try { $acImg = \Illuminate\Support\Facades\Storage::disk('public')->url($acImg); } catch(\Throwable $e) { $acImg = null; }
}
$pr = ltrim($wt['primary'] ?? '#e9a422', '#');
if (strlen($pr) === 3) $pr = $pr[0].$pr[0].$pr[1].$pr[1].$pr[2].$pr[2];
// GCSL-style: secondary-colour overlay at per-page configurable opacity
$secHx = ltrim($sec, '#');
if (strlen($secHx) === 3) $secHx = $secHx[0].$secHx[0].$secHx[1].$secHx[1].$secHx[2].$secHx[2];
$secR2 = hexdec(substr($secHx,0,2)); $secG2 = hexdec(substr($secHx,2,2)); $secB2 = hexdec(substr($secHx,4,2));
$acOverlayOp   = (int)($site->academics_hero_overlay ?? ($acImg ? 55 : 0));
$_acOp         = $acOverlayOp / 100;
$acHeroBg      = $acImg ? 'background:url('.$acImg.') center/cover no-repeat;' : 'background:linear-gradient(155deg,'.$sec.' 0%,'.$nav.' 100%);';
$acHeroOverlay = $_acOp > 0 ? 'background:rgba('.$secR2.','.$secG2.','.$secB2.','.$_acOp.');' : 'background:transparent;';
@endphp
/* Academics */
.ac-hero{padding:140px 0 80px;{{ $acHeroBg }}position:relative;overflow:hidden;text-align:center;}
.ac-hero .ac-hero-overlay{position:absolute;inset:0;{{ $acHeroOverlay }}z-index:1;pointer-events:none;}
.ac-hero .ac-hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;background:linear-gradient(to bottom,rgba(0,0,0,.15) 0%,rgba(0,0,0,.55) 100%);}
.ac-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Ccircle cx='40' cy='40' r='1.5'/%3E%3C/g%3E%3C/svg%3E");z-index:0;}
.ac-hero-inner{position:relative;z-index:3;}
.ac-hero h1,.ac-hero p,.ac-hero .eyebrow{text-shadow:0 2px 12px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.7);}
.ac-hero h1{font-size:clamp(2rem,4.5vw,3.4rem);color:var(--hero-text);font-weight:900;margin-bottom:14px;letter-spacing:-.02em;}
.ac-hero h1 em{font-style:normal;color:var(--gold);}
.ac-hero p{color:var(--hero-text-muted);font-size:1.08rem;max-width:540px;margin:0 auto 22px;}
/* Program cards grid */
.prog-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:28px;}
.pc-card{background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.07);border:1px solid #e8edf4;transition:all .28s;display:flex;flex-direction:column;}
.pc-card:hover{transform:translateY(-6px);box-shadow:0 20px 56px rgba(0,0,0,.14);border-color:transparent;}
.pc-head{padding:0;position:relative;overflow:hidden;height:160px;background:linear-gradient(135deg,{{ $sec }},{{ $nav }});}
.pc-head img{width:100%;height:100%;object-fit:cover;}
.pc-head-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.55) 0%,transparent 60%);}
.pc-badge{position:absolute;top:14px;left:14px;background:var(--gold);color:{{ $sec }};font-size:.65rem;font-weight:800;padding:4px 12px;border-radius:100px;text-transform:uppercase;letter-spacing:.08em;}
.pc-num{position:absolute;top:14px;right:16px;font-size:2.4rem;font-weight:900;color:rgba(255,255,255,.18);line-height:1;}
.pc-emoji{position:absolute;bottom:14px;left:16px;font-size:2.2rem;}
.pc-body{padding:24px;flex:1;display:flex;flex-direction:column;}
.pc-body h3{font-size:1.05rem;font-weight:800;color:var(--navy);margin-bottom:8px;}
.pc-meta{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px;}
.pc-tag{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#f1f5f9;color:#475569;border-radius:100px;font-size:.72rem;font-weight:600;}
.pc-desc{font-size:.88rem;color:#64748b;line-height:1.75;margin-bottom:16px;flex:1;}
.pc-features{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:18px;}
.pc-feat-tag{padding:4px 11px;background:rgba(233,164,34,.1);color:var(--gold-dark);border-radius:100px;font-size:.72rem;font-weight:700;}
.pc-footer{display:flex;align-items:center;justify-content:space-between;padding-top:16px;border-top:1px solid #f1f5f9;}
.pc-footer-info{font-size:.75rem;color:#94a3b8;}
/* Detail expand */
.pc-details{display:none;border-top:1px solid #f1f5f9;padding:16px 24px 24px;}
.pc-details.open{display:block;}
.pc-detail-row{margin-bottom:12px;}
.pc-detail-label{font-size:.68rem;font-weight:700;color:var(--gold-dark);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;display:flex;align-items:center;gap:5px;}
.pc-detail-text{font-size:.87rem;color:#475569;line-height:1.7;}
/* Empty */
.prog-empty{text-align:center;padding:80px 0;color:#94a3b8;}
.prog-empty i{font-size:3rem;display:block;margin-bottom:16px;opacity:.4;}
/* CTA band */
.ac-cta{background:var(--gold);padding:72px 0;text-align:center;position:relative;overflow:hidden;}
.ac-cta::before{content:'';position:absolute;inset:0;opacity:.05;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a1f44'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");}
.ac-cta-inner{position:relative;z-index:1;}
.ac-cta h2{font-size:clamp(1.8rem,3vw,2.5rem);font-weight:900;color:{{ $sec }};margin-bottom:12px;}
.ac-cta p{color:{{ $sec }};opacity:.6;margin-bottom:28px;}
@media(max-width:768px){.prog-cards{grid-template-columns:1fr;}.ac-hero{padding:110px 0 60px;}}
@endsection

@section('content')

{{-- Hero --}}
<section class="ac-hero">
  <div class="ac-hero-overlay"></div>
  <div class="ac-hero-scrim"></div>
  <div class="container ac-hero-inner">
    <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);margin-bottom:18px;display:inline-flex;">{{ $site->academics_eyebrow ?? 'Our Programs' }}</span>
    <h1>{!! $site->academics_hero_title ?? 'Our <em>Academic Programs</em>' !!}</h1>
    <p>{{ $site->academics_hero_subtitle ?? 'Carefully designed programs rooted in academic excellence.' }}</p>
    <div class="breadcrumb" style="justify-content:center;">
      <a href="{{ wu('home') }}">Home</a>
      <i class="fas fa-chevron-right"></i><span>Academics</span>
    </div>
  </div>
</section>

{{-- Programs --}}
<section class="section" style="background:#f8fafc;">
  <div class="container">
    @if($programs->count())
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->academics_section_eyebrow ?? 'What We Offer' }}</span>
      <h2>{{ $site->academics_section_title ?? 'Programs for Every Learner' }}</h2>
      <p>{{ $site->academics_section_subtitle ?? 'Every program is thoughtfully designed to develop knowledge, character, and skills.' }}</p>
    </div>

    <div class="prog-cards">
      @foreach($programs as $prog)
      <div class="pc-card reveal" style="transition-delay:{{ ($loop->index % 3) * 0.08 }}s;">

        {{-- Card header --}}
        <div class="pc-head">
          @if(!empty($prog->image_path))
            <img src="{{ filter_var($prog->image_path, FILTER_VALIDATE_URL) ? $prog->image_path : img_url($prog->image_path) }}" alt="{{ $prog->name }}">
            <div class="pc-head-overlay"></div>
          @endif
          <span class="pc-badge">{{ $site->academics_prog_badge_text ?? 'Program' }}</span>
          <span class="pc-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
          @if(empty($prog->image_path))
          <span class="pc-emoji">{{ $prog->icon ?? '🎓' }}</span>
          @endif
        </div>

        {{-- Card body --}}
        <div class="pc-body">
          <h3>{{ $prog->name }}</h3>

          <div class="pc-meta">
            @if(!empty($prog->age_range) && $prog->age_range !== 'All Ages')
            <span class="pc-tag"><i class="fas fa-users" style="font-size:.6rem;"></i> {{ $prog->age_range }}</span>
            @endif
            @if(!empty($prog->duration))
            <span class="pc-tag"><i class="fas fa-clock" style="font-size:.6rem;"></i> {{ $prog->duration }}</span>
            @endif
            @if(!empty($prog->level))
            <span class="pc-tag"><i class="fas fa-layer-group" style="font-size:.6rem;"></i> {{ $prog->level }}</span>
            @endif
          </div>

          <p class="pc-desc">{{ Str::limit($prog->description ?? 'A comprehensive programme designed to equip students with the knowledge and skills needed for success.', 140) }}</p>

          @if(!empty($prog->features) && is_array($prog->features))
          <div class="pc-features">
            @foreach(array_slice($prog->features, 0, 4) as $feat)
            <span class="pc-feat-tag">{{ $feat }}</span>
            @endforeach
          </div>
          @endif

          <div class="pc-footer">
            <span class="pc-footer-info"><i class="fas fa-graduation-cap" style="margin-right:4px;color:var(--gold);"></i> {{ !empty($prog->sequence) ? ($site->academics_level_prefix ?? 'Level') . ' ' . $prog->sequence : ($site->academics_open_enrolment ?? 'Open enrolment') }}</span>
            <div style="display:flex;gap:8px;">
              @if(!empty($prog->curriculum) || !empty($prog->highlights) || !empty($prog->schedule))
              <button type="button" onclick="togglePcDetails(this)" class="btn btn-outline" style="font-size:.75rem;padding:6px 14px;" data-details-text="{{ $site->academics_details_btn ?? 'Details' }}" data-less-text="{{ $site->academics_less_btn ?? 'Less' }}">{{ $site->academics_details_btn ?? 'Details' }} <i class="fas fa-chevron-down" style="font-size:.6rem;margin-left:3px;"></i></button>
              @endif
              <a href="{{ wu('apply') }}" class="btn btn-primary" style="font-size:.75rem;padding:6px 14px;">{{ $site->academics_apply_btn ?? 'Apply' }}</a>
            </div>
          </div>
        </div>

        {{-- Expandable details --}}
        @if(!empty($prog->curriculum) || !empty($prog->highlights) || !empty($prog->schedule))
        <div class="pc-details">
          @if(!empty($prog->curriculum))
          <div class="pc-detail-row">
            <div class="pc-detail-label"><i class="fas fa-book-open"></i> {{ $site->academics_curriculum_label ?? 'Curriculum' }}</div>
            <div class="pc-detail-text">{{ $prog->curriculum }}</div>
          </div>
          @endif
          @if(!empty($prog->highlights))
          <div class="pc-detail-row">
            <div class="pc-detail-label"><i class="fas fa-star"></i> {{ $site->academics_highlights_label ?? 'Highlights' }}</div>
            <div class="pc-detail-text">{{ $prog->highlights }}</div>
          </div>
          @endif
          @if(!empty($prog->schedule))
          <div class="pc-detail-row">
            <div class="pc-detail-label"><i class="fas fa-clock"></i> {{ $site->academics_schedule_label ?? 'Schedule' }}</div>
            <div class="pc-detail-text">{{ $prog->schedule }}</div>
          </div>
          @endif
        </div>
        @endif

      </div>
      @endforeach
    </div>

    {{-- CTA strip --}}
    <div style="margin-top:60px;text-align:center;" class="reveal">
      <p style="font-size:1.05rem;color:#64748b;margin-bottom:20px;">{{ $site->academics_cta_text ?? 'Ready to enroll? Spaces fill up fast.' }}</p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ wu('apply') }}" class="btn btn-primary"><i class="fas fa-graduation-cap"></i> {{ $site->academics_cta_btn1_text ?? 'Apply Now' }}</a>
        <a href="{{ wu('admissions') }}" class="btn btn-outline"><i class="fas fa-info-circle"></i> {{ $site->academics_cta_btn2_text ?? 'Admissions Info' }}</a>
        <a href="{{ wu('contact') }}" class="btn btn-navy"><i class="fas fa-envelope"></i> {{ $site->academics_cta_btn3_text ?? 'Contact Us' }}</a>
      </div>
    </div>

    @else
    <div class="prog-empty reveal">
      <i class="fas fa-graduation-cap"></i>
      <p style="font-size:1.05rem;margin-bottom:20px;">{{ $site->academics_empty_text ?? 'Our programs are being updated. Check back soon!' }}</p>
      <a href="{{ wu('contact') }}" class="btn btn-navy"><i class="fas fa-envelope"></i> {{ $site->academics_contact_btn ?? 'Contact Us' }}</a>
    </div>
    @endif

  </div>
</section>

{{-- Bottom CTA band --}}
<section class="ac-cta">
  <div class="container ac-cta-inner reveal">
    <h2>{{ $site->about_cta_title ?? 'Begin Your Academic Journey' }}</h2>
    <p>{{ $site->about_cta_subtitle ?? 'Join a community of learners and achievers. Applications are open.' }}</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
      <a href="{{ wu('apply') }}" class="btn btn-navy"><i class="fas fa-file-alt"></i> {{ $site->academics_cta_btn1_text ?? 'Apply Now' }}</a>
      <a href="{{ wu('contact') }}" class="btn btn-outline-navy"><i class="fas fa-phone"></i> {{ $site->academics_cta_btn3_text ?? 'Get in Touch' }}</a>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
function togglePcDetails(btn) {
  var card = btn.closest('.pc-card');
  var details = card.querySelector('.pc-details');
  var icon = btn.querySelector('.fa-chevron-down,.fa-chevron-up');
  if (!details) return;
  var open = details.classList.contains('open');
  details.classList.toggle('open', !open);
  if (icon) { icon.className = open ? 'fas fa-chevron-down' : 'fas fa-chevron-up'; icon.style.marginLeft='3px'; icon.style.fontSize='.6rem'; }
  btn.innerHTML = (open ? (btn.dataset.detailsText || 'Details') + ' <i class="fas fa-chevron-down"' : (btn.dataset.lessText || 'Less') + ' <i class="fas fa-chevron-up"') + ' style="font-size:.6rem;margin-left:3px;"></i>';
  btn.dataset.detailsText = btn.dataset.detailsText;
  btn.dataset.lessText = btn.dataset.lessText;
}
</script>
@endpush

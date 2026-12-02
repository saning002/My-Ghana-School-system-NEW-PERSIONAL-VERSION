@extends('website.layout')
@section('page_title', $site->admissions_seo_title ?? 'Admissions')
@section('meta_description', $site->admissions_seo_desc ?? 'How to apply to '.($site->site_name ?? 'our school').' – requirements, process and enrollment.')

@section('extra_css')
@php
$wt=(array)($site->websiteTheme ?? []); $sec=$wt['secondary']??'#0a1f44'; $nav=$wt['navBg']??'#0a1f44';
$admImg = !empty($site->admissions_hero_image) ? $site->admissions_hero_image : null;
if ($admImg && !filter_var($admImg, FILTER_VALIDATE_URL)) {
    try { $admImg = \Illuminate\Support\Facades\Storage::disk('public')->url($admImg); } catch(\Throwable $e) { $admImg = null; }
}
$pr = ltrim($wt['primary'] ?? '#e9a422', '#');
if (strlen($pr) === 3) $pr = $pr[0].$pr[0].$pr[1].$pr[1].$pr[2].$pr[2];
// GCSL-style: secondary-colour overlay at per-page configurable opacity
$secHx = ltrim($sec, '#');
if (strlen($secHx) === 3) $secHx = $secHx[0].$secHx[0].$secHx[1].$secHx[1].$secHx[2].$secHx[2];
$secR2 = hexdec(substr($secHx,0,2)); $secG2 = hexdec(substr($secHx,2,2)); $secB2 = hexdec(substr($secHx,4,2));
$admOverlayOp   = (int)($site->admissions_hero_overlay ?? ($admImg ? 55 : 0));
$_admOp         = $admOverlayOp / 100;
$admHeroBg      = $admImg ? 'background:url('.$admImg.') center/cover no-repeat;' : 'background:linear-gradient(155deg,'.$sec.' 0%,'.$nav.' 100%);';
$admHeroOverlay = $_admOp > 0 ? 'background:rgba('.$secR2.','.$secG2.','.$secB2.','.$_admOp.');' : 'background:transparent;';
@endphp
.adm-hero{padding:140px 0 80px;{{ $admHeroBg }}position:relative;overflow:hidden;text-align:center;}
.adm-hero .adm-hero-overlay{position:absolute;inset:0;{{ $admHeroOverlay }}z-index:1;pointer-events:none;}
.adm-hero .adm-hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;background:linear-gradient(to bottom,rgba(0,0,0,.15) 0%,rgba(0,0,0,.55) 100%);}
.adm-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Ccircle cx='40' cy='40' r='1.5'/%3E%3C/g%3E%3C/svg%3E");z-index:0;}
.adm-hero-inner{position:relative;z-index:3;}
.adm-hero h1,.adm-hero p,.adm-hero .eyebrow{text-shadow:0 2px 12px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.7);}
.adm-hero h1{font-size:clamp(2rem,4.5vw,3.4rem);color:var(--hero-text);font-weight:900;margin-bottom:14px;letter-spacing:-.02em;}
.adm-hero h1 em{font-style:normal;color:var(--gold);}
.adm-hero p{color:var(--hero-text-muted);font-size:1.08rem;max-width:540px;margin:0 auto 22px;}
/* Steps */
.steps-wrap{position:relative;}
.steps-line{position:absolute;top:40px;left:calc(12.5% + 24px);right:calc(12.5% + 24px);height:2px;background:linear-gradient(90deg,var(--gold),rgba(233,164,34,.15));z-index:0;}
.steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;position:relative;z-index:1;}
.step-card{background:#fff;border-radius:20px;padding:30px 22px 26px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,.07);border:1px solid #e8edf4;transition:all .28s;}
.step-card:hover{transform:translateY(-5px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.step-num{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:900;color:{{ $sec }};margin:0 auto 18px;box-shadow:0 4px 16px rgba(233,164,34,.4);}
.step-card h3{font-size:.98rem;font-weight:800;color:var(--navy);margin-bottom:9px;}
.step-card p{font-size:.86rem;color:#64748b;line-height:1.7;}
/* Requirements & Info */
.adm-info-layout{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;}
.req-box{background:#fff;border-radius:24px;padding:36px;box-shadow:0 4px 20px rgba(0,0,0,.07);border:1px solid #e8edf4;}
.req-box h3{font-size:1.05rem;font-weight:800;color:var(--navy);margin-bottom:6px;}
.req-box p{font-size:.86rem;color:#64748b;margin-bottom:20px;}
.req-list{display:flex;flex-direction:column;gap:10px;}
.req-item{display:flex;align-items:center;gap:13px;padding:12px 16px;background:#f8fafc;border-radius:12px;border:1px solid #e8edf4;}
.req-item i{color:var(--green);flex-shrink:0;font-size:.88rem;}
.req-item span{font-size:.9rem;color:#374151;font-weight:500;}
.info-panel{background:linear-gradient(160deg,{{ $sec }} 0%,{{ $nav }} 100%);border-radius:24px;padding:36px;color:var(--hero-text);}
.info-panel h3{font-size:1.1rem;font-weight:800;color:var(--hero-text);margin-bottom:24px;display:flex;align-items:center;gap:10px;}
.ip-item{display:flex;gap:16px;margin-bottom:22px;align-items:flex-start;}
.ip-icon{width:42px;height:42px;border-radius:12px;background:rgba(233,164,34,.15);border:1px solid rgba(233,164,34,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.ip-icon i{color:var(--gold);font-size:.9rem;}
.ip-label{font-size:.68rem;font-weight:700;color:var(--hero-text-faint);text-transform:uppercase;letter-spacing:.1em;margin-bottom:3px;}
.ip-value{font-size:.9rem;color:var(--hero-text-muted);}
.ip-value a{color:var(--hero-text-muted);}
/* FAQ */
.faq-list{display:flex;flex-direction:column;gap:14px;max-width:760px;margin:0 auto;}
.faq-item{background:#fff;border-radius:16px;border:1px solid #e8edf4;overflow:hidden;}
.faq-q{padding:18px 20px;font-size:.95rem;font-weight:700;color:var(--navy);cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:12px;user-select:none;}
.faq-q:hover{background:#f8fafc;}
.faq-q i{color:var(--gold);transition:transform .2s;flex-shrink:0;}
.faq-q.open i{transform:rotate(180deg);}
.faq-a{display:none;padding:0 20px 18px;font-size:.9rem;color:#64748b;line-height:1.75;}
.faq-a.open{display:block;}
/* CTA */
.adm-cta{background:var(--gold);padding:88px 0;text-align:center;position:relative;overflow:hidden;}
.adm-cta::before{content:'';position:absolute;inset:0;opacity:.05;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a1f44'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");}
.adm-cta-inner{position:relative;z-index:1;}
.adm-cta h2{font-size:clamp(1.8rem,3vw,2.6rem);font-weight:900;color:{{ $sec }};margin-bottom:12px;}
.adm-cta p{color:{{ $sec }};opacity:.6;margin-bottom:32px;}
@media(max-width:900px){.steps-grid{grid-template-columns:1fr 1fr;}.steps-line{display:none;}.adm-info-layout{grid-template-columns:1fr;}}
@media(max-width:500px){.steps-grid{grid-template-columns:1fr;}.adm-hero{padding:110px 0 60px;}}
@endsection

@section('content')

{{-- Hero --}}
<section class="adm-hero">
  <div class="adm-hero-overlay"></div>
  <div class="adm-hero-scrim"></div>
  <div class="container adm-hero-inner">
    <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);margin-bottom:18px;display:inline-flex;">{{ $site->admissions_eyebrow ?? 'Join Our Community' }}</span>
    <h1>{!! $site->admissions_hero_title ?? '<em>Admissions</em>' !!}</h1>
    <p>{{ $site->admissions_hero_subtitle ?? 'Begin your journey with us — simple, transparent, and welcoming.' }}</p>
    <div class="breadcrumb" style="justify-content:center;">
      <a href="{{ wu('home') }}">Home</a><i class="fas fa-chevron-right"></i><span>Admissions</span>
    </div>
  </div>
</section>

{{-- Steps --}}
<section class="section" style="background:#f8fafc;">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->admissions_steps_eyebrow ?? 'Simple Process' }}</span>
      <h2>{{ $site->admissions_title ?? 'How to Apply' }}</h2>
      <p>{{ $site->admissions_subtitle ?? 'Enrolling is quick and easy. Follow these steps to get started.' }}</p>
    </div>
    <div class="steps-wrap">
      <div class="steps-line"></div>
      <div class="steps-grid">
        @php $steps = $site->admissions_steps ?? [
          ['num'=>'1','title'=>'Fill Application','desc'=>'Complete our online form with your personal and academic details.'],
          ['num'=>'2','title'=>'Submit Documents','desc'=>'Upload or deliver the required documents listed below.'],
          ['num'=>'3','title'=>'Orientation','desc'=>'Attend a brief orientation or interview with our admissions team.'],
          ['num'=>'4','title'=>'Get Confirmed','desc'=>'Receive your official enrollment confirmation and welcome pack.'],
        ]; @endphp
        @foreach($steps as $step)
        <div class="step-card reveal" style="transition-delay:{{ $loop->index * 0.1 }}s;">
          <div class="step-num">{{ $step['num'] }}</div>
          <h3>{{ $step['title'] }}</h3>
          <p>{{ $step['desc'] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- Requirements & Contact Info --}}
<section class="section" style="background:#fff;">
  <div class="container">
    <div class="adm-info-layout">

      {{-- Requirements --}}
      <div class="req-box reveal">
        <h3>{{ $site->admissions_req_title ?? 'Documents Required' }}</h3>
        <p>{{ $site->admissions_req_subtitle ?? 'Please prepare these documents before submitting your application.' }}</p>
        <div class="req-list">
          @php $reqs = $site->admissions_requirements ?? [
            'Birth certificate',
            'Passport-size photographs (2)',
            'Previous academic records / transcripts',
            'Parent or guardian national ID',
            'Immunisation / medical records',
            'Completed application form',
          ]; @endphp
          @foreach($reqs as $req)
          <div class="req-item">
            <i class="fas fa-check-circle"></i>
            <span>{{ $req }}</span>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Info panel --}}
      <div class="info-panel reveal" style="transition-delay:.1s;">
        <h3><i class="fas fa-info-circle" style="color:var(--gold);"></i> {{ $site->admissions_info_panel_title ?? 'Key Information' }}</h3>
        @if($site->contact_phone || $site->footer_phone)
        <div class="ip-item">
          <div class="ip-icon"><i class="fas fa-phone"></i></div>
          <div><div class="ip-label">Call Us</div><div class="ip-value"><a href="tel:{{ $site->contact_phone ?? $site->footer_phone }}">{{ $site->contact_phone ?? $site->footer_phone }}</a></div></div>
        </div>
        @endif
        @if($site->contact_email || $site->footer_email)
        <div class="ip-item">
          <div class="ip-icon"><i class="fas fa-envelope"></i></div>
          <div><div class="ip-label">Email</div><div class="ip-value"><a href="mailto:{{ $site->contact_email ?? $site->footer_email }}">{{ $site->contact_email ?? $site->footer_email }}</a></div></div>
        </div>
        @endif
        @if($site->office_hours)
        <div class="ip-item">
          <div class="ip-icon"><i class="fas fa-clock"></i></div>
          <div><div class="ip-label">Office Hours</div><div class="ip-value">{{ $site->office_hours }}</div></div>
        </div>
        @endif
        @if($site->address || $site->footer_address)
        <div class="ip-item">
          <div class="ip-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div><div class="ip-label">Location</div><div class="ip-value">{{ $site->address ?? $site->footer_address }}</div></div>
        </div>
        @endif
        <div style="margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,.1);">
          <a href="{{ wu('apply') }}" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fas fa-graduation-cap"></i> Start Application</a>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- FAQ --}}
@php $faqs = [
  ['q'=>'When do applications open?','a'=>$site->faq_applications_open ?? 'Applications are open year-round. We recommend applying at least one term before your intended start date to allow time for processing and orientation.'],
  ['q'=>'What age groups do you accept?','a'=>$site->faq_age_groups ?? 'We welcome students across all our programme levels. Please visit the Academics page to see the specific age range for each programme.'],
  ['q'=>'How long does the process take?','a'=>$site->faq_process_duration ?? 'From application submission to confirmation typically takes 5–10 working days, depending on the completeness of your documents.'],
  ['q'=>'Are scholarships or bursaries available?','a'=>$site->faq_scholarships ?? 'Yes — we offer merit-based and need-based support for eligible students. Contact our admissions office for details on current available support.'],
  ['q'=>'Can I visit the school before applying?','a'=>$site->faq_visit ?? 'Absolutely. We encourage prospective students and families to schedule a campus visit. Contact us to arrange a tour.'],
]; @endphp
<section class="section" style="background:#f8fafc;">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">{{ $site->admissions_faq_eyebrow ?? 'FAQs' }}</span>
      <h2>{{ $site->admissions_faq_title ?? 'Frequently Asked Questions' }}</h2>
      <p>{{ $site->admissions_faq_subtitle ?? 'Everything you need to know about joining us.' }}</p>
    </div>
    <div class="faq-list">
      @foreach($faqs as $i => $faq)
      <div class="faq-item reveal" style="transition-delay:{{ $i * 0.07 }}s;">
        <div class="faq-q" onclick="toggleFaq(this)">
          {{ $faq['q'] }}
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-a">{{ $faq['a'] }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="adm-cta">
  <div class="container adm-cta-inner reveal">
    <h2>{{ $site->admissions_cta_title ?? 'Ready to Apply?' }}</h2>
    <p>{{ $site->admissions_cta_subtitle ?? 'Take the first step towards an outstanding education.' }}</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="{{ wu('apply') }}" class="btn btn-navy"><i class="fas fa-file-alt"></i> {{ $site->admissions_apply_btn ?? 'Apply Online' }}</a>
      <a href="{{ wu('contact') }}" class="btn btn-outline-navy"><i class="fas fa-phone"></i> {{ $site->admissions_contact_btn ?? 'Speak to Us' }}</a>
    </div>
  </div>
</section>

@endsection
@push('scripts')
<script>
function toggleFaq(el) {
    var item = el.parentElement;
    var answer = item.querySelector('.faq-a');
    var isOpen = item.classList.contains('open');
    // close all
    document.querySelectorAll('.faq-item').forEach(function(i) {
        i.classList.remove('open');
        var a = i.querySelector('.faq-a');
        var q = i.querySelector('.faq-q');
        if (a) a.style.display = 'none';
        if (q) q.classList.remove('open');
    });
    // open clicked if it was closed
    if (!isOpen && answer) {
        item.classList.add('open');
        el.classList.add('open');
        answer.style.display = 'block';
    }
}
// Init — hide all answers
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.faq-a').forEach(function(a) { a.style.display = 'none'; });
});
</script>
@endpush

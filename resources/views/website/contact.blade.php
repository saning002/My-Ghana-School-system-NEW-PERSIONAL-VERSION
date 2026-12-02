@extends('website.layout')
@section('page_title', $site->contact_seo_title ?? 'Contact Us')
@section('meta_description', $site->contact_seo_desc ?? 'Contact '.($site->site_name ?? 'our school').' – we\'d love to hear from you.')

@section('extra_css')
@php
$wt=(array)($site->websiteTheme ?? []); $sec=$wt['secondary']??'#0a1f44'; $nav=$wt['navBg']??'#0a1f44';
$ctImg = !empty($site->contact_hero_image) ? $site->contact_hero_image : null;
if ($ctImg && !filter_var($ctImg, FILTER_VALIDATE_URL)) {
    try { $ctImg = \Illuminate\Support\Facades\Storage::disk('public')->url($ctImg); } catch(\Throwable $e) { $ctImg = null; }
}
$pr = ltrim($wt['primary'] ?? '#e9a422', '#');
if (strlen($pr) === 3) $pr = $pr[0].$pr[0].$pr[1].$pr[1].$pr[2].$pr[2];
// GCSL-style: secondary-colour overlay at per-page configurable opacity
$secHx = ltrim($sec, '#');
if (strlen($secHx) === 3) $secHx = $secHx[0].$secHx[0].$secHx[1].$secHx[1].$secHx[2].$secHx[2];
$secR2 = hexdec(substr($secHx,0,2)); $secG2 = hexdec(substr($secHx,2,2)); $secB2 = hexdec(substr($secHx,4,2));
$ctOverlayOp   = (int)($site->contact_hero_overlay ?? ($ctImg ? 55 : 0));
$_ctOp         = $ctOverlayOp / 100;
$ctHeroBg      = $ctImg ? 'background:url('.$ctImg.') center/cover no-repeat;' : 'background:linear-gradient(155deg,'.$sec.' 0%,'.$nav.' 100%);';
$ctHeroOverlay = $_ctOp > 0 ? 'background:rgba('.$secR2.','.$secG2.','.$secB2.','.$_ctOp.');' : 'background:transparent;';
@endphp
.ct-hero{padding:140px 0 80px;{{ $ctHeroBg }}position:relative;overflow:hidden;text-align:center;}
.ct-hero .ct-hero-overlay{position:absolute;inset:0;{{ $ctHeroOverlay }}z-index:1;pointer-events:none;}
.ct-hero .ct-hero-scrim{position:absolute;inset:0;z-index:2;pointer-events:none;background:linear-gradient(to bottom,rgba(0,0,0,.15) 0%,rgba(0,0,0,.55) 100%);}
.ct-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Ccircle cx='40' cy='40' r='1.5'/%3E%3C/g%3E%3C/svg%3E");z-index:0;}
.ct-hero-inner{position:relative;z-index:3;}
.ct-hero h1,.ct-hero p,.ct-hero .eyebrow{text-shadow:0 2px 12px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.7);}
.ct-hero h1{font-size:clamp(2rem,4.5vw,3.4rem);color:var(--hero-text);font-weight:900;margin-bottom:14px;letter-spacing:-.02em;}
.ct-hero h1 em{font-style:normal;color:var(--gold);}
.ct-hero p{color:var(--hero-text-muted);font-size:1.08rem;max-width:540px;margin:0 auto 22px;}
/* Contact cards row */
.ct-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:60px;}
.ct-card{background:#fff;border-radius:20px;padding:28px 24px;border:1px solid #e8edf4;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,.07);transition:all .25s;}
.ct-card:hover{transform:translateY(-4px);box-shadow:0 16px 48px rgba(0,0,0,.12);border-color:transparent;}
.ct-card-icon{width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,{{ $sec }},{{ $nav }});display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.3rem;color:var(--gold);}
.ct-card h3{font-size:.95rem;font-weight:800;color:var(--navy);margin-bottom:6px;}
.ct-card p{font-size:.88rem;color:#64748b;line-height:1.6;}
.ct-card a{color:#64748b;transition:color .2s;}
.ct-card a:hover{color:var(--gold-dark);}
/* Main layout */
.ct-layout{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;}
.ct-info{background:linear-gradient(160deg,{{ $sec }} 0%,{{ $nav }} 100%);border-radius:24px;padding:40px;color:var(--hero-text);position:sticky;top:92px;}
.ct-info h3{font-size:1.1rem;font-weight:800;color:var(--hero-text);margin-bottom:8px;}
.ct-info p{font-size:.88rem;color:var(--hero-text-muted);margin-bottom:28px;line-height:1.6;}
.ci-row{display:flex;gap:16px;margin-bottom:22px;align-items:flex-start;}
.ci-ico{width:42px;height:42px;border-radius:12px;background:rgba(233,164,34,.12);border:1px solid rgba(233,164,34,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.ci-ico i{color:var(--gold);font-size:.9rem;}
.ci-lbl{font-size:.68rem;font-weight:700;color:var(--hero-text-faint);text-transform:uppercase;letter-spacing:.1em;margin-bottom:3px;}
.ci-val{font-size:.9rem;color:var(--hero-text-muted);}
.ci-val a{color:var(--hero-text-muted);transition:color .2s;}
.ci-val a:hover{color:var(--gold);}
.ct-map{margin-top:28px;border-radius:16px;overflow:hidden;border:1px solid var(--hero-border);}
.ct-map iframe{display:block;width:100%;height:200px;border:none;}
.ct-map-ph{height:160px;background:rgba(255,255,255,.04);display:flex;flex-direction:column;align-items:center;justify-content:center;color:rgba(255,255,255,.25);gap:8px;font-size:.82rem;}
.ct-socials{display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,.08);}
.ct-social{width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.07);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.6);font-size:.88rem;transition:all .2s;}
.ct-social:hover{background:var(--gold);color:{{ $sec }};}
/* Form */
.ct-form-panel{background:#fff;border-radius:24px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,.07);border:1px solid #e8edf4;}
.ct-form-panel h3{font-size:1.1rem;font-weight:800;color:var(--navy);margin-bottom:6px;}
.ct-form-panel>p{font-size:.88rem;color:#64748b;margin-bottom:28px;}
.form-row-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.cf{margin-bottom:16px;}
.cf label{display:block;font-size:.72rem;font-weight:700;color:#374151;margin-bottom:6px;text-transform:uppercase;letter-spacing:.07em;}
.cf input,.cf select,.cf textarea{width:100%;padding:11px 15px;border:1.5px solid #e2e8f0;border-radius:12px;font-size:.9rem;color:#111827;font-family:inherit;transition:all .2s;background:#fff;}
.cf input:focus,.cf select:focus,.cf textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(233,164,34,.12);}
.cf textarea{resize:vertical;min-height:120px;}
.form-success{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:16px 20px;color:#166534;font-size:.9rem;display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.form-error{background:#fef2f2;border:1px solid #fecaca;border-radius:14px;padding:16px 20px;color:#7f1d1d;font-size:.88rem;margin-bottom:16px;}
@media(max-width:1024px){.ct-info{position:static;}.ct-layout{grid-template-columns:1fr;}}
@media(max-width:640px){.ct-cards{grid-template-columns:1fr;}.form-row-2{grid-template-columns:1fr;}.ct-hero{padding:110px 0 60px;}.ct-form-panel{padding:28px 20px;}.ct-info{padding:28px 20px;}}
@endsection

@section('content')

{{-- Hero --}}
<section class="ct-hero">
  <div class="ct-hero-overlay"></div>
  <div class="ct-hero-scrim"></div>
  <div class="container ct-hero-inner">
    <span class="eyebrow" style="background:rgba(233,164,34,.15);border-color:rgba(233,164,34,.3);color:var(--gold);margin-bottom:18px;display:inline-flex;">{{ $site->contact_eyebrow ?? 'Get In Touch' }}</span>
    <h1>{!! $site->contact_hero_title ?? 'We\'d Love to <em>Hear From You</em>' !!}</h1>
    <p>{{ $site->contact_hero_subtitle ?? 'Have a question or want to learn more? Our team is happy to help.' }}</p>
    <div class="breadcrumb" style="justify-content:center;">
      <a href="{{ wu('home') }}">Home</a><i class="fas fa-chevron-right"></i><span>Contact</span>
    </div>
  </div>
</section>

{{-- Contact info cards --}}
<section class="section" style="background:#f8fafc;padding-bottom:0;">
  <div class="container">
    <div class="ct-cards">
      @if($site->contact_phone || $site->footer_phone)
      <div class="ct-card reveal">
        <div class="ct-card-icon"><i class="fas fa-phone"></i></div>
        <h3>{{ $site->contact_phone_label ?? 'Call Us' }}</h3>
        <p><a href="tel:{{ $site->contact_phone ?? $site->footer_phone }}">{{ $site->contact_phone ?? $site->footer_phone }}</a></p>
        @if($site->office_hours)<p style="font-size:.78rem;margin-top:5px;color:#94a3b8;">{{ $site->office_hours }}</p>@endif
      </div>
      @endif
      @if($site->contact_email || $site->footer_email)
      <div class="ct-card reveal" style="transition-delay:.08s;">
        <div class="ct-card-icon"><i class="fas fa-envelope"></i></div>
        <h3>{{ $site->contact_email_label ?? 'Email Us' }}</h3>
        <p><a href="mailto:{{ $site->contact_email ?? $site->footer_email }}">{{ $site->contact_email ?? $site->footer_email }}</a></p>
      </div>
      @endif
      @if($site->address || $site->footer_address)
      <div class="ct-card reveal" style="transition-delay:.16s;">
        <div class="ct-card-icon"><i class="fas fa-map-marker-alt"></i></div>
        <h3>{{ $site->contact_address_label ?? 'Visit Us' }}</h3>
        <p>{{ $site->address ?? $site->footer_address }}</p>
      </div>
      @endif
    </div>
  </div>
</section>

{{-- Form + Info --}}
<section class="section" style="background:#f8fafc;">
  <div class="container">
    <div class="ct-layout">

      {{-- Info panel --}}
      <div class="ct-info reveal">
        <h3>{{ $site->contact_info_title ?? 'Find Us' }}</h3>
        <p>{{ $site->contact_info_subtitle ?? 'We\'re here Monday to Friday. Drop by, call, or send us a message.' }}</p>

        @if($site->contact_phone || $site->footer_phone)
        <div class="ci-row">
          <div class="ci-ico"><i class="fas fa-phone"></i></div>
          <div><div class="ci-lbl">Phone</div><div class="ci-val"><a href="tel:{{ $site->contact_phone ?? $site->footer_phone }}">{{ $site->contact_phone ?? $site->footer_phone }}</a></div></div>
        </div>
        @endif
        @if($site->contact_email || $site->footer_email)
        <div class="ci-row">
          <div class="ci-ico"><i class="fas fa-envelope"></i></div>
          <div><div class="ci-lbl">Email</div><div class="ci-val"><a href="mailto:{{ $site->contact_email ?? $site->footer_email }}">{{ $site->contact_email ?? $site->footer_email }}</a></div></div>
        </div>
        @endif
        @if($site->address || $site->footer_address)
        <div class="ci-row">
          <div class="ci-ico"><i class="fas fa-map-marker-alt"></i></div>
          <div><div class="ci-lbl">Address</div><div class="ci-val">{{ $site->address ?? $site->footer_address }}</div></div>
        </div>
        @endif
        @if($site->office_hours || $site->footer_office_hours)
        <div class="ci-row">
          <div class="ci-ico"><i class="fas fa-clock"></i></div>
          <div><div class="ci-lbl">Office Hours</div><div class="ci-val">{{ $site->office_hours ?? $site->footer_office_hours }}</div></div>
        </div>
        @endif

        {{-- Map embed --}}
        @if($site->map_embed_url)
        <div class="ct-map">
          <iframe src="{{ $site->map_embed_url }}" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        @else
        <div class="ct-map">
          <div class="ct-map-ph"><i class="fas fa-map" style="font-size:1.6rem;"></i><span>Map not configured — add embed URL in Website Settings</span></div>
        </div>
        @endif

        {{-- Socials --}}
        @if($site->facebook || $site->twitter || $site->instagram || $site->youtube)
        <div class="ct-socials">
          @if($site->facebook)<a href="{{ $site->facebook }}" target="_blank" class="ct-social"><i class="fab fa-facebook-f"></i></a>@endif
          @if($site->twitter)<a href="{{ $site->twitter }}" target="_blank" class="ct-social"><i class="fab fa-x-twitter"></i></a>@endif
          @if($site->instagram)<a href="{{ $site->instagram }}" target="_blank" class="ct-social"><i class="fab fa-instagram"></i></a>@endif
          @if($site->youtube)<a href="{{ $site->youtube }}" target="_blank" class="ct-social"><i class="fab fa-youtube"></i></a>@endif
        </div>
        @endif
      </div>

      {{-- Contact form --}}
      <div class="ct-form-panel reveal" style="transition-delay:.1s;">
        <h3>{{ $site->contact_form_title ?? 'Send a Message' }}</h3>
        <p>{{ $site->contact_form_subtitle ?? 'Fill in the form and we\'ll get back to you within one business day.' }}</p>

        @if(session('contact_success'))
        <div class="form-success"><i class="fas fa-check-circle"></i> {{ session('contact_success') }}</div>
        @endif
        @if($errors->any())
        <div class="form-error"><strong>Please fix:</strong><ul style="margin:6px 0 0 16px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ wu('contact') }}/submit">
          @csrf
          <div class="form-row-2">
            <div class="cf">
              <label>{{ $site->contact_name_label ?? 'Your Name' }} *</label>
              <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Kwame Mensah" required>
            </div>
            <div class="cf">
              <label>{{ $site->contact_email_field_label ?? 'Email Address' }} *</label>
              <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
            </div>
          </div>
          <div class="form-row-2">
            <div class="cf">
              <label>{{ $site->contact_phone_field_label ?? 'Phone Number' }}</label>
              <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+233 ...">
            </div>
            <div class="cf">
              <label>{{ $site->contact_subject_label ?? 'Subject' }}</label>
              <select name="subject">
                <option value="">{{ $site->contact_subject_placeholder ?? 'Select a topic' }}</option>
                @foreach($site->contact_subjects ?? ['General Inquiry','Admissions','Programs','Fees & Payments','Other'] as $s)
                <option value="{{ $s }}" {{ old('subject')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="cf">
            <label>{{ $site->contact_message_label ?? 'Message' }} *</label>
            <textarea name="message" placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px 28px;">
            <i class="fas fa-paper-plane"></i> {{ $site->contact_submit_text ?? 'Send Message' }}
          </button>
        </form>
      </div>

    </div>
  </div>
</section>

@endsection

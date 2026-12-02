@extends('layouts.app')
@section('title','Website Settings')
@section('subtitle','Fully customise every text, section and detail on the public website')
@section('content')
@php $s = $setting; @endphp

<form method="POST" action="{{ route('admin.website.site-settings.save') }}" enctype="multipart/form-data" class="space-y-5">
@csrf
@if($errors->any())
<div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-4 text-sm text-red-800">
    <strong>Fix the following:</strong>
    <ul class="mt-1 list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif
@if(session('success'))
<div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3 text-sm font-semibold text-emerald-800 flex items-center gap-2">
    <i class="fas fa-check-circle text-emerald-500"></i>{{ session('success') }}
</div>
@endif

{{-- Tab Navigation --}}
<div class="flex gap-1 p-1 bg-slate-100 rounded-2xl overflow-x-auto" id="wsTabs">
@foreach([
    ['identity','fa-school','Identity'],
    ['hero','fa-image','Hero'],
    ['home','fa-home','Home'],
    ['about','fa-info-circle','About'],
    ['academics','fa-graduation-cap','Academics'],
    ['admissions','fa-file-alt','Admissions'],
    ['portal','fa-shield-halved','Portal Page'],
    ['contact','fa-envelope','Contact'],
    ['footer','fa-layer-group','Footer']
] as [$id,$icon,$label])
<button type="button" onclick="wsTab('{{ $id }}')" id="wsbtn-{{ $id }}"
    class="ws-tab flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all text-slate-500 hover:text-slate-800">
    <i class="fas {{ $icon }} text-[10px]"></i> {{ $label }}
</button>
@endforeach
</div>

{{-- IDENTITY TAB --}}
<div id="ws-identity" class="ws-panel space-y-4">
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-[var(--primary-pale)] flex items-center gap-2">
            <i class="fas fa-school text-[var(--brand)]"></i>
            <h3 class="text-sm font-bold text-[var(--primary-text)]">School Identity</h3>
        </div>
        <div class="px-5 py-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="ws-label">Site / School Name *</label>
                <input type="text" name="site_name" value="{{ old('site_name',$s->site_name) }}" required class="ws-input">
            </div>
            <div>
                <label class="ws-label">Tagline <span class="normal-case font-normal text-gray-400">(shown in browser meta description)</span></label>
                <input type="text" name="tagline" value="{{ old('tagline',$s->tagline) }}" placeholder="Where Every Child Comes First" class="ws-input">
            </div>
            <div class="sm:col-span-2">
                <label class="ws-label">Announcement Bar Text <span class="normal-case font-normal text-gray-400">(shown in the gold bar at top of website — leave blank to hide it)</span></label>
                <input type="text" name="announcement_text" value="{{ old('announcement_text',$s->announcement_text ?? '') }}" placeholder="e.g. Applications for 2027/2028 are now open! Apply before 31st January." class="ws-input">
                <p class="text-[10px] text-gray-400 mt-1"><i class="fas fa-lightbulb mr-1 text-yellow-500"></i> This is separate from the tagline. Use it for time-sensitive announcements. Clear it when there's nothing to announce.</p>
            </div>
            <div>
                <label class="ws-label">Navbar Sub-text</label>
                <input type="text" name="nav_brand_sub" value="{{ old('nav_brand_sub',$s->nav_brand_sub ?? 'Education & Excellence') }}" class="ws-input">
            </div>
            <div>
                <label class="ws-label">Enroll Button Text</label>
                <input type="text" name="nav_enroll_text" value="{{ old('nav_enroll_text',$s->nav_enroll_text ?? 'Enroll Now') }}" class="ws-input">
            </div>
        </div>
    </div>

    {{-- Navigation Labels collapsible --}}
    <div class="ws-collapse" id="ws-id-navlabels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-id-navlabels')">
            <i class="fas fa-bars text-slate-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Navigation Menu Labels</p>
                <p class="text-[11px] text-slate-400">Rename the menu links in the navbar and mobile menu</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach([
                    ['nav_home_text','Home','Home'],
                    ['nav_about_text','About','About'],
                    ['nav_academics_text','Academics','Academics'],
                    ['nav_admissions_text','Admissions','Admissions'],
                    ['nav_gallery_text','Gallery','Gallery'],
                    ['nav_events_text','Events','Events'],
                    ['nav_blog_text','Blog','Blog'],
                    ['nav_staff_text','Staff','Staff'],
                    ['nav_contact_text','Contact','Contact'],
                    ['nav_portal_text','Portals Button','Portals'],
                    ['nav_enroll_text','Enroll Button','Enroll Now'],
                ] as [$name,$label,$default])
                <div>
                    <label class="ws-label">{{ $label }}</label>
                    <input type="text" name="{{ $name }}" value="{{ old($name, $s->{$name} ?? $default) }}" class="ws-input" placeholder="{{ $default }}">
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-green-50">
            <h3 class="text-sm font-bold text-green-900"><i class="fas fa-image text-green-500 mr-1.5"></i>School Logo</h3>
        </div>
        <div class="px-5 py-5">
            @if($s->logo_url)
            <img src="{{ $s->logo_url }}" class="h-14 mb-3 rounded-xl border border-gray-200 p-1">
            @endif
            <input type="file" name="logo" accept="image/*" class="text-sm text-gray-600">
        </div>
    </div>
</div>

{{-- HERO TAB --}}
<div id="ws-hero" class="ws-panel hidden space-y-4">

    {{-- Hero Text Content --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-indigo-50 flex items-center gap-2">
            <i class="fas fa-heading text-indigo-500"></i>
            <h3 class="text-sm font-bold text-indigo-900">Hero Text Content</h3>
        </div>
        <div class="px-5 py-5 space-y-4">
            <div>
                <label class="ws-label">Eyebrow Badge Text</label>
                <input type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow',$s->hero_eyebrow ?? 'Welcome to '.$s->site_name) }}" class="ws-input" placeholder="Welcome to Our School">
            </div>
            <div>
                <label class="ws-label">Hero Title <span class="normal-case font-normal text-gray-400">(wrap words in &lt;em&gt; for gold highlight)</span></label>
                <input type="text" name="hero_title" value="{{ old('hero_title',$s->hero_title) }}" class="ws-input" placeholder="Nurturing Young Minds for a <em>Bright Future</em>">
            </div>
            <div>
                <label class="ws-label">Hero Subtitle</label>
                <textarea name="hero_subtitle" rows="2" class="ws-input">{{ old('hero_subtitle',$s->hero_subtitle) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Primary Button Text</label>
                    <input type="text" name="hero_cta_primary_text" value="{{ old('hero_cta_primary_text',$s->hero_cta_primary_text ?? 'Apply Now') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Secondary Button Text</label>
                    <input type="text" name="hero_cta_secondary_text" value="{{ old('hero_cta_secondary_text',$s->hero_cta_secondary_text ?? 'Learn More') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Hero Layout --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-purple-50 flex items-center gap-2">
            <i class="fas fa-th-large text-purple-500"></i>
            <h3 class="text-sm font-bold text-purple-900">Layout & Content Position</h3>
        </div>
        <div class="px-5 py-5">
            <label class="ws-label mb-3">Hero Layout Style</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach([
                    ['split','fa-columns','Split','Text left, panel right (default)'],
                    ['centered','fa-align-center','Centered','Everything centered, no panel'],
                    ['fullscreen','fa-expand','Fullscreen','Centered with extra padding'],
                    ['minimal','fa-minus','Minimal','Title only, no buttons or stats'],
                ] as [$val,$icon,$label,$desc])
                <label class="relative cursor-pointer">
                    <input type="radio" name="hero_layout" value="{{ $val }}"
                           {{ (old('hero_layout',$s->hero_layout ?? 'split') === $val) ? 'checked' : '' }}
                           class="peer sr-only">
                    <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-indigo-300">
                        <i class="fas {{ $icon }} text-xl text-gray-400 peer-checked:text-indigo-600 mb-2 block"></i>
                        <div class="text-xs font-bold text-gray-800">{{ $label }}</div>
                        <div class="text-[10px] text-gray-400 mt-1 leading-tight">{{ $desc }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Hero Background --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-orange-50 flex items-center gap-2">
            <i class="fas fa-paint-brush text-orange-500"></i>
            <h3 class="text-sm font-bold text-orange-900">Hero Background</h3>
        </div>
        <div class="px-5 py-5 space-y-5">

            {{-- Background type selector --}}
            <div>
                <label class="ws-label mb-3">Background Type</label>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2" id="heroBgTypeSelector">
                    @foreach([
                        ['default','fa-layer-group','Default','Navy gradient'],
                        ['solid','fa-square','Solid','One flat colour'],
                        ['gradient','fa-fill-drip','Gradient','Two+ colours'],
                        ['glassmorphism','fa-glass-martini-alt','Glass','Frosted glass'],
                        ['image','fa-image','Image','Upload photo'],
                        ['video','fa-film','Video','URL or upload'],
                    ] as [$val,$icon,$label,$desc])
                    <label class="cursor-pointer">
                        <input type="radio" name="hero_bg_type" value="{{ $val }}"
                               {{ (old('hero_bg_type',$s->hero_bg_type ?? 'default') === $val) ? 'checked' : '' }}
                               class="peer sr-only" onchange="heroShowBgPanel('{{ $val }}')">
                        <div class="border-2 border-gray-200 rounded-xl p-3 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:border-orange-300">
                            <i class="fas {{ $icon }} text-lg text-gray-400 mb-1 block"></i>
                            <div class="text-xs font-bold text-gray-700">{{ $label }}</div>
                            <div class="text-[10px] text-gray-400 leading-tight">{{ $desc }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Solid colour panel --}}
            <div id="heroBg-solid" class="hero-bg-panel space-y-3 hidden">
                <div class="rounded-xl border border-orange-200 bg-orange-50/40 p-4">
                    <label class="ws-label">Background Colour</label>
                    <div class="flex items-center gap-3 mt-1">
                        <input type="color" name="hero_bg_solid_color"
                               value="{{ old('hero_bg_solid_color', $s->hero_bg_solid_color ?? 'var(--admin-nav)') }}"
                               class="w-12 h-10 rounded-lg border border-gray-300 cursor-pointer p-1">
                        <input type="text" id="solidColorText" value="{{ old('hero_bg_solid_color', $s->hero_bg_solid_color ?? 'var(--admin-nav)') }}"
                               class="ws-input w-32 font-mono" placeholder="var(--admin-nav)"
                               oninput="syncColor(this,'[name=hero_bg_solid_color]')">
                        <div id="solidPreview" class="flex-1 h-10 rounded-xl border border-gray-200"
                             style="background:{{ $s->hero_bg_solid_color ?? 'var(--admin-nav)' }}"></div>
                    </div>
                </div>
            </div>

            {{-- Gradient panel --}}
            <div id="heroBg-gradient" class="hero-bg-panel space-y-3 hidden">
                <div class="rounded-xl border border-orange-200 bg-orange-50/40 p-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="ws-label">From Colour</label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="hero_gradient_from"
                                       value="{{ old('hero_gradient_from', $s->hero_gradient_from ?? '#050d22') }}"
                                       class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5"
                                       oninput="updateGradientPreview()">
                                <input type="text" value="{{ old('hero_gradient_from', $s->hero_gradient_from ?? '#050d22') }}"
                                       class="ws-input font-mono" placeholder="#050d22"
                                       oninput="syncColor(this,'[name=hero_gradient_from]');updateGradientPreview()">
                            </div>
                        </div>
                        <div>
                            <label class="ws-label">Via Colour <span class="normal-case font-normal text-gray-400">(optional)</span></label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="hero_gradient_via"
                                       value="{{ old('hero_gradient_via', $s->hero_gradient_via ?? '') }}"
                                       class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5"
                                       oninput="updateGradientPreview()">
                                <input type="text" value="{{ old('hero_gradient_via', $s->hero_gradient_via ?? '') }}"
                                       class="ws-input font-mono" placeholder="#1e4db7 (optional)"
                                       oninput="syncColor(this,'[name=hero_gradient_via]');updateGradientPreview()">
                            </div>
                        </div>
                        <div>
                            <label class="ws-label">To Colour</label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="hero_gradient_to"
                                       value="{{ old('hero_gradient_to', $s->hero_gradient_to ?? '#122859') }}"
                                       class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5"
                                       oninput="updateGradientPreview()">
                                <input type="text" value="{{ old('hero_gradient_to', $s->hero_gradient_to ?? '#122859') }}"
                                       class="ws-input font-mono" placeholder="#122859"
                                       oninput="syncColor(this,'[name=hero_gradient_to]');updateGradientPreview()">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="ws-label">Gradient Angle: <span id="angleValue">{{ old('hero_gradient_angle', $s->hero_gradient_angle ?? 150) }}°</span></label>
                        <input type="range" name="hero_gradient_angle" min="0" max="360"
                               value="{{ old('hero_gradient_angle', $s->hero_gradient_angle ?? 150) }}"
                               class="w-full mt-2 accent-orange-500"
                               oninput="document.getElementById('angleValue').textContent=this.value+'°';updateGradientPreview()">
                    </div>
                    <div>
                        <label class="ws-label">Live Preview</label>
                        <div id="gradientPreview" class="mt-1 h-16 rounded-xl border border-gray-200"></div>
                    </div>
                </div>
            </div>

            {{-- Glassmorphism panel --}}
            <div id="heroBg-glassmorphism" class="hero-bg-panel space-y-3 hidden">
                <div class="rounded-xl border border-orange-200 bg-orange-50/40 p-4 space-y-4">
                    <p class="text-xs text-gray-500">Glassmorphism uses your gradient colours with a blur effect. Set your From/To colours below.</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="ws-label">From Colour</label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="hero_gradient_from"
                                       value="{{ old('hero_gradient_from', $s->hero_gradient_from ?? '#050d22') }}"
                                       class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                                <input type="text" value="{{ old('hero_gradient_from', $s->hero_gradient_from ?? '#050d22') }}"
                                       class="ws-input font-mono" placeholder="#050d22"
                                       oninput="syncColor(this,'[name=hero_gradient_from]')">
                            </div>
                        </div>
                        <div>
                            <label class="ws-label">To Colour</label>
                            <div class="flex items-center gap-2 mt-1">
                                <input type="color" name="hero_gradient_to"
                                       value="{{ old('hero_gradient_to', $s->hero_gradient_to ?? '#122859') }}"
                                       class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                                <input type="text" value="{{ old('hero_gradient_to', $s->hero_gradient_to ?? '#122859') }}"
                                       class="ws-input font-mono" placeholder="#122859"
                                       oninput="syncColor(this,'[name=hero_gradient_to]')">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="ws-label">Angle: <span id="glassAngleValue">{{ old('hero_gradient_angle', $s->hero_gradient_angle ?? 135) }}°</span></label>
                        <input type="range" name="hero_gradient_angle" min="0" max="360"
                               value="{{ old('hero_gradient_angle', $s->hero_gradient_angle ?? 135) }}"
                               class="w-full mt-2 accent-orange-500"
                               oninput="document.getElementById('glassAngleValue').textContent=this.value+'°'">
                    </div>
                </div>
            </div>

            {{-- Image panel --}}
            <div id="heroBg-image" class="hero-bg-panel space-y-3 hidden">
                <div class="rounded-xl border border-orange-200 bg-orange-50/40 p-4 space-y-3">
                    @if($s->hero_bg_image)
                    <div>
                        <label class="ws-label">Current Image</label>
                        <img src="{{ img_url($s->hero_bg_image) }}"
                             class="mt-1 h-32 w-full object-cover rounded-xl border border-gray-200"
                             onerror="this.style.display='none'">
                    </div>
                    @endif

                    {{-- Option A: paste a URL (works without Cloudinary, survives redeploys) --}}
                    <div>
                        <label class="ws-label">Image URL <span class="normal-case font-normal text-gray-400">(recommended – paste any public image URL)</span></label>
                        <div class="flex gap-2 mt-1">
                            <input type="url" name="hero_bg_image_url"
                                   id="hero_bg_image_url_input"
                                   value="{{ old('hero_bg_image_url', filter_var($s->hero_bg_image ?? '', FILTER_VALIDATE_URL) ? $s->hero_bg_image : '') }}"
                                   placeholder="https://example.com/your-school-hero.jpg"
                                   class="ws-input flex-1">
                            <button type="button" onclick="openGalleryPicker('hero_bg_image_url_input')"
                                    class="flex-shrink-0 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition">
                                <i class="fas fa-images"></i> Gallery
                            </button>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Paste a URL or click <strong>Gallery</strong> to pick an image you've already uploaded.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-gray-400 my-1">
                        <div class="flex-1 h-px bg-gray-200"></div><span>OR upload a file</span><div class="flex-1 h-px bg-gray-200"></div>
                    </div>

                    {{-- Option B: file upload (requires Cloudinary or persistent disk) --}}
                    <div>
                        <label class="ws-label">Upload Image File <span class="normal-case font-normal text-gray-400">(JPG, PNG, WebP – max 8MB – requires Cloudinary)</span></label>
                        <input type="file" name="hero_bg_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="mt-1 text-sm text-gray-600 block">
                        @if(!config('cloudinary.cloud_name'))
                        <p class="text-[10px] text-orange-500 mt-1">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Cloudinary not configured – uploaded files will be lost on next server restart. Use a URL instead.
                        </p>
                        @endif
                    </div>

                    <div>
                        <label class="ws-label">Dark Overlay Opacity: <span id="overlayValue">{{ old('hero_overlay_opacity', $s->hero_overlay_opacity ?? 40) }}%</span></label>
                        <input type="hidden" name="hero_overlay_opacity" id="heroOverlayHidden" value="{{ old('hero_overlay_opacity', $s->hero_overlay_opacity ?? 40) }}">
                        <input type="range" min="0" max="90"
                               value="{{ old('hero_overlay_opacity', $s->hero_overlay_opacity ?? 40) }}"
                               class="w-full mt-2 accent-orange-500"
                               oninput="document.getElementById('overlayValue').textContent=this.value+'%';document.getElementById('heroOverlayHidden').value=this.value">
                        <p class="text-[10px] text-gray-400 mt-1">Increase to darken image and make text more readable</p>
                    </div>

                    {{-- ── Multiple hero images slideshow (GCSL-style) ── --}}
                    <div class="pt-3 border-t border-orange-200">
                        <label class="ws-label flex items-center gap-2">
                            <i class="fas fa-images text-orange-400"></i>
                            Multiple Hero Images — Slideshow
                            <span class="font-normal normal-case text-gray-400">(up to 5 — auto crossfades every 5 s)</span>
                        </label>
                        <p class="text-[10px] text-blue-500 mb-2">
                            Paste public image URLs — one per row. Add up to 5 images and the hero will rotate through them like GCSL.
                            Leave all blank to use the single image above.
                        </p>
                        @php
                            $heroImgsRaw = $s->hero_bg_images ?? null;
                            $heroImgsSaved = [];
                            if ($heroImgsRaw) {
                                $decoded = json_decode(is_string($heroImgsRaw) ? $heroImgsRaw : json_encode($heroImgsRaw), true);
                                if (is_array($decoded)) $heroImgsSaved = array_values(array_filter($decoded));
                            }
                            while (count($heroImgsSaved) < 5) $heroImgsSaved[] = '';
                        @endphp
                        <div class="space-y-2" id="heroImgSlots">
                            @foreach($heroImgsSaved as $idx => $imgUrl)
                            @php
                                $stRaw = $s->hero_slide_texts ?? null;
                                $stArr = [];
                                if ($stRaw) { $dec = is_array($stRaw) ? $stRaw : json_decode(is_string($stRaw) ? $stRaw : json_encode($stRaw), true); if (is_array($dec)) $stArr = $dec; }
                                while (count($stArr) < 5) $stArr[] = ['title'=>'','subtitle'=>''];
                                $stTitle = $stArr[$idx]['title'] ?? '';
                                $stSub   = $stArr[$idx]['subtitle'] ?? '';
                            @endphp
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold text-gray-500 w-4">{{ $idx+1 }}</span>
                                    <input type="url"
                                           id="hero_bg_images_{{ $idx }}"
                                           value="{{ old('hero_bg_images.'.$idx, $imgUrl) }}"
                                           placeholder="https://example.com/image{{ $idx+1 }}.jpg"
                                           class="ws-input flex-1 text-xs"
                                           oninput="document.getElementById('heroBgImgMaster{{ $idx }}').value=this.value"
                                           onchange="document.getElementById('heroBgImgMaster{{ $idx }}').value=this.value">
                                    <button type="button" onclick="openGalleryPicker('hero_bg_images_{{ $idx }}')"
                                            class="flex-shrink-0 px-2.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition" title="Pick from Gallery">
                                        <i class="fas fa-images"></i>
                                    </button>
                                    @if($imgUrl)
                                    <img src="{{ $imgUrl }}" id="hero_bg_images_{{ $idx }}_preview"
                                         class="h-8 w-14 object-cover rounded border border-gray-200 flex-shrink-0" onerror="this.style.display='none'">
                                    @else
                                    <img id="hero_bg_images_{{ $idx }}_preview" class="h-8 w-14 object-cover rounded border border-gray-200 flex-shrink-0 hidden">
                                    @endif
                                </div>
                                <div class="grid grid-cols-2 gap-2 pl-6">
                                    <div>
                                        <label class="text-[10px] text-gray-500 font-semibold">Slide Title <span class="font-normal">(optional — overrides default hero title)</span></label>
                                        <input type="text" id="slide_title_{{ $idx }}"
                                               value="{{ old('slide_title.'.$idx, $stTitle) }}"
                                               placeholder="e.g. Nurturing Young Minds"
                                               class="ws-input mt-0.5 text-xs"
                                               oninput="document.getElementById('slideTitleMaster{{ $idx }}').value=this.value"
                                               onchange="document.getElementById('slideTitleMaster{{ $idx }}').value=this.value">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-gray-500 font-semibold">Slide Subtitle <span class="font-normal">(optional)</span></label>
                                        <input type="text" id="slide_subtitle_{{ $idx }}"
                                               value="{{ old('slide_subtitle.'.$idx, $stSub) }}"
                                               placeholder="Short description for this slide"
                                               class="ws-input mt-0.5 text-xs"
                                               oninput="document.getElementById('slideSubMaster{{ $idx }}').value=this.value"
                                               onchange="document.getElementById('slideSubMaster{{ $idx }}').value=this.value">
                                    </div>
                                </div>
                                @php $stAccent = $stArr[$idx]['accent_word'] ?? ''; @endphp
                                <div class="pl-6">
                                    <label class="text-[10px] text-gray-500 font-semibold">Accent Word(s) <span class="font-normal text-orange-500">(optional — the word(s) in the title to show in your brand colour, e.g. "Inspired")</span></label>
                                    <input type="text" id="slide_accent_{{ $idx }}"
                                           value="{{ old('slide_accent.'.$idx, $stAccent) }}"
                                           placeholder="e.g. Inspired"
                                           class="ws-input mt-0.5 text-xs"
                                           oninput="document.getElementById('slideAccentMaster{{ $idx }}').value=this.value"
                                           onchange="document.getElementById('slideAccentMaster{{ $idx }}').value=this.value">
                                    <p class="text-[10px] text-gray-400 mt-0.5">Must match exactly a word or phrase in the title above. That word will appear in your brand/gold colour.</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Images from Google Drive (shared), Cloudinary, Unsplash, or any public URL work. At least 2 URLs needed for slideshow to activate.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Video panel --}}
            <div id="heroBg-video" class="hero-bg-panel space-y-3 hidden">
                <div class="rounded-xl border border-orange-200 bg-orange-50/40 p-4 space-y-3">
                    <div>
                        <label class="ws-label">Video URL <span class="normal-case font-normal text-gray-400">(YouTube link or a direct, publicly-hosted MP4 URL)</span></label>
                        <input type="text" name="hero_bg_video_url"
                               value="{{ old('hero_bg_video_url', $s->hero_bg_video_url) }}"
                               class="ws-input mt-1" placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX">
                        <p class="text-[10px] text-gray-400 mt-1">
                            <strong>YouTube link</strong> (e.g. <code>https://youtube.com/watch?v=XXXXXXXXXXX</code>) — plays silently in background.<br>
                            <strong>Direct video file</strong> — paste any publicly-accessible MP4/WebM URL (e.g. from Cloudinary, your server, or a CDN). Pixabay/Pexels <em>download</em> links redirect through auth and won't play — upload the file to Cloudinary first if needed.
                        </p>
                    </div>
                    <div>
                        <label class="ws-label">Dark Overlay Opacity: <span id="videoOverlayValue">{{ old('hero_overlay_opacity', $s->hero_overlay_opacity ?? 45) }}%</span></label>
                        <input type="range" min="0" max="90"
                               value="{{ old('hero_overlay_opacity', $s->hero_overlay_opacity ?? 45) }}"
                               class="w-full mt-2 accent-orange-500"
                               oninput="document.getElementById('videoOverlayValue').textContent=this.value+'%';document.getElementById('heroOverlayHidden').value=this.value">
                    </div>
                </div>
            </div>

            {{-- Default panel (informational only) --}}
            <div id="heroBg-default" class="hero-bg-panel">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-sm text-gray-500 flex items-center gap-2">
                        <i class="fas fa-info-circle text-gray-400"></i>
                        Using the default navy gradient background. Select another type above to customise.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Theme Colors --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-rose-50 flex items-center gap-2">
            <i class="fas fa-palette text-rose-500"></i>
            <h3 class="text-sm font-bold text-rose-900">Theme Colors</h3>
        </div>
        <div class="px-5 py-5 space-y-6">
            @php
            $tc  = $s->theme ?? \App\Models\Website\SiteSetting::defaultTheme();
            $wtc = $s->websiteTheme ?? \App\Models\Website\SiteSetting::defaultWebsiteTheme();
            @endphp

            {{-- �"?�"? WEBSITE THEME �"?�"? --}}
            <div class="rounded-xl border border-blue-200 bg-blue-50/40 p-4 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-blue-800">Public Website Colors</h4>
                        <p class="text-[10px] text-blue-500 mt-0.5">Only affects the public-facing website – homepage, about, admissions, etc.</p>
                    </div>
                    <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-semibold">Website only</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach([
                        ['wt_primary',  'Primary (Gold)',   'Buttons, highlights, links',        $wtc['primary']],
                        ['wt_secondary','Secondary (Navy)', 'Headings, hero backgrounds, cards',  $wtc['secondary']],
                        ['wt_accent',   'Accent',          'Badges, active states, icons',        $wtc['accent']],
                        ['wt_text',     'Body Text',       'Main paragraph text colour',          $wtc['text']],
                        ['wt_bg',       'Page Background', 'White / off-white page bg',           $wtc['bg']],
                        ['wt_navBg',    'Navbar Background','Website top navbar colour',          $wtc['navBg']],
                    ] as [$name,$label,$desc,$val])
                    <div>
                        <label class="ws-label">{{ $label }}</label>
                        <p class="text-[10px] text-gray-400 mb-2">{{ $desc }}</p>
                        <div class="flex items-center gap-2">
                            <input type="color" name="{{ $name }}" value="{{ $val }}"
                                   class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5 wt-picker"
                                   oninput="updateWebsitePreview()">
                            <input type="text" value="{{ $val }}" class="ws-input font-mono flex-1 wt-text"
                                   data-picker="{{ $name }}"
                                   oninput="syncColorInput(this);updateWebsitePreview()">
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Website preview strip --}}
                <div>
                    <label class="ws-label mb-1">Preview</label>
                    <div class="flex rounded-xl overflow-hidden h-8 border border-gray-200">
                        @foreach(['wt_primary'=>$wtc['primary'],'wt_secondary'=>$wtc['secondary'],'wt_accent'=>$wtc['accent'],'wt_navBg'=>$wtc['navBg'],'wt_bg'=>$wtc['bg']] as $n=>$v)
                        <div class="flex-1" id="wtp-{{ $n }}" style="background:{{ $v }}"></div>
                        @endforeach
                    </div>
                    <div class="flex text-[9px] text-gray-400 mt-0.5">
                        <div class="flex-1 text-center">Primary</div>
                        <div class="flex-1 text-center">Secondary</div>
                        <div class="flex-1 text-center">Accent</div>
                        <div class="flex-1 text-center">Navbar</div>
                        <div class="flex-1 text-center">Page BG</div>
                    </div>
                </div>

                {{-- Website presets --}}
                <div>
                    <label class="ws-label mb-2">Quick Presets</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach([
                            ['Navy & Gold',    '#e9a422','var(--admin-nav)','#0891b2','#3a3830','#ffffff','var(--admin-nav)'],
                            ['Forest Green',   '#22c55e','#14532d','#0ea5e9','#1c1917','#f7fef7','#14532d'],
                            ['Royal Purple',   '#a855f7','#3b0764','#06b6d4','#1e1b4b','#faf5ff','#3b0764'],
                            ['Crimson Red',    '#ef4444','#450a0a','#f97316','#1c1917','#fff5f5','#450a0a'],
                            ['Ocean Blue',     '#3b82f6','#1e3a5f','#0ea5e9','#1e293b','#f0f9ff','#1e3a5f'],
                            ['Warm Amber',     '#f59e0b','#78350f','#10b981','#292524','#fffbeb','#78350f'],
                            ['Rose Gold',      '#f43f5e','#1c0a14','#fb923c','#1c1917','#fff1f2','#1c0a14'],
                            ['Emerald Fresh',  '#10b981','#064e3b','#3b82f6','#1c2520','#ecfdf5','#064e3b'],
                        ] as [$pn,$pp,$ps,$pa,$pt,$pb,$pnb])
                        <button type="button"
                                onclick="applyWebsitePreset('{{ $pp }}','{{ $ps }}','{{ $pa }}','{{ $pt }}','{{ $pb }}','{{ $pnb }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 hover:border-blue-400 transition-colors bg-white flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full" style="background:{{ $pp }}"></span>
                            <span class="w-3 h-3 rounded-full" style="background:{{ $ps }}"></span>
                            {{ $pn }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- �"?�"? ADMIN THEME �"?�"? --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Admin Panel Colors</h4>
                        <p class="text-[10px] text-slate-500 mt-0.5">Only affects the admin dashboard sidebar and buttons – not the public website.</p>
                    </div>
                    <span class="text-[10px] bg-slate-200 text-slate-700 px-2 py-1 rounded-full font-semibold">Admin only</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach([
                        ['theme_adminPrimary','Admin Primary',  'Sidebar highlights & buttons', $tc['adminPrimary'] ?? 'var(--brand)'],
                        ['theme_adminNav',    'Admin Sidebar',  'Sidebar background colour',    $tc['adminNav']     ?? 'var(--admin-nav)'],
                        ['theme_accent',      'Accent / Teal',  'Student portal active states', $tc['accent']       ?? '#0891b2'],
                        ['theme_primary',     'Admin Gold',     'Admin button base colour',     $tc['primary']      ?? '#e9a422'],
                    ] as [$name,$label,$desc,$val])
                    <div>
                        <label class="ws-label">{{ $label }}</label>
                        <p class="text-[10px] text-gray-400 mb-2">{{ $desc }}</p>
                        <div class="flex items-center gap-2">
                            <input type="color" name="{{ $name }}" value="{{ $val }}"
                                   class="w-10 h-9 rounded-lg border border-gray-300 cursor-pointer p-0.5 admin-picker"
                                   oninput="updateAdminPreview()">
                            <input type="text" value="{{ $val }}" class="ws-input font-mono flex-1 admin-text"
                                   data-picker="{{ $name }}"
                                   oninput="syncColorInput(this);updateAdminPreview()">
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Admin preview strip --}}
                <div>
                    <label class="ws-label mb-1">Preview</label>
                    <div class="flex rounded-xl overflow-hidden h-8 border border-gray-200">
                        @foreach(['theme_adminNav'=>($tc['adminNav']??'var(--admin-nav)'),'theme_adminPrimary'=>($tc['adminPrimary']??'var(--brand)'),'theme_accent'=>($tc['accent']??'#0891b2')] as $n=>$v)
                        <div class="flex-1" id="atp-{{ $n }}" style="background:{{ $v }}"></div>
                        @endforeach
                    </div>
                    <div class="flex text-[9px] text-gray-400 mt-0.5">
                        <div class="flex-1 text-center">Sidebar BG</div>
                        <div class="flex-1 text-center">Primary</div>
                        <div class="flex-1 text-center">Accent</div>
                    </div>
                </div>

                {{-- Admin presets --}}
                <div>
                    <label class="ws-label mb-2">Quick Presets</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach([
                            ['Dark Navy & Gold', 'var(--brand)','var(--admin-nav)','#0891b2','#e9a422'],
                            ['Dark Green',       '#22c55e','#052e16','#0ea5e9','#16a34a'],
                            ['Dark Purple',      '#a855f7','#2e1065','#06b6d4','#9333ea'],
                            ['Dark Red',         '#ef4444','#27272a','#f97316','#dc2626'],
                            ['Slate Blue',       '#3b82f6','#0f172a','#0ea5e9','#2563eb'],
                        ] as [$pn,$pap,$pan,$paa,$pp])
                        <button type="button"
                                onclick="applyAdminPreset('{{ $pap }}','{{ $pan }}','{{ $paa }}','{{ $pp }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 hover:border-slate-400 transition-colors bg-white flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full" style="background:{{ $pan }}"></span>
                            <span class="w-3 h-3 rounded-full" style="background:{{ $pap }}"></span>
                            {{ $pn }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- HOME TAB --}}
<div id="ws-home" class="ws-panel hidden space-y-4">
    @foreach([
        ['programs','fa-graduation-cap','Programs','Our Programs','Programs Designed for Every Stage'],
        ['testimonials','fa-quote-right','Testimonials','Parent Reviews','What Parents Say'],
        ['blog','fa-newspaper','Blog','Latest News','From Our Blog'],
        ['events','fa-calendar-alt','Events','School Calendar','Upcoming Events']
    ] as [$key,$icon,$label,$defaultEyebrow,$defaultTitle])
    <div class="ws-collapse" id="ws-home-{{ $key }}">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-home-{{ $key }}')">
            <i class="fas {{ $icon }} text-slate-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">{{ $label }} Section</p>
                <p class="text-[11px] text-slate-400">Eyebrow, title and subtitle</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">Eyebrow</label>
                    <input type="text" name="{{ $key }}_eyebrow" value="{{ old($key.'_eyebrow',$s->{$key.'_eyebrow'} ?? $defaultEyebrow) }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Title</label>
                    <input type="text" name="{{ $key }}_title" value="{{ old($key.'_title',$s->{$key.'_title'} ?? $defaultTitle) }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Subtitle</label>
                    <input type="text" name="{{ $key }}_subtitle" value="{{ old($key.'_subtitle',$s->{$key.'_subtitle'} ?? '') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{-- CTA Banner --}}
    <div class="ws-collapse" id="ws-home-cta">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-home-cta')">
            <i class="fas fa-bullhorn text-amber-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Call-to-Action Banner</p>
                <p class="text-[11px] text-slate-400">CTA title and subtitle shown on homepage</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="space-y-3">
                <div>
                    <label class="ws-label">CTA Title</label>
                    <input type="text" name="cta_title" value="{{ old('cta_title',$s->cta_title ?? 'Ready to Join Our Family?') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">CTA Subtitle</label>
                    <input type="text" name="cta_subtitle" value="{{ old('cta_subtitle',$s->cta_subtitle ?? 'Applications are open. Spots are limited.') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Home page button/label texts --}}
    <div class="ws-collapse" id="ws-home-labels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-home-labels')">
            <i class="fas fa-tags text-amber-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Home Page Labels & Button Texts</p>
                <p class="text-[11px] text-slate-400">Every button and label on the home page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div><label class="ws-label">Page Title (browser tab)</label><input type="text" name="home_page_title" value="{{ old('home_page_title',$s->home_page_title ?? 'Welcome') }}" class="ws-input"></div>
                <div><label class="ws-label">News Badge Text</label><input type="text" name="home_news_badge" value="{{ old('home_news_badge',$s->home_news_badge ?? 'News') }}" class="ws-input"></div>
                <div><label class="ws-label">"Read More" Link Text</label><input type="text" name="home_read_more_text" value="{{ old('home_read_more_text',$s->home_read_more_text ?? 'Read more') }}" class="ws-input"></div>
                <div><label class="ws-label">"Explore" Program Link</label><input type="text" name="home_explore_text" value="{{ old('home_explore_text',$s->home_explore_text ?? 'Explore') }}" class="ws-input"></div>
                <div><label class="ws-label">"View All Programs" Button</label><input type="text" name="home_view_all_programs_text" value="{{ old('home_view_all_programs_text',$s->home_view_all_programs_text ?? 'View All Programs') }}" class="ws-input"></div>
                <div><label class="ws-label">Program Card Badge Text</label><input type="text" name="home_prog_badge_text" value="{{ old('home_prog_badge_text',$s->home_prog_badge_text ?? 'Program') }}" class="ws-input"></div>
                <div><label class="ws-label">CTA Primary Button</label><input type="text" name="cta_primary_text" value="{{ old('cta_primary_text',$s->cta_primary_text ?? 'Apply Now') }}" class="ws-input"></div>
                <div><label class="ws-label">CTA Secondary Button</label><input type="text" name="cta_secondary_text" value="{{ old('cta_secondary_text',$s->cta_secondary_text ?? 'Contact Us') }}" class="ws-input"></div>
            </div>
        </div>
    </div>
</div>

{{-- ABOUT TAB --}}
<div id="ws-about" class="ws-panel hidden space-y-4">

    {{-- Page hero --}}
    <div class="ws-collapse" id="ws-about-hero">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-about-hero')">
            <i class="fas fa-heading text-blue-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">About Page Hero</p>
                <p class="text-[11px] text-slate-400">The banner title, subtitle and background image at the top of the About page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="ws-label">Hero Title</label>
                    <input type="text" name="about_hero_title" value="{{ old('about_hero_title', $s->about_hero_title ?? 'About Our School') }}" class="ws-input" placeholder="About Our School">
                </div>
                <div>
                    <label class="ws-label">Hero Subtitle</label>
                    <input type="text" name="about_hero_subtitle" value="{{ old('about_hero_subtitle', $s->about_hero_subtitle ?? 'Learn more about our history, mission and values') }}" class="ws-input">
                </div>
            </div>

            {{-- About hero background image --}}
            <div class="rounded-xl border border-blue-200 bg-blue-50/40 p-4 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wide text-blue-800"><i class="fas fa-image mr-1"></i> Hero Background Image</h4>
                <p class="text-[11px] text-blue-600">Upload or paste a URL for the About page hero background. If none set, the theme colour is used automatically.</p>

                @if(!empty($s->about_hero_image))
                <div>
                    <label class="ws-label">Current Image</label>
                    <div class="flex items-center gap-3 mt-1">
                        <img src="{{ filter_var($s->about_hero_image, FILTER_VALIDATE_URL) ? $s->about_hero_image : \Illuminate\Support\Facades\Storage::disk('public')->url($s->about_hero_image) }}"
                             class="h-20 rounded-xl object-cover border border-gray-200 w-40" onerror="this.style.display='none'">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-red-600">
                            <input type="checkbox" name="remove_about_hero_image" value="1" class="rounded">
                            Remove image (use theme colour)
                        </label>
                    </div>
                </div>
                @endif

                <div>
                    <label class="ws-label">Paste Image URL</label>
                    <div class="flex gap-2 mt-1">
                        <input type="url" name="about_hero_image"
                               value="{{ old('about_hero_image', $s->about_hero_image) }}"
                               id="about_hero_image_input"
                               class="ws-input flex-1" placeholder="https://example.com/campus-photo.jpg"
                               oninput="document.getElementById('aboutImgMaster').value=this.value"
                               onchange="document.getElementById('aboutImgMaster').value=this.value">
                        <button type="button" onclick="openGalleryPicker('about_hero_image_input')"
                                class="flex-shrink-0 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition">
                            <i class="fas fa-images"></i> Gallery
                        </button>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">Paste any public image URL — or click <strong>Gallery</strong> to pick from your uploaded images.</p>
                </div>

                <div>
                    <label class="ws-label">Or Upload a File <span class="normal-case font-normal text-gray-400">(JPG, PNG, WebP — max 5MB)</span></label>
                    <input type="file" name="about_hero_image_file" accept="image/jpeg,image/png,image/jpg,image/webp" class="mt-1 text-sm text-gray-600 block">
                </div>

                {{-- Overlay opacity slider --}}
                <div class="pt-2 border-t border-blue-100">
                    @php $aboutOvVal = old('about_hero_overlay', $s->attributes['about_hero_overlay'] ?? 55); @endphp
                    <label class="ws-label">Hero Overlay Opacity: <span id="aboutOverlayVal">{{ $aboutOvVal }}%</span></label>
                    <p class="text-[10px] text-gray-400 mb-1">Controls how dark the brand-colour tint is over your photo. Higher = more readable text, more colour tint.</p>
                    <input type="hidden" id="aboutOverlayHidden" value="{{ $aboutOvVal }}">
                    <input type="range" min="0" max="90" value="{{ $aboutOvVal }}"
                           class="w-full accent-orange-500"
                           oninput="document.getElementById('aboutOverlayVal').textContent=this.value+'%';document.getElementById('aboutOverlayMaster').value=this.value">
                    <div class="flex justify-between text-[10px] text-gray-400 mt-0.5"><span>0% — full image</span><span>90% — heavy tint</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-about-mv">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-about-mv')">
            <i class="fas fa-bullseye text-blue-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Mission &amp; Vision</p>
                <p class="text-[11px] text-slate-400">The school's mission and vision statements</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Mission</label>
                    <textarea name="mission" rows="3" class="ws-input">{{ old('mission',$s->mission) }}</textarea>
                </div>
                <div>
                    <label class="ws-label">Vision</label>
                    <textarea name="vision" rows="3" class="ws-input">{{ old('vision',$s->vision) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-about-story">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-about-story')">
            <i class="fas fa-book-open text-blue-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Our Story / History</p>
                <p class="text-[11px] text-slate-400">Background and history of the school</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div>
                <label class="ws-label">Our Story / History</label>
                <textarea name="about_story_text" rows="4" class="ws-input">{{ old('about_story_text',$s->about_story_text ?? $s->history) }}</textarea>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-about-staff">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-about-staff')">
            <i class="fas fa-users text-blue-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Staff Section</p>
                <p class="text-[11px] text-slate-400">Heading for the staff / team showcase</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">Staff Eyebrow</label>
                    <input type="text" name="staff_eyebrow" value="{{ old('staff_eyebrow',$s->staff_eyebrow ?? 'Meet the Team') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Staff Title</label>
                    <input type="text" name="staff_title" value="{{ old('staff_title',$s->staff_title ?? 'Our Dedicated Educators') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Staff Subtitle</label>
                    <input type="text" name="staff_subtitle" value="{{ old('staff_subtitle',$s->staff_subtitle ?? 'Passionate professionals committed to every child\'s success.') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    {{-- About labels --}}
    <div class="ws-collapse" id="ws-about-labels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-about-labels')">
            <i class="fas fa-tags text-blue-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">About Page Labels & Button Texts</p>
                <p class="text-[11px] text-slate-400">Every section heading and button on the About page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div><label class="ws-label">Mission Card Title</label><input type="text" name="about_mission_card_title" value="{{ old('about_mission_card_title',$s->about_mission_card_title ?? 'Our Mission') }}" class="ws-input"></div>
                <div><label class="ws-label">Vision Card Title</label><input type="text" name="about_vision_card_title" value="{{ old('about_vision_card_title',$s->about_vision_card_title ?? 'Our Vision') }}" class="ws-input"></div>
                <div><label class="ws-label">History Section Eyebrow</label><input type="text" name="about_history_eyebrow" value="{{ old('about_history_eyebrow',$s->about_history_eyebrow ?? 'Our History') }}" class="ws-input"></div>
                <div><label class="ws-label">Story Section Eyebrow</label><input type="text" name="about_story_eyebrow" value="{{ old('about_story_eyebrow',$s->about_story_eyebrow ?? 'Our Story') }}" class="ws-input"></div>
                <div><label class="ws-label">Values Section Eyebrow</label><input type="text" name="about_values_eyebrow" value="{{ old('about_values_eyebrow',$s->about_values_eyebrow ?? 'What We Stand For') }}" class="ws-input"></div>
                <div><label class="ws-label">Apply Button Text</label><input type="text" name="about_apply_btn_text" value="{{ old('about_apply_btn_text',$s->about_apply_btn_text ?? 'Apply Now') }}" class="ws-input"></div>
                <div><label class="ws-label">Contact Button Text</label><input type="text" name="about_contact_btn_text" value="{{ old('about_contact_btn_text',$s->about_contact_btn_text ?? 'Contact Us') }}" class="ws-input"></div>
                <div><label class="ws-label">CTA Title</label><input type="text" name="about_cta_title" value="{{ old('about_cta_title',$s->about_cta_title ?? 'Ready to Be Part of Our Story?') }}" class="ws-input"></div>
                <div><label class="ws-label">CTA Subtitle</label><input type="text" name="about_cta_subtitle" value="{{ old('about_cta_subtitle',$s->about_cta_subtitle ?? 'Applications for the new academic year are now open.') }}" class="ws-input"></div>
            </div>
        </div>
    </div>
</div>

{{-- ACADEMICS TAB --}}
<div id="ws-academics" class="ws-panel hidden space-y-4">
    <div class="ws-collapse" id="ws-acad-hero">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-hero')">
            <i class="fas fa-heading text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Academics Page Hero</p>
                <p class="text-[11px] text-slate-400">Top banner title and subtitle</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="ws-label">Page Hero Title (supports &lt;em&gt;)</label>
                    <input type="text" name="academics_hero_title" value="{{ old('academics_hero_title',$s->academics_hero_title ?? 'Our Academic Programs') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Page Hero Subtitle</label>
                    <input type="text" name="academics_hero_subtitle" value="{{ old('academics_hero_subtitle',$s->academics_hero_subtitle ?? 'Carefully designed programs rooted in academic excellence and Kingdom values.') }}" class="ws-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Hero Background Image URL</label>
                    <div class="flex gap-2 mt-1">
                        <input type="url" name="academics_hero_image" id="academics_hero_image_input"
                               value="{{ old('academics_hero_image',$s->academics_hero_image) }}"
                               class="ws-input flex-1" placeholder="https://... (blank = theme colour)"
                               oninput="document.getElementById('acImgMaster').value=this.value"
                               onchange="document.getElementById('acImgMaster').value=this.value">
                        <button type="button" onclick="openGalleryPicker('academics_hero_image_input')"
                                class="flex-shrink-0 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition">
                            <i class="fas fa-images"></i> Gallery
                        </button>
                    </div>
                </div>
                <div>
                    <label class="ws-label">Or Upload Image</label>
                    <input type="file" name="academics_hero_image_file" accept="image/*" class="text-sm text-gray-600 block mt-1">
                </div>
            </div>
            {{-- Overlay opacity slider --}}
            @php $acOvVal = old('academics_hero_overlay', $s->attributes['academics_hero_overlay'] ?? 55); @endphp
            <div class="mt-3 p-3 rounded-xl bg-indigo-50 border border-indigo-100">
                <label class="ws-label">Hero Overlay Opacity: <span id="acOverlayVal">{{ $acOvVal }}%</span></label>
                <p class="text-[10px] text-gray-400 mb-1">Controls the dark brand-colour tint over your hero image. Higher = more readable text.</p>
                <input type="hidden" id="acOverlayHidden" value="{{ $acOvVal }}">
                <input type="range" min="0" max="90" value="{{ $acOvVal }}" class="w-full accent-indigo-500"
                       oninput="document.getElementById('acOverlayVal').textContent=this.value+'%';document.getElementById('acOverlayMaster').value=this.value">
                <div class="flex justify-between text-[10px] text-gray-400 mt-0.5"><span>0% — full image</span><span>90% — heavy tint</span></div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-acad-section">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-section')">
            <i class="fas fa-list-ul text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Programs Section Heading</p>
                <p class="text-[11px] text-slate-400">Eyebrow, title and subtitle for the programs section</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">Section Eyebrow</label>
                    <input type="text" name="academics_eyebrow" value="{{ old('academics_eyebrow',$s->academics_eyebrow ?? 'What We Offer') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Section Title</label>
                    <input type="text" name="academics_section_title" value="{{ old('academics_section_title',$s->academics_section_title ?? 'Programs for Every Learner') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Section Subtitle</label>
                    <input type="text" name="academics_section_subtitle" value="{{ old('academics_section_subtitle',$s->academics_section_subtitle ?? 'Every program is thoughtfully designed to develop knowledge, character, and skills.') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-acad-labels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-labels')">
            <i class="fas fa-tags text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Program Card Labels</p>
                <p class="text-[11px] text-slate-400">Labels for curriculum, highlights and schedule</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">Curriculum Section Label</label>
                    <input type="text" name="academics_curriculum_label" value="{{ old('academics_curriculum_label',$s->academics_curriculum_label ?? 'Curriculum Overview') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Highlights Section Label</label>
                    <input type="text" name="academics_highlights_label" value="{{ old('academics_highlights_label',$s->academics_highlights_label ?? 'Program Highlights') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Schedule Section Label</label>
                    <input type="text" name="academics_schedule_label" value="{{ old('academics_schedule_label',$s->academics_schedule_label ?? 'Schedule') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-acad-empty">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-empty')">
            <i class="fas fa-info-circle text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Empty State &amp; Button Texts</p>
                <p class="text-[11px] text-slate-400">Message and button labels when no programs exist</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">No Programs Message</label>
                    <input type="text" name="academics_empty_text" value="{{ old('academics_empty_text',$s->academics_empty_text ?? 'Our programs are being updated. Check back soon!') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Apply Button Text (on each program card)</label>
                    <input type="text" name="academics_apply_btn" value="{{ old('academics_apply_btn',$s->academics_apply_btn ?? 'Apply Now') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Contact Button Text (empty state)</label>
                    <input type="text" name="academics_contact_btn" value="{{ old('academics_contact_btn',$s->academics_contact_btn ?? 'Contact Us') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-acad-cta">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-cta')">
            <i class="fas fa-bullhorn text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">CTA Section</p>
                <p class="text-[11px] text-slate-400">Bottom enrollment banner and buttons</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="rounded-xl border border-teal-200 bg-teal-50/50 p-4 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-teal-900">Bottom Enrollment Banner</h4>
                <div>
                    <label class="ws-label">Banner Text</label>
                    <input type="text" name="academics_cta_text" value="{{ old('academics_cta_text',$s->academics_cta_text ?? 'Ready to enroll your child? Spaces fill up fast.') }}" class="ws-input">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="ws-label">Button 1 Text (Apply)</label>
                        <input type="text" name="academics_cta_btn1_text" value="{{ old('academics_cta_btn1_text',$s->academics_cta_btn1_text ?? 'Apply Now') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Button 2 Text (Admissions)</label>
                        <input type="text" name="academics_cta_btn2_text" value="{{ old('academics_cta_btn2_text',$s->academics_cta_btn2_text ?? 'Admissions Info') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Button 3 Text (Contact)</label>
                        <input type="text" name="academics_cta_btn3_text" value="{{ old('academics_cta_btn3_text',$s->academics_cta_btn3_text ?? 'Contact Us') }}" class="ws-input">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Academics card labels --}}
    <div class="ws-collapse" id="ws-acad-card-labels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-acad-card-labels')">
            <i class="fas fa-id-card text-teal-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Program Card Labels</p>
                <p class="text-[11px] text-slate-400">Badge text, button labels and status text on each program card</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div><label class="ws-label">Program Badge Text</label><input type="text" name="academics_prog_badge_text" value="{{ old('academics_prog_badge_text',$s->academics_prog_badge_text ?? 'Program') }}" class="ws-input" placeholder="Program"></div>
                <div><label class="ws-label">"Details" Button Text</label><input type="text" name="academics_details_btn" value="{{ old('academics_details_btn',$s->academics_details_btn ?? 'Details') }}" class="ws-input" placeholder="Details"></div>
                <div><label class="ws-label">"Less" Button Text</label><input type="text" name="academics_less_btn" value="{{ old('academics_less_btn',$s->academics_less_btn ?? 'Less') }}" class="ws-input" placeholder="Less"></div>
                <div><label class="ws-label">Open Enrolment Text</label><input type="text" name="academics_open_enrolment" value="{{ old('academics_open_enrolment',$s->academics_open_enrolment ?? 'Open enrolment') }}" class="ws-input" placeholder="Open enrolment"></div>
                <div><label class="ws-label">Level Prefix (before number)</label><input type="text" name="academics_level_prefix" value="{{ old('academics_level_prefix',$s->academics_level_prefix ?? 'Level') }}" class="ws-input" placeholder="Level"></div>
            </div>
        </div>
    </div>
</div>

{{-- ADMISSIONS TAB --}}
<div id="ws-admissions" class="ws-panel hidden space-y-4">

    {{-- Page hero --}}
    <div class="ws-collapse" id="ws-adm-hero">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-adm-hero')">
            <i class="fas fa-heading text-orange-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Admissions Page Hero</p>
                <p class="text-[11px] text-slate-400">The banner title and subtitle at the top of the Admissions page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="ws-label">Hero Title</label>
                    <input type="text" name="admissions_hero_title" value="{{ old('admissions_hero_title', $s->admissions_hero_title ?? 'Admissions') }}" class="ws-input" placeholder="Admissions">
                </div>
                <div>
                    <label class="ws-label">Hero Subtitle</label>
                    <input type="text" name="admissions_hero_subtitle" value="{{ old('admissions_hero_subtitle', $s->admissions_hero_subtitle ?? 'Begin your journey with us') }}" class="ws-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Hero Background Image URL</label>
                    <div class="flex gap-2 mt-1">
                        <input type="url" name="admissions_hero_image" id="admissions_hero_image_input"
                               value="{{ old('admissions_hero_image',$s->admissions_hero_image) }}"
                               class="ws-input flex-1" placeholder="https://... (blank = theme colour)"
                               oninput="document.getElementById('admImgMaster').value=this.value"
                               onchange="document.getElementById('admImgMaster').value=this.value">
                        <button type="button" onclick="openGalleryPicker('admissions_hero_image_input')"
                                class="flex-shrink-0 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition">
                            <i class="fas fa-images"></i> Gallery
                        </button>
                    </div>
                </div>
                <div>
                    <label class="ws-label">Or Upload Image</label>
                    <input type="file" name="admissions_hero_image_file" accept="image/*" class="text-sm text-gray-600 block mt-1">
                </div>
            </div>
            {{-- Overlay opacity slider --}}
            @php $admOvVal = old('admissions_hero_overlay', $s->attributes['admissions_hero_overlay'] ?? 55); @endphp
            <div class="mt-3 p-3 rounded-xl bg-green-50 border border-green-100">
                <label class="ws-label">Hero Overlay Opacity: <span id="admOverlayVal">{{ $admOvVal }}%</span></label>
                <p class="text-[10px] text-gray-400 mb-1">Controls the dark brand-colour tint over your hero image. Higher = more readable text.</p>
                <input type="hidden" id="admOverlayHidden" value="{{ $admOvVal }}">
                <input type="range" min="0" max="90" value="{{ $admOvVal }}" class="w-full accent-green-500"
                       oninput="document.getElementById('admOverlayVal').textContent=this.value+'%';document.getElementById('admOverlayMaster').value=this.value">
                <div class="flex justify-between text-[10px] text-gray-400 mt-0.5"><span>0% — full image</span><span>90% — heavy tint</span></div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-3">
                <div>
                    <label class="ws-label">Requirements Section Title</label>
                    <input type="text" name="admissions_req_title" value="{{ old('admissions_req_title', $s->admissions_req_title ?? 'Documents Needed') }}" class="ws-input" placeholder="Documents Needed">
                </div>
                <div>
                    <label class="ws-label">Requirements Section Subtitle</label>
                    <input type="text" name="admissions_req_subtitle" value="{{ old('admissions_req_subtitle', $s->admissions_req_subtitle ?? 'Please prepare the following documents') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-adm-header">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-adm-header')">
            <i class="fas fa-file-alt text-slate-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Admissions Header</p>
                <p class="text-[11px] text-slate-400">Eyebrow, process title and subtitle</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="ws-label">Eyebrow</label>
                    <input type="text" name="admissions_steps_eyebrow" value="{{ old('admissions_steps_eyebrow',$s->admissions_steps_eyebrow ?? 'Simple Process') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Process Title</label>
                    <input type="text" name="admissions_title" value="{{ old('admissions_title',$s->admissions_title ?? 'How to Apply in 4 Steps') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Process Subtitle</label>
                    <input type="text" name="admissions_subtitle" value="{{ old('admissions_subtitle',$s->admissions_subtitle ?? 'Enrolling your child is quick and easy.') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-adm-steps">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-adm-steps')">
            <i class="fas fa-list-ol text-slate-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Application Steps</p>
                <p class="text-[11px] text-slate-400">Number, title and description for each step</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div>
                <label class="ws-label">Application Steps</label>
                <div class="space-y-3 mt-2" id="stepsContainer">
                    @php
                    $steps = $s->admissions_steps ?? [
                        ['num'=>'1','title'=>'Fill Application','desc'=>'Complete our online form with your child\'s and parent\'s details.'],
                        ['num'=>'2','title'=>'Submit Documents','desc'=>'Provide the required documents listed below.'],
                        ['num'=>'3','title'=>'Orientation','desc'=>'Your child attends a brief, friendly orientation session.'],
                        ['num'=>'4','title'=>'Confirmation','desc'=>'Receive your official enrollment confirmation and welcome pack.'],
                    ];
                    @endphp
                    @foreach($steps as $i => $step)
                    <div class="grid grid-cols-12 gap-2 items-start bg-slate-50 rounded-xl p-3">
                        <div class="col-span-1">
                            <label class="ws-label">No.</label>
                            <input type="text" name="admissions_steps[{{ $i }}][num]" value="{{ old('admissions_steps.'.$i.'.num', $step['num']) }}" class="ws-input text-center" maxlength="3">
                        </div>
                        <div class="col-span-4">
                            <label class="ws-label">Step Title</label>
                            <input type="text" name="admissions_steps[{{ $i }}][title]" value="{{ old('admissions_steps.'.$i.'.title', $step['title']) }}" class="ws-input">
                        </div>
                        <div class="col-span-7">
                            <label class="ws-label">Description</label>
                            <input type="text" name="admissions_steps[{{ $i }}][desc]" value="{{ old('admissions_steps.'.$i.'.desc', $step['desc']) }}" class="ws-input">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="ws-collapse" id="ws-adm-req">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-adm-req')">
            <i class="fas fa-clipboard-check text-slate-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Requirements &amp; Info</p>
                <p class="text-[11px] text-slate-400">Required documents list and additional info box</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="space-y-4">
                <div>
                    <label class="ws-label">Requirements List (one per line)</label>
                    <textarea name="admissions_requirements" rows="6" class="ws-input">{{ old('admissions_requirements', is_array($s->admissions_requirements) ? implode("\n",$s->admissions_requirements) : "Birth certificate\nImmunisation records\n2 passport photos\nParent / guardian ID\nPrevious school records (if any)\nCompleted application form") }}</textarea>
                </div>
                <div>
                    <label class="ws-label">Info Panel Title</label>
                    <input type="text" name="admissions_info_panel_title" value="{{ old('admissions_info_panel_title',$s->admissions_info_panel_title ?? 'Key Information') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Additional Information Box</label>
                    <textarea name="admissions_info" rows="4" class="ws-input" placeholder="Office hours, contact info, or any extra notes shown in the info box...">{{ old('admissions_info',$s->admissions_info) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ section --}}
    <div class="ws-collapse" id="ws-adm-faq">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-adm-faq')">
            <i class="fas fa-question-circle text-orange-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">FAQ Section</p>
                <p class="text-[11px] text-slate-400">Heading and all 5 FAQ answers</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="space-y-4">
                <div class="grid grid-cols-3 gap-3">
                    <div><label class="ws-label">FAQ Eyebrow</label><input type="text" name="admissions_faq_eyebrow" value="{{ old('admissions_faq_eyebrow',$s->admissions_faq_eyebrow ?? 'FAQs') }}" class="ws-input"></div>
                    <div class="col-span-2"><label class="ws-label">FAQ Section Title</label><input type="text" name="admissions_faq_title" value="{{ old('admissions_faq_title',$s->admissions_faq_title ?? 'Frequently Asked Questions') }}" class="ws-input"></div>
                    <div class="col-span-3"><label class="ws-label">FAQ Section Subtitle</label><input type="text" name="admissions_faq_subtitle" value="{{ old('admissions_faq_subtitle',$s->admissions_faq_subtitle ?? 'Everything you need to know about joining us.') }}" class="ws-input"></div>
                </div>
                <hr class="border-slate-200">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">FAQ Answers (questions are fixed, answers are editable)</p>
                @foreach([
                    ['faq_applications_open', 'When do applications open?', 'Applications are open year-round. We recommend applying at least one term before your intended start date.'],
                    ['faq_age_groups',        'What age groups do you accept?', 'We welcome students across all our programme levels. Visit the Academics page to see the age range for each programme.'],
                    ['faq_process_duration',  'How long does the process take?', 'From application submission to confirmation typically takes 5–10 working days.'],
                    ['faq_scholarships',      'Are scholarships or bursaries available?', 'Yes — we offer merit-based and need-based support for eligible students. Contact our admissions office for details.'],
                    ['faq_visit',             'Can I visit the school before applying?', 'Absolutely. We encourage prospective students and families to schedule a campus visit. Contact us to arrange a tour.'],
                ] as [$name, $question, $default])
                <div>
                    <label class="ws-label text-indigo-700">Q: {{ $question }}</label>
                    <textarea name="{{ $name }}" rows="2" class="ws-input mt-1" placeholder="{{ $default }}">{{ old($name, $s->{$name} ?? $default) }}</textarea>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- PORTAL PAGE TAB --}}
<div id="ws-portal" class="ws-panel hidden space-y-4">

    <div class="rounded-xl bg-indigo-50 border border-indigo-100 px-4 py-3 text-xs text-indigo-700 mb-2">
        <i class="fas fa-info-circle mr-1"></i>
        These settings control the text on the <strong>Portals</strong> page — the page visitors see when they want to log in.
    </div>

    {{-- Left side intro --}}
    <div class="ws-collapse open" id="ws-portal-intro">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-portal-intro')">
            <i class="fas fa-heading text-indigo-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Intro / Left Panel Text</p>
                <p class="text-[11px] text-slate-400">The large headline and subtitle on the left side of the portal page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="space-y-3">
                <div>
                    <label class="ws-label">Main Headline</label>
                    <input type="text" name="portal_intro_title" value="{{ old('portal_intro_title', $s->portal_intro_title ?? 'Access Your Portals') }}" class="ws-input" placeholder="Access Your Portals">
                </div>
                <div>
                    <label class="ws-label">Subtitle</label>
                    <input type="text" name="portal_intro_subtitle" value="{{ old('portal_intro_subtitle', $s->portal_intro_subtitle ?? 'Choose your portal below to log in') }}" class="ws-input" placeholder="Choose your portal below to log in">
                </div>
                <div>
                    <label class="ws-label">Help / Info Note</label>
                    <input type="text" name="portal_help_text" value="{{ old('portal_help_text', $s->portal_help_text ?? 'Need help? Contact your school administrator.') }}" class="ws-input" placeholder="Need help? Contact your school administrator.">
                </div>
            </div>
        </div>
    </div>

    {{-- Portal card buttons --}}
    <div class="ws-collapse" id="ws-portal-btns">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-portal-btns')">
            <i class="fas fa-door-open text-indigo-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Portal Button Labels</p>
                <p class="text-[11px] text-slate-400">The titles and descriptions shown on each portal access button</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="space-y-4">
                @foreach([
                    ['teacher','fa-chalkboard-user','text-purple-600','Teacher Portal',  'Mark attendance and enter scores'],
                    ['student','fa-user-graduate',  'text-blue-600',  'Student Portal',  'Check results, attendance and fees'],
                    ['staff',  'fa-user-shield',    'text-green-600', 'Staff Portal',    'For accountants, secretaries and heads'],
                    ['parent', 'fa-users',          'text-amber-600', 'Parent Portal',   'Monitor your child\'s progress'],
                ] as [$key,$icon,$color,$defaultTitle,$defaultDesc])
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fas {{ $icon }} {{ $color }}"></i>
                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">{{ ucfirst($key) }} Portal</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="ws-label">Button Title</label>
                            <input type="text" name="portal_{{ $key }}_title" value="{{ old('portal_'.$key.'_title', $s->{'portal_'.$key.'_title'} ?? $defaultTitle) }}" class="ws-input" placeholder="{{ $defaultTitle }}">
                        </div>
                        <div>
                            <label class="ws-label">Button Description</label>
                            <input type="text" name="portal_{{ $key }}_desc" value="{{ old('portal_'.$key.'_desc', $s->{'portal_'.$key.'_desc'} ?? $defaultDesc) }}" class="ws-input" placeholder="{{ $defaultDesc }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- CONTACT TAB --}}
<div id="ws-contact" class="ws-panel hidden space-y-4">

    {{-- Contact page hero --}}
    <div class="ws-collapse" id="ws-ct-hero">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-ct-hero')">
            <i class="fas fa-heading text-green-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Contact Page Hero</p>
                <p class="text-[11px] text-slate-400">Banner title and subtitle at top of Contact page</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="ws-label">Hero Title (supports &lt;em&gt;)</label>
                    <input type="text" name="contact_hero_title" value="{{ old('contact_hero_title', $s->contact_hero_title ?? 'We\'d Love to Hear From You') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Hero Subtitle</label>
                    <input type="text" name="contact_hero_subtitle" value="{{ old('contact_hero_subtitle', $s->contact_hero_subtitle ?? 'Have a question or want to learn more? Our team is happy to help.') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Eyebrow Badge Text</label>
                    <input type="text" name="contact_eyebrow" value="{{ old('contact_eyebrow', $s->contact_eyebrow ?? 'Get In Touch') }}" class="ws-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Hero Background Image URL</label>
                    <div class="flex gap-2 mt-1">
                        <input type="url" name="contact_hero_image" id="contact_hero_image_input"
                               value="{{ old('contact_hero_image',$s->contact_hero_image) }}"
                               class="ws-input flex-1" placeholder="https://... (blank = theme colour)"
                               oninput="document.getElementById('ctImgMaster').value=this.value"
                               onchange="document.getElementById('ctImgMaster').value=this.value">
                        <button type="button" onclick="openGalleryPicker('contact_hero_image_input')"
                                class="flex-shrink-0 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 transition">
                            <i class="fas fa-images"></i> Gallery
                        </button>
                    </div>
                </div>
                <div>
                    <label class="ws-label">Or Upload Image</label>
                    <input type="file" name="contact_hero_image_file" accept="image/*" class="text-sm text-gray-600 block mt-1">
                </div>
            </div>
            {{-- Overlay opacity slider --}}
            @php $ctOvVal = old('contact_hero_overlay', $s->attributes['contact_hero_overlay'] ?? 55); @endphp
            <div class="mt-3 p-3 rounded-xl bg-rose-50 border border-rose-100">
                <label class="ws-label">Hero Overlay Opacity: <span id="ctOverlayVal">{{ $ctOvVal }}%</span></label>
                <p class="text-[10px] text-gray-400 mb-1">Controls the dark brand-colour tint over your hero image. Higher = more readable text.</p>
                <input type="hidden" id="ctOverlayHidden" value="{{ $ctOvVal }}">
                <input type="range" min="0" max="90" value="{{ $ctOvVal }}" class="w-full accent-rose-500"
                       oninput="document.getElementById('ctOverlayVal').textContent=this.value+'%';document.getElementById('ctOverlayMaster').value=this.value">
                <div class="flex justify-between text-[10px] text-gray-400 mt-0.5"><span>0% — full image</span><span>90% — heavy tint</span></div>
            </div>
        </div>
    </div>

    {{-- Info panel labels --}}
    <div class="ws-collapse" id="ws-ct-info">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-ct-info')">
            <i class="fas fa-info-circle text-green-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Info Panel Text</p>
                <p class="text-[11px] text-slate-400">Heading and subtitle for the contact info panel</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="ws-label">Info Panel Title</label>
                    <input type="text" name="contact_info_title" value="{{ old('contact_info_title', $s->contact_info_title ?? 'Find Us') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Info Panel Subtitle</label>
                    <input type="text" name="contact_info_subtitle" value="{{ old('contact_info_subtitle', $s->contact_info_subtitle ?? 'We\'re here Monday to Friday. Drop by, call, or send us a message.') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Form labels --}}
    <div class="ws-collapse" id="ws-ct-form">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-ct-form')">
            <i class="fas fa-paper-plane text-green-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Contact Form Text</p>
                <p class="text-[11px] text-slate-400">Form title, subtitle and button text</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-3 gap-3 mb-3">
                <div>
                    <label class="ws-label">Form Title</label>
                    <input type="text" name="contact_form_title" value="{{ old('contact_form_title', $s->contact_form_title ?? 'Send a Message') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Form Subtitle</label>
                    <input type="text" name="contact_form_subtitle" value="{{ old('contact_form_subtitle', $s->contact_form_subtitle ?? 'Fill in the form and we\'ll get back to you within one business day.') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Submit Button Text</label>
                    <input type="text" name="contact_submit_text" value="{{ old('contact_submit_text', $s->contact_submit_text ?? 'Send Message') }}" class="ws-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Contact form field labels --}}
    <div class="ws-collapse" id="ws-ct-form-labels">
        <div class="ws-collapse-hd" onclick="wsToggle('ws-ct-form-labels')">
            <i class="fas fa-keyboard text-green-500"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Contact Form Field Labels</p>
                <p class="text-[11px] text-slate-400">Every label and placeholder in the contact form</p>
            </div>
            <i class="fas fa-chevron-down ws-ch"></i>
        </div>
        <div class="ws-collapse-bd">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div><label class="ws-label">Name Field Label</label><input type="text" name="contact_name_label" value="{{ old('contact_name_label',$s->contact_name_label ?? 'Your Name') }}" class="ws-input"></div>
                <div><label class="ws-label">Email Field Label</label><input type="text" name="contact_email_field_label" value="{{ old('contact_email_field_label',$s->contact_email_field_label ?? 'Email Address') }}" class="ws-input"></div>
                <div><label class="ws-label">Phone Field Label</label><input type="text" name="contact_phone_field_label" value="{{ old('contact_phone_field_label',$s->contact_phone_field_label ?? 'Phone Number') }}" class="ws-input"></div>
                <div><label class="ws-label">Subject Field Label</label><input type="text" name="contact_subject_label" value="{{ old('contact_subject_label',$s->contact_subject_label ?? 'Subject') }}" class="ws-input"></div>
                <div><label class="ws-label">Message Field Label</label><input type="text" name="contact_message_label" value="{{ old('contact_message_label',$s->contact_message_label ?? 'Message') }}" class="ws-input"></div>
                <div><label class="ws-label">Subject Dropdown Placeholder</label><input type="text" name="contact_subject_placeholder" value="{{ old('contact_subject_placeholder',$s->contact_subject_placeholder ?? 'Select a topic') }}" class="ws-input"></div>
                <div><label class="ws-label">Phone Card Label</label><input type="text" name="contact_phone_label" value="{{ old('contact_phone_label',$s->contact_phone_label ?? 'Call Us') }}" class="ws-input"></div>
                <div><label class="ws-label">Email Card Label</label><input type="text" name="contact_email_label" value="{{ old('contact_email_label',$s->contact_email_label ?? 'Email Us') }}" class="ws-input"></div>
                <div><label class="ws-label">Address Card Label</label><input type="text" name="contact_address_label" value="{{ old('contact_address_label',$s->contact_address_label ?? 'Visit Us') }}" class="ws-input"></div>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-green-50">
            <h3 class="text-sm font-bold text-green-900">Contact Details &amp; Map</h3>
        </div>
        <div class="px-5 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ws-label">Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email',$s->contact_email) }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone',$s->contact_phone) }}" class="ws-input">
                </div>
            </div>
            <div>
                <label class="ws-label">Address</label>
                <input type="text" name="address" value="{{ old('address',$s->address) }}" class="ws-input">
            </div>
            <div>
                <label class="ws-label">Office Hours</label>
                <input type="text" name="office_hours" value="{{ old('office_hours',$s->office_hours ?? 'Mon – Fri: 7:00 AM – 5:00 PM') }}" class="ws-input">
            </div>
            <div>
                <label class="ws-label">Google Maps Embed URL</label>
                <input type="url" name="map_embed_url" value="{{ old('map_embed_url',$s->map_embed_url) }}" class="ws-input" placeholder="https://maps.google.com/maps?q=...&output=embed">
                <p class="text-[10px] text-gray-400 mt-1"><i class="fas fa-info-circle mr-1"></i>Go to Google Maps → Share → Embed a map → copy the src URL only</p>
            </div>
            <div>
                <label class="ws-label">Contact Form Subjects (one per line)</label>
                <textarea name="contact_subjects" rows="4" class="ws-input">{{ old('contact_subjects', is_array($s->contact_subjects) ? implode("\n",$s->contact_subjects) : "General Inquiry\nAdmissions\nPrograms\nFees & Payments\nOther") }}</textarea>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-purple-50">
            <h3 class="text-sm font-bold text-purple-900">Social Media Links</h3>
        </div>
        <div class="px-5 py-5 grid grid-cols-2 gap-4">
            @foreach(['facebook'=>'fa-facebook-f','twitter'=>'fa-twitter','instagram'=>'fa-instagram','youtube'=>'fa-youtube'] as $key=>$icon)
            <div>
                <label class="ws-label"><i class="fab {{ $icon }} mr-1"></i>{{ ucfirst($key) }}</label>
                <input type="url" name="{{ $key }}" value="{{ old($key,$s->$key) }}" class="ws-input" placeholder="https://...">
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- FOOTER TAB --}}
<div id="ws-footer" class="ws-panel hidden space-y-4">
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b bg-slate-100 flex items-center gap-2">
            <i class="fas fa-layer-group text-slate-700"></i>
            <h3 class="text-sm font-bold text-slate-800">Footer Section Content</h3>
        </div>
        <div class="px-5 py-5 space-y-4">
            {{-- Brand info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="ws-label">Footer Brand Name (leave blank to use Site Name)</label>
                    <input type="text" name="footer_site_name" value="{{ old('footer_site_name',$s->footer_site_name) }}" placeholder="{{ $s->site_name }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Footer Tagline / Description</label>
                    <input type="text" name="footer_tagline" value="{{ old('footer_tagline',$s->footer_tagline ?? $s->tagline) }}" class="ws-input">
                </div>
            </div>

            {{-- Column Titles --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="ws-label">Column 1 Title (Navigation)</label>
                    <input type="text" name="footer_nav_title" value="{{ old('footer_nav_title',$s->footer_nav_title ?? 'Navigation') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Column 2 Title (Programs)</label>
                    <input type="text" name="footer_programs_title" value="{{ old('footer_programs_title',$s->footer_programs_title ?? 'Programs') }}" class="ws-input">
                </div>
                <div>
                    <label class="ws-label">Apply Link Text</label>
                    <input type="text" name="footer_apply_text" value="{{ old('footer_apply_text',$s->footer_apply_text ?? 'Apply Online') }}" class="ws-input">
                </div>
            </div>

            {{-- Contact Column in Footer --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Footer Contact Column Details</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="ws-label">Column 3 Title</label>
                        <input type="text" name="footer_contact_title" value="{{ old('footer_contact_title',$s->footer_contact_title ?? 'Contact') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Staff Portal Link Text</label>
                        <input type="text" name="footer_portal_text" value="{{ old('footer_portal_text',$s->footer_portal_text ?? 'Staff Portals') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Footer Address (leave blank to use main address)</label>
                        <input type="text" name="footer_address" value="{{ old('footer_address',$s->footer_address) }}" placeholder="{{ $s->address }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Footer Phone (leave blank to use main phone)</label>
                        <input type="text" name="footer_phone" value="{{ old('footer_phone',$s->footer_phone) }}" placeholder="{{ $s->contact_phone }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Footer Email (leave blank to use main email)</label>
                        <input type="email" name="footer_email" value="{{ old('footer_email',$s->footer_email) }}" placeholder="{{ $s->contact_email }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Footer Office Hours</label>
                        <input type="text" name="footer_office_hours" value="{{ old('footer_office_hours',$s->footer_office_hours ?? $s->office_hours ?? 'Mon–Fri: 7:00 AM – 5:00 PM') }}" class="ws-input">
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Footer Bottom Bar &amp; Legal Links</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="ws-label">Copyright Notice (after &copy; Year SiteName.)</label>
                        <input type="text" name="footer_copyright" value="{{ old('footer_copyright',$s->footer_copyright ?? 'All rights reserved.') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Privacy Policy Link Text</label>
                        <input type="text" name="footer_privacy_text" value="{{ old('footer_privacy_text',$s->footer_privacy_text ?? 'Privacy Policy') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Privacy Policy URL</label>
                        <input type="text" name="footer_privacy_url" value="{{ old('footer_privacy_url',$s->footer_privacy_url) }}" placeholder="/privacy or https://..." class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Terms of Use Link Text</label>
                        <input type="text" name="footer_terms_text" value="{{ old('footer_terms_text',$s->footer_terms_text ?? 'Terms of Use') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Terms of Use URL</label>
                        <input type="text" name="footer_terms_url" value="{{ old('footer_terms_url',$s->footer_terms_url) }}" placeholder="/terms or https://..." class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Support Link Text</label>
                        <input type="text" name="footer_support_text" value="{{ old('footer_support_text',$s->footer_support_text ?? 'Support') }}" class="ws-input">
                    </div>
                    <div>
                        <label class="ws-label">Support URL</label>
                        <input type="text" name="footer_support_url" value="{{ old('footer_support_url',$s->footer_support_url) }}" placeholder="{{ wu('contact') }}" class="ws-input">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Save Button --}}
<div class="flex gap-4 sticky bottom-0 bg-white/95 py-4 border-t border-slate-200 -mx-4 lg:-mx-6 px-4 lg:px-6" style="backdrop-filter:blur(8px)">
    <button type="submit" class="btn-gold px-8 py-3 rounded-xl text-sm font-bold shadow-sm">
        <i class="fas fa-save mr-2"></i>Save All Website Settings
    </button>
    <a href="{{ wu('home') }}" target="_blank" class="px-6 py-3 rounded-xl text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">
        <i class="fas fa-external-link-alt mr-2"></i>View Website
    </a>
</div>

{{-- ── Always-submitted overlay opacity values ──────────────────────────
     These hidden inputs live OUTSIDE all collapse panels so they are
     always submitted regardless of which panel is open or closed.
     The range sliders inside the collapse panels update these via JS.
──────────────────────────────────────────────────────────────────────── --}}
@php
$_aboutOv  = old('about_hero_overlay',      $s->about_hero_overlay      ?? 55);
$_acOv     = old('academics_hero_overlay',  $s->academics_hero_overlay  ?? 55);
$_admOv    = old('admissions_hero_overlay', $s->admissions_hero_overlay ?? 55);
$_ctOv     = old('contact_hero_overlay',    $s->contact_hero_overlay    ?? 55);
$_aboutImg = old('about_hero_image',        $s->about_hero_image        ?? '');
$_acImg    = old('academics_hero_image',    $s->academics_hero_image    ?? '');
$_admImg   = old('admissions_hero_image',   $s->admissions_hero_image   ?? '');
$_ctImg    = old('contact_hero_image',      $s->contact_hero_image      ?? '');
@endphp
{{-- Overlay opacity masters --}}
<input type="hidden" name="about_hero_overlay"      id="aboutOverlayMaster" value="{{ $_aboutOv }}">
<input type="hidden" name="academics_hero_overlay"  id="acOverlayMaster"    value="{{ $_acOv }}">
<input type="hidden" name="admissions_hero_overlay" id="admOverlayMaster"   value="{{ $_admOv }}">
<input type="hidden" name="contact_hero_overlay"    id="ctOverlayMaster"    value="{{ $_ctOv }}">
{{-- Page hero image masters (inputs inside collapsed panels are display:none so not submitted) --}}
<input type="hidden" name="about_hero_image"        id="aboutImgMaster"     value="{{ $_aboutImg }}">
<input type="hidden" name="academics_hero_image"    id="acImgMaster"        value="{{ $_acImg }}">
<input type="hidden" name="admissions_hero_image"   id="admImgMaster"       value="{{ $_admImg }}">
<input type="hidden" name="contact_hero_image"      id="ctImgMaster"        value="{{ $_ctImg }}">
{{-- Hero slideshow image masters (inside hero-bg-panel which uses Tailwind 'hidden') --}}
@php
    $heroImgsRaw2 = $s->hero_bg_images ?? null;
    $heroImgsMaster = [];
    if ($heroImgsRaw2) {
        $dec2 = is_array($heroImgsRaw2) ? $heroImgsRaw2 : json_decode(is_string($heroImgsRaw2) ? $heroImgsRaw2 : json_encode($heroImgsRaw2), true);
        if (is_array($dec2)) $heroImgsMaster = array_values(array_filter($dec2));
    }
    while (count($heroImgsMaster) < 5) $heroImgsMaster[] = '';
    $stRaw2 = $s->hero_slide_texts ?? null;
    $stMaster = [];
    if ($stRaw2) { $stDec = is_array($stRaw2) ? $stRaw2 : json_decode(is_string($stRaw2) ? $stRaw2 : json_encode($stRaw2), true); if (is_array($stDec)) $stMaster = $stDec; }
    while (count($stMaster) < 5) $stMaster[] = ['title'=>'','subtitle'=>''];
@endphp
@foreach($heroImgsMaster as $mi => $mv)
<input type="hidden" name="hero_bg_images[]"   id="heroBgImgMaster{{ $mi }}"  value="{{ old('hero_bg_images.'.$mi, $mv) }}">
<input type="hidden" name="slide_title[]"       id="slideTitleMaster{{ $mi }}" value="{{ old('slide_title.'.$mi, $stMaster[$mi]['title'] ?? '') }}">
<input type="hidden" name="slide_subtitle[]"    id="slideSubMaster{{ $mi }}"   value="{{ old('slide_subtitle.'.$mi, $stMaster[$mi]['subtitle'] ?? '') }}">
<input type="hidden" name="slide_accent[]"      id="slideAccentMaster{{ $mi }}" value="{{ old('slide_accent.'.$mi, $stMaster[$mi]['accent_word'] ?? '') }}">
@endforeach
<script>
// Sync visible URL inputs → master hidden inputs so collapsed panels still submit
(function(){
    var pairs = [
        ['about_hero_image_input',      'aboutImgMaster'],
        ['academics_hero_image_input',  'acImgMaster'],
        ['admissions_hero_image_input', 'admImgMaster'],
        ['contact_hero_image_input',    'ctImgMaster'],
        ['hero_bg_images_0',            'heroBgImgMaster0'],
        ['hero_bg_images_1',            'heroBgImgMaster1'],
        ['hero_bg_images_2',            'heroBgImgMaster2'],
        ['hero_bg_images_3',            'heroBgImgMaster3'],
        ['hero_bg_images_4',            'heroBgImgMaster4'],
        ['slide_title_0',  'slideTitleMaster0'], ['slide_subtitle_0', 'slideSubMaster0'], ['slide_accent_0', 'slideAccentMaster0'],
        ['slide_title_1',  'slideTitleMaster1'], ['slide_subtitle_1', 'slideSubMaster1'], ['slide_accent_1', 'slideAccentMaster1'],
        ['slide_title_2',  'slideTitleMaster2'], ['slide_subtitle_2', 'slideSubMaster2'], ['slide_accent_2', 'slideAccentMaster2'],
        ['slide_title_3',  'slideTitleMaster3'], ['slide_subtitle_3', 'slideSubMaster3'], ['slide_accent_3', 'slideAccentMaster3'],
        ['slide_title_4',  'slideTitleMaster4'], ['slide_subtitle_4', 'slideSubMaster4'], ['slide_accent_4', 'slideAccentMaster4'],
    ];
    pairs.forEach(function(p){
        var src = document.getElementById(p[0]);
        var dst = document.getElementById(p[1]);
        if (!src || !dst) return;
        // Sync immediately on load
        if (src.value) dst.value = src.value;
        // Sync on every keystroke / gallery pick
        src.addEventListener('input', function(){ dst.value = src.value; });
        src.addEventListener('change', function(){ dst.value = src.value; });
    });
    // Also hook the gallery picker: after it fills a URL input, dispatch 'input'
    // (already done via dispatchEvent in the picker JS)
})();
</script>

</form>

<style>
.ws-label { 
    display:block; 
    font-size:11px; 
    font-weight:700; 
    text-transform:uppercase; 
    letter-spacing:.04em; 
    color:#475569; 
    margin-bottom:5px; 
}
.ws-input { 
    width:100%; 
    padding:10px 14px; 
    border:1px solid #e2e8f0; 
    border-radius:10px; 
    font-size:13px; 
    background:#f8fafc; 
    transition:all .15s; 
}
.ws-input:focus { 
    outline:none; 
    border-color:#6366f1; 
    box-shadow:0 0 0 3px rgba(99,102,241,.12); 
    background:#fff; 
}
.ws-tab { 
    color:#64748b; 
}
.ws-tab.active { 
    background:#fff; 
    color:#111827; 
    box-shadow:0 1px 4px rgba(0,0,0,.1); 
    border-radius:.75rem; 
}
.ws-collapse { border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; margin-bottom:12px; }
.ws-collapse-hd { display:flex; align-items:center; gap:10px; padding:14px 18px; cursor:pointer; background:#f8fafc; transition:background .15s; }
.ws-collapse-hd:hover { background:#f1f5f9; }
.ws-collapse-hd .ws-ch { margin-left:auto; transition:transform .2s; font-size:11px; color:#94a3b8; }
.ws-collapse.open .ws-ch { transform:rotate(180deg); }
.ws-collapse-bd { visibility:hidden; height:0; overflow:hidden; padding:0 18px; }
.ws-collapse.open .ws-collapse-bd { visibility:visible; height:auto; overflow:visible; padding:16px 18px; }
</style>

<script>
function wsToggle(id) {
    var el = document.getElementById(id);
    if (el) el.classList.toggle('open');
}
var WS_TABS = ['identity','hero','home','about','academics','admissions','portal','contact','footer'];
function wsTab(id) {
    WS_TABS.forEach(t => {
        document.getElementById('ws-'+t)?.classList.toggle('hidden', t !== id);
        document.getElementById('wsbtn-'+t)?.classList.toggle('active', t === id);
    });
    localStorage.setItem('wsActiveTab', id);
}

// �"?�"? Hero background type switcher �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function heroShowBgPanel(type) {
    document.querySelectorAll('.hero-bg-panel').forEach(p => p.classList.add('hidden'));
    const panel = document.getElementById('heroBg-' + type);
    if (panel) panel.classList.remove('hidden');
}

// �"?�"? Sync colour picker – text input �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function syncColorInput(textInput) {
    const val = textInput.value.trim();
    const pickerName = textInput.dataset.picker;
    if (pickerName && /^#[0-9A-Fa-f]{6}$/.test(val)) {
        const picker = document.querySelector('[name="' + pickerName + '"]');
        if (picker) picker.value = val;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Sync all colour pickers –' text inputs on picker change
    document.querySelectorAll('input[type="color"]').forEach(picker => {
        const textInput = picker.parentElement.querySelector('input[type="text"]');
        if (textInput) {
            picker.addEventListener('input', () => {
                textInput.value = picker.value;
                updateGradientPreview();
                updateWebsitePreview();
                updateAdminPreview();
            });
        }
    });

    // Init bg panel visibility
    const activeBgType = document.querySelector('input[name="hero_bg_type"]:checked')?.value || 'default';
    heroShowBgPanel(activeBgType);

    updateGradientPreview();
    updateWebsitePreview();
    updateAdminPreview();

    wsTab(localStorage.getItem('wsActiveTab') || 'identity');
});

// �"?�"? Gradient live preview �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function updateGradientPreview() {
    const from  = document.querySelector('[name="hero_gradient_from"]')?.value || '#050d22';
    const via   = document.querySelector('[name="hero_gradient_via"]')?.value || '';
    const to    = document.querySelector('[name="hero_gradient_to"]')?.value || '#122859';
    const angle = document.querySelector('[name="hero_gradient_angle"]')?.value || 150;
    const viaStop = via && /^#[0-9A-Fa-f]{6}$/.test(via) ? ',' + via : '';
    const preview = document.getElementById('gradientPreview');
    if (preview) preview.style.background = `linear-gradient(${angle}deg,${from}${viaStop},${to})`;
}

// �"?�"? Website theme preview �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function updateWebsitePreview() {
    const map = {
        'wt_primary':   'wtp-wt_primary',
        'wt_secondary': 'wtp-wt_secondary',
        'wt_accent':    'wtp-wt_accent',
        'wt_navBg':     'wtp-wt_navBg',
        'wt_bg':        'wtp-wt_bg',
    };
    Object.entries(map).forEach(([name, id]) => {
        const picker = document.querySelector('[name="' + name + '"]');
        const el = document.getElementById(id);
        if (picker && el) el.style.background = picker.value;
    });
}

// �"?�"? Admin theme preview �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function updateAdminPreview() {
    const map = {
        'theme_adminNav':     'atp-theme_adminNav',
        'theme_adminPrimary': 'atp-theme_adminPrimary',
        'theme_accent':       'atp-theme_accent',
    };
    Object.entries(map).forEach(([name, id]) => {
        const picker = document.querySelector('[name="' + name + '"]');
        const el = document.getElementById(id);
        if (picker && el) el.style.background = picker.value;
    });
}

// �"?�"? Apply website preset �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function applyWebsitePreset(primary, secondary, accent, text, bg, navBg) {
    const values = { wt_primary:primary, wt_secondary:secondary, wt_accent:accent, wt_text:text, wt_bg:bg, wt_navBg:navBg };
    Object.entries(values).forEach(([name, val]) => {
        const picker = document.querySelector('[name="' + name + '"]');
        const textInput = picker?.parentElement?.querySelector('input[type="text"]');
        if (picker) picker.value = val;
        if (textInput) textInput.value = val;
    });
    updateWebsitePreview();
}

// �"?�"? Apply admin preset �"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?�"?
function applyAdminPreset(adminPrimary, adminNav, accent, primary) {
    const values = { theme_adminPrimary:adminPrimary, theme_adminNav:adminNav, theme_accent:accent, theme_primary:primary };
    Object.entries(values).forEach(([name, val]) => {
        const picker = document.querySelector('[name="' + name + '"]');
        const textInput = picker?.parentElement?.querySelector('input[type="text"]');
        if (picker) picker.value = val;
        if (textInput) textInput.value = val;
    });
    updateAdminPreview();
}
</script>

@endsection

{{-- ═══════════════════════════════════════════════════════════════
     GALLERY IMAGE PICKER MODAL
     Opens when any "Gallery" button is clicked; on select, writes
     the image URL into the target input and closes.
════════════════════════════════════════════════════════════════ --}}
<div id="galleryPickerModal"
     class="fixed inset-0 z-[9999] hidden"
     style="background:rgba(0,0,0,.55);backdrop-filter:blur(4px);">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[88vh] flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b bg-gray-50">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-images text-blue-500"></i> Pick from Gallery
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">Click an image to select it as the hero background</p>
                </div>
                <button type="button" onclick="closeGalleryPicker()"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>

            {{-- Search --}}
            <div class="px-5 py-3 border-b bg-white">
                <input type="text" id="galleryPickerSearch"
                       placeholder="Search by title or category…"
                       oninput="filterGalleryPicker(this.value)"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-400">
            </div>

            {{-- Grid --}}
            <div class="flex-1 overflow-y-auto p-4">
                <div id="galleryPickerGrid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                    <div id="galleryPickerEmpty" class="col-span-5 text-center py-16 text-gray-400 hidden">
                        <i class="fas fa-image text-3xl mb-3 opacity-30 block"></i>
                        No images found. Upload images in <strong>Gallery</strong> first.
                    </div>
                    <div id="galleryPickerLoading" class="col-span-5 text-center py-16 text-gray-400">
                        <i class="fas fa-spinner fa-spin text-2xl mb-3 block"></i>
                        Loading gallery…
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-5 py-3 border-t bg-gray-50 flex items-center justify-between">
                <span id="galleryPickerCount" class="text-xs text-gray-400">—</span>
                <button type="button" onclick="closeGalleryPicker()"
                        class="px-4 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold transition">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    var _pickerTargetId = null;
    var _allImages      = [];
    var _loaded         = false;

    window.openGalleryPicker = function(inputId) {
        _pickerTargetId = inputId;
        document.getElementById('galleryPickerModal').classList.remove('hidden');
        document.getElementById('galleryPickerSearch').value = '';
        if (!_loaded) {
            loadGalleryImages();
        } else {
            renderGalleryGrid(_allImages);
        }
    };

    window.closeGalleryPicker = function() {
        document.getElementById('galleryPickerModal').classList.add('hidden');
    };

    window.filterGalleryPicker = function(q) {
        q = q.toLowerCase().trim();
        var filtered = !q ? _allImages : _allImages.filter(function(img){
            return img.title.toLowerCase().includes(q) || img.category.toLowerCase().includes(q);
        });
        renderGalleryGrid(filtered);
    };

    function loadGalleryImages() {
        fetch('{{ route("admin.website.gallery.picker.json") }}')
            .then(function(r){ return r.json(); })
            .then(function(data){
                _allImages = data;
                _loaded    = true;
                renderGalleryGrid(data);
            })
            .catch(function(){
                document.getElementById('galleryPickerLoading').innerHTML =
                    '<i class="fas fa-exclamation-circle text-red-400 text-2xl mb-2 block"></i>Could not load gallery. Check your connection.';
            });
    }

    function renderGalleryGrid(images) {
        var grid    = document.getElementById('galleryPickerGrid');
        var loading = document.getElementById('galleryPickerLoading');
        var empty   = document.getElementById('galleryPickerEmpty');
        var count   = document.getElementById('galleryPickerCount');

        loading.classList.add('hidden');

        // Remove old image tiles (keep loading + empty placeholders)
        grid.querySelectorAll('.gp-tile').forEach(function(el){ el.remove(); });

        if (!images.length) {
            empty.classList.remove('hidden');
            count.textContent = '0 images';
            return;
        }
        empty.classList.add('hidden');
        count.textContent = images.length + ' image' + (images.length !== 1 ? 's' : '');

        images.forEach(function(img){
            var tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'gp-tile group relative rounded-xl overflow-hidden border-2 border-transparent hover:border-blue-500 focus:outline-none focus:border-blue-500 transition aspect-square bg-gray-100';
            tile.title = img.title || img.url;
            tile.innerHTML =
                '<img src="' + img.url + '" alt="' + (img.title||'') + '" loading="lazy" ' +
                     'class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" ' +
                     'onerror="this.parentElement.style.display=\'none\'">' +
                '<div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-1.5 opacity-0 group-hover:opacity-100 transition">' +
                    '<p class="text-white text-[10px] truncate">' + (img.title||'') + '</p>' +
                '</div>' +
                '<div class="absolute inset-0 bg-blue-500/0 group-hover:bg-blue-500/10 transition"></div>';

            tile.addEventListener('click', function(){
                selectGalleryImage(img.url);
            });
            grid.appendChild(tile);
        });
    }

    function selectGalleryImage(url) {
        if (!_pickerTargetId) return;
        var input = document.getElementById(_pickerTargetId);
        if (input) {
            input.value = url;
            input.dispatchEvent(new Event('input', {bubbles:true}));
            // Update any inline preview next to this input
            var preview = document.getElementById(_pickerTargetId + '_preview');
            if (preview) {
                preview.src = url;
                preview.classList.remove('hidden');
                preview.style.display = '';
            }
        }
        closeGalleryPicker();
    }

    // Close on backdrop click
    document.getElementById('galleryPickerModal').addEventListener('click', function(e){
        if (e.target === this) closeGalleryPicker();
    });
    // Close on Escape
    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape') closeGalleryPicker();
    });
})();
</script>
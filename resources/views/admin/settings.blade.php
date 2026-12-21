@extends('admin.layout')

@section('title', 'Homepage Content')
@section('heading', 'Edit Homepage Content, Photos & Quantities')

@section('content')
<div class="panel">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf

        <h3 style="color:var(--navy);font-size:15px;">Topbar &amp; Contact Info</h3>
        <div class="form-2col">
            <div class="field">
                <label>Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}">
            </div>
            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}">
            </div>
        </div>
        <div class="field">
            <label>Location</label>
            <input type="text" name="location" value="{{ old('location', $settings['location'] ?? '') }}">
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Hero Section &amp; Watch Video Popup</h3>
        <div class="field">
            <label>Eyebrow Text</label>
            <input type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow'] ?? '') }}">
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Hero Title</label>
                <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}">
            </div>
            <div class="field">
                <label>Highlighted Word (Blue)</label>
                <input type="text" name="hero_title_highlight" value="{{ old('hero_title_highlight', $settings['hero_title_highlight'] ?? '') }}">
            </div>
        </div>
        <div class="field">
            <label>Hero Subtitle</label>
            <textarea name="hero_subtitle" rows="2">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
        </div>
        <div class="field">
            <label>Watch Video YouTube URL (opens in popup on click)</label>
            <input type="text" name="hero_video_url" value="{{ old('hero_video_url', $settings['hero_video_url'] ?? 'https://youtu.be/uAoIlrmhKVA?si=5AsJtITEoxOh6zCH') }}" placeholder="https://youtu.be/...">
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Display Quantities (How Many Items to Show)</h3>
        <div class="form-2col">
            <div class="field">
                <label>Services Cards on Homepage (1–12)</label>
                <input type="number" name="services_display_count" min="1" max="12" value="{{ old('services_display_count', $settings['services_display_count'] ?? 5) }}">
            </div>
            <div class="field">
                <label>Services Listed in Footer (1–12)</label>
                <input type="number" name="footer_services_count" min="1" max="12" value="{{ old('footer_services_count', $settings['footer_services_count'] ?? 5) }}">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Case Studies Shown on Homepage (0–3)</label>
                <input type="number" name="case_studies_display_count" min="0" max="3" value="{{ old('case_studies_display_count', $settings['case_studies_display_count'] ?? 3) }}">
            </div>
            <div class="field">
                <label>Blog Posts Shown on Homepage (0–3)</label>
                <input type="number" name="blog_display_count" min="0" max="3" value="{{ old('blog_display_count', $settings['blog_display_count'] ?? 3) }}">
            </div>
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Services &amp; About Sections</h3>
        <div class="form-2col">
            <div class="field">
                <label>Services Heading</label>
                <input type="text" name="services_heading" value="{{ old('services_heading', $settings['services_heading'] ?? '') }}">
            </div>
            <div class="field">
                <label>Services Subtext</label>
                <input type="text" name="services_subtext" value="{{ old('services_subtext', $settings['services_subtext'] ?? '') }}">
            </div>
        </div>
        <div class="field">
            <label>About Heading</label>
            <input type="text" name="about_heading" value="{{ old('about_heading', $settings['about_heading'] ?? '') }}">
        </div>
        <div class="field">
            <label>About Description</label>
            <textarea name="about_text" rows="3">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea>
        </div>

        <div class="form-2col">
            <div class="field">
                <label>Stat 1 Number (Years)</label>
                <input type="text" name="stat_years" value="{{ old('stat_years', $settings['stat_years'] ?? '10') }}">
            </div>
            <div class="field">
                <label>Stat 1 Label</label>
                <input type="text" name="stat_years_label" value="{{ old('stat_years_label', $settings['stat_years_label'] ?? 'Years of Excellence') }}">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Stat 2 Number (Clients)</label>
                <input type="text" name="stat_clients" value="{{ old('stat_clients', $settings['stat_clients'] ?? '500') }}">
            </div>
            <div class="field">
                <label>Stat 2 Label</label>
                <input type="text" name="stat_clients_label" value="{{ old('stat_clients_label', $settings['stat_clients_label'] ?? 'Happy Clients') }}">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Stat 3 Number (Countries)</label>
                <input type="text" name="stat_countries" value="{{ old('stat_countries', $settings['stat_countries'] ?? '25') }}">
            </div>
            <div class="field">
                <label>Stat 3 Label</label>
                <input type="text" name="stat_countries_label" value="{{ old('stat_countries_label', $settings['stat_countries_label'] ?? 'Countries') }}">
            </div>
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Why Choose Us, CTA &amp; Footer</h3>
        <div class="field">
            <label>Why Choose Us Heading</label>
            <input type="text" name="why_heading" value="{{ old('why_heading', $settings['why_heading'] ?? 'Your Success, Our Priority') }}">
        </div>
        <div class="form-2col">
            <div class="field">
                <label>CTA Card Title</label>
                <input type="text" name="cta_card_title" value="{{ old('cta_card_title', $settings['cta_card_title'] ?? '') }}">
            </div>
            <div class="field">
                <label>CTA Card Text</label>
                <input type="text" name="cta_card_text" value="{{ old('cta_card_text', $settings['cta_card_text'] ?? '') }}">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Bottom Banner Title</label>
                <input type="text" name="cta_band_title" value="{{ old('cta_band_title', $settings['cta_band_title'] ?? '') }}">
            </div>
            <div class="field">
                <label>Bottom Banner Text</label>
                <input type="text" name="cta_band_text" value="{{ old('cta_band_text', $settings['cta_band_text'] ?? '') }}">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Footer Tagline</label>
                <input type="text" name="footer_tagline" value="{{ old('footer_tagline', $settings['footer_tagline'] ?? '') }}">
            </div>
            <div class="field">
                <label>Footer Copyright</label>
                <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}">
            </div>
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Homepage Photos Manager (Upload / Replace / Reset)</h3>
        <p style="font-size:12.5px;color:var(--muted);margin-top:-8px;">Upload JPG, PNG, or WebP (max 4MB each). Uploaded images are automatically resized and converted to WebP.</p>

        <div class="form-2col">
            @foreach($imageFields as $key => $meta)
                @php
                    $customPath = $settings[$key] ?? null;
                    $previewUrl = $customPath ? asset('storage/' . ltrim($customPath, '/')) : asset($meta['default']);
                @endphp
                <div class="field" style="border:1px solid var(--line);border-radius:10px;padding:12px;background:#fafcff;">
                    <label>{{ $meta['label'] }}</label>
                    <div style="display:flex;gap:12px;align-items:center;margin-bottom:8px;">
                        <img src="{{ $previewUrl }}" alt="{{ $meta['label'] }}" style="width:92px;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--line);flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <input type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp" style="font-size:12px;">
                            @if($customPath)
                                <label style="display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:400;color:#b91c1c;margin-top:6px;cursor:pointer;">
                                    <input type="checkbox" name="reset_images[]" value="{{ $key }}"> Reset to default photo
                                </label>
                            @else
                                <span style="display:block;font-size:11px;color:var(--muted);margin-top:4px;">Using default photo</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            <button type="submit" class="btn">Save All Changes</button>
        </div>
    </form>
</div>
@endsection

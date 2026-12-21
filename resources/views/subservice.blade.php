@php
    $settings = $settings ?? [];
    $allServices = $allServices ?? collect();
    $subServiceGroups = $subServiceGroups ?? config('subservices', []);
    $ctaBgUrl = !empty($settings['cta_network_image'])
        ? asset('storage/' . ltrim($settings['cta_network_image'], '/'))
        : asset('images/cta-network.jpg');
    $heroBgUrl = asset($groupHeroImage ?? 'images/hero1.jpg');
    $footerServicesCount = max(1, min(12, (int) ($settings['footer_services_count'] ?? 5)));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subService['title'] }} | {{ $groupLabel }} – Netrika Consulting</title>
    <meta name="description" content="{{ $subService['short'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=3">
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.12.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0122 16.92z"/></symbol>
        <symbol id="mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></symbol>
        <symbol id="pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5a7 7 0 10-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
        <symbol id="shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></symbol>
        <symbol id="arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    </defs>
</svg>

<!-- Topbar -->
<div class="topbar">
    <div class="wrap">
        <div class="topbar-left">
            <span class="topbar-item"><svg class="i"><use href="#phone"/></svg> {{ $settings['phone'] ?? '+91 98765 43210' }}</span>
            <span class="topbar-item"><svg class="i"><use href="#mail"/></svg> {{ $settings['email'] ?? 'info@netrika.com' }}</span>
            <span class="topbar-item"><svg class="i"><use href="#pin"/></svg> {{ $settings['location'] ?? 'Gurugram, India' }}</span>
        </div>
        <div class="topbar-soc">
            <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
            <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="X">X</a>
            <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">▶</a>
            <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
        </div>
    </div>
</div>

<!-- Header / Navigation -->
<header class="nav">
    <div class="wrap">
        <a href="{{ route('home') }}" class="logo">
            <svg width="38" height="34" viewBox="0 0 38 34" aria-hidden="true">
                <path d="M2 32V4h10l12 18V4h8v28H22L10 14v18z" fill="#0b6fe0"/>
                <path d="M2 4h10l12 18v10L12 14v18H2z" fill="#0a1f44" opacity="0.88"/>
                <path d="M26 4h8v8z" fill="#2f9bff"/>
            </svg>
            <span class="logo-text"><b>Netrika</b><small>Consulting</small></span>
        </a>

        <button class="burger" id="burger" aria-label="Toggle Menu">☰</button>

        <nav id="nav">
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li class="has-dd">
                    <a href="{{ route('home') }}#services" class="dd-trigger act">Services <span class="caret">▾</span></a>
                    <div class="dd">
                        @foreach($subServiceGroups as $group)
                            <div class="dd-group">
                                <a href="{{ route('home') }}#sub-services">{{ $group['label'] }} <span class="sub-arrow">›</span></a>
                                <div class="dd-sub">
                                    @foreach($group['items'] as $item)
                                        <a href="{{ route('subservices.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <hr style="border:0;border-top:1px solid #edf2fa;margin:6px 4px;">
                        @foreach($allServices as $svc)
                            @if(!in_array($svc->title, ['Forensic Investigation', 'Forensic Investigations', 'Due Diligence', 'Security & Risk Consulting'], true))
                                <a href="{{ route('home') }}#services">{{ $svc->title }}</a>
                            @endif
                        @endforeach
                    </div>
                </li>
                <li><a href="{{ route('home') }}#about">About Us</a></li>
                <li><a href="{{ route('home') }}#insights">Insights</a></li>
                <li><a href="{{ route('home') }}#why">Careers</a></li>
                <li><a href="#contact" data-open-contact data-service="{{ $subService['title'] }}">Contact Us</a></li>
            </ul>
        </nav>

        <a href="#contact" class="btn sm" data-open-contact data-service="{{ $subService['title'] }}">Get a Quote <svg class="i"><use href="#arrow"/></svg></a>
    </div>
</header>

<!-- Sub-Service Hero -->
<section class="subpage-hero" style="background-image:linear-gradient(95deg, rgba(6,21,52,0.95) 0%, rgba(10,31,68,0.84) 55%, rgba(11,111,224,0.45) 100%), url('{{ $heroBgUrl }}');">
    <div class="wrap">
        <div class="subpage-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('home') }}#sub-services">Sub Services</a>
            <span>/</span>
            <span>{{ $groupLabel }}</span>
        </div>
        <span class="subpage-pill">{{ $groupLabel }}</span>
        <h1>{{ $subService['title'] }}</h1>
        <p>{{ $subService['short'] }}</p>
        <div class="btns" style="display:flex;gap:14px;flex-wrap:wrap;margin-top:24px;">
            <a href="#contact" class="btn" data-open-contact data-service="{{ $subService['title'] }}">Request Consultation <svg class="i"><use href="#arrow"/></svg></a>
            <a href="{{ route('home') }}#sub-services" class="btn ghost">← All Sub Services</a>
        </div>
    </div>
</section>

<!-- Main Detail Content -->
<section class="subpage-body">
    <div class="wrap">
        <div class="subpage-layout">
            <div class="subpage-main">
                <span class="lab" style="margin-bottom:8px;">Service Overview</span>
                <h2>How Netrika Helps You Succeed</h2>
                @foreach($subService['overview'] as $para)
                    <p>{{ $para }}</p>
                @endforeach

                <h3 class="subpage-subheading">Key Offerings &amp; Deliverables</h3>
                <div class="subpage-offerings">
                    @foreach($subService['points'] as $idx => $point)
                        <div class="subpage-offering-card">
                            <span class="offering-num">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h4>{{ $point }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="subpage-side">
                <div class="subpage-side-card">
                    <h3>Why Choose Netrika?</h3>
                    <ul class="sub-detail-list" style="margin-bottom:18px;">
                        @foreach($subService['highlights'] as $hl)
                            <li>{{ $hl }}</li>
                        @endforeach
                    </ul>
                    <a href="#contact" class="btn" style="width:100%;" data-open-contact data-service="{{ $subService['title'] }}">Talk to an Expert <svg class="i"><use href="#arrow"/></svg></a>
                </div>

                <div class="subpage-side-card related-box">
                    <h3>More in {{ $groupLabel }}</h3>
                    <ul>
                        @foreach($relatedItems as $rel)
                            <li>
                                <a href="{{ route('subservices.show', $rel['slug']) }}">
                                    {{ $rel['title'] }} <span>→</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Bottom CTA Banner -->
<section class="band" style="background-image:linear-gradient(100deg, rgba(6, 26, 69, 0.94) 0%, rgba(11, 74, 160, 0.85) 60%, rgba(10, 58, 133, 0.88) 100%), url('{{ $ctaBgUrl }}');">
    <div class="wrap">
        <div>
            <h3>{{ $settings['cta_band_title'] ?? 'Ready to Transform Your Business?' }}</h3>
            <p>{{ $settings['cta_band_text'] ?? 'Partner with Netrika for expert guidance and innovative solutions.' }}</p>
        </div>
        <a href="#contact" class="btn white sm" data-open-contact data-service="{{ $subService['title'] }}">Get a Free Consultation <svg class="i"><use href="#arrow"/></svg></a>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="wrap">
        <div class="g">
            <div>
                <a href="{{ route('home') }}" class="logo">
                    <svg width="42" height="38" viewBox="0 0 38 34" aria-hidden="true">
                        <path d="M2 32V4h10l12 18V4h8v28H22L10 14v18z" fill="#0b6fe0"/>
                        <path d="M26 4h8v8z" fill="#2f9bff"/>
                    </svg>
                    <span class="logo-text"><b>Netrika</b><small>Consulting</small></span>
                </a>
                <p style="margin-top:14px;color:#b2c5e8">{{ $settings['footer_tagline'] ?? 'Strategy. Technology. Transformation.' }}</p>
            </div>

            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('home') }}#services">Services</a></li>
                    <li><a href="{{ route('home') }}#sub-services">Sub Services</a></li>
                    <li><a href="{{ route('home') }}#about">About Us</a></li>
                    <li><a href="#contact" data-open-contact data-service="{{ $subService['title'] }}">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h5>Our Services</h5>
                <ul>
                    @foreach($allServices->take($footerServicesCount) as $svc)
                        <li><a href="{{ route('home') }}#services">{{ $svc->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h5>Connect With Us</h5>
                <div class="soc2">
                    <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
                    <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="X">X</a>
                    <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">▶</a>
                    <a href="https://www.netrika.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                </div>
                <p style="margin-bottom:6px"><svg class="i"><use href="#mail"/></svg> {{ $settings['email'] ?? 'info@netrika.com' }}</p>
                <p><svg class="i"><use href="#phone"/></svg> {{ $settings['phone'] ?? '+91 98765 43210' }}</p>
            </div>

            <div>
                <h5>Subscribe to Our Newsletter</h5>
                <p style="color:#b2c5e8">Get the latest updates and insights.</p>
                <form class="sub" onsubmit="event.preventDefault();this.querySelector('button').textContent='Subscribed ✓'">
                    <input type="email" placeholder="Your Email Address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="copy">
            <span>{{ $settings['footer_copyright'] ?? '© 2026 Netrika Consulting. All rights reserved.' }}</span>
            <span><a href="{{ route('admin.login') }}" style="color:#9cc4ff">Admin Login</a> | Privacy Policy | Terms &amp; Conditions</span>
        </div>
    </div>
</footer>

<!-- Contact Form Modal -->
<div class="modal-backdrop" id="contactModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <button class="modal-close" id="closeContactModal" aria-label="Close">×</button>
        <h3 id="modalTitle">Get in Touch with Netrika</h3>
        <p class="subtext">Share your requirements and our consulting team will respond shortly.</p>

        <form id="demoContactForm" action="{{ route('contact.store') }}" method="POST" class="form-grid">
            @csrf
            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
            <input type="hidden" name="subject" id="modalSubject" value="{{ $subService['title'] }}">

            <div class="form-group">
                <label for="cName">Full Name *</label>
                <input id="cName" name="name" type="text" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="cEmail">Email Address *</label>
                <input id="cEmail" name="email" type="email" placeholder="you@company.com" required>
            </div>
            <div class="form-group">
                <label for="cPhone">Phone Number</label>
                <input id="cPhone" name="phone" type="tel" placeholder="+91 98765 43210">
            </div>
            <div class="form-group">
                <label for="modalService">Select Service</label>
                <select id="modalService" name="service_id">
                    <option value="">Select Service</option>
                    @foreach($allServices as $svc)
                        <option value="{{ $svc->id }}">{{ $svc->title }}</option>
                    @endforeach
                    @foreach($subServiceGroups as $group)
                        <optgroup label="{{ $group['label'] }} — Sub Services">
                            @foreach($group['items'] as $item)
                                <option value="" @selected($item['slug'] === $subService['slug'])>{{ $item['title'] }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="cMsg">Message *</label>
                <textarea id="cMsg" name="message" rows="3" placeholder="Tell us about your project..." required></textarea>
            </div>
            <button type="submit" class="btn">Send Message <svg class="i"><use href="#arrow"/></svg></button>
            <div id="demoFormStatus" class="form-status"></div>
        </form>
    </div>
</div>

<script src="{{ asset('js/main.js') }}?v=3"></script>
</body>
</html>

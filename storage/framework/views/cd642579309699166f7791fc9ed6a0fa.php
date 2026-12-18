<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netrika Consulting – Strategy. Technology. Transformation.</title>
    <meta name="description" content="Netrika Consulting helps organizations navigate change, harness technology, and achieve sustainable growth.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.12.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0122 16.92z"/></symbol>
        <symbol id="mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></symbol>
        <symbol id="pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5a7 7 0 10-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
        <symbol id="shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></symbol>
        <symbol id="chart" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></symbol>
        <symbol id="search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/></symbol>
        <symbol id="users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-4 3-6 7-6s7 2 7 6"/><circle cx="18" cy="9" r="2.5"/><path d="M18 14c3 0 4 2 4 5"/></symbol>
        <symbol id="globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></symbol>
        <symbol id="hand" viewBox="0 0 24 24"><path d="M2 12l5-4 4 2 4-2 5 4-8 7z"/><path d="M7 8l5 5"/></symbol>
        <symbol id="bulb" viewBox="0 0 24 24"><path d="M9 18h6M10 21h4M12 3a6 6 0 00-4 10c1 1 1 2 1 3h6c0-1 0-2 1-3a6 6 0 00-4-10z"/></symbol>
        <symbol id="rocket" viewBox="0 0 24 24"><path d="M5 19c0-3 1-4 2-5M12 3c5 0 8 3 8 8-3 4-5 5-8 7l-6-6c2-3 3-5 6-9z"/><circle cx="14.5" cy="9.5" r="1.5"/></symbol>
        <symbol id="head" viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="14" width="4" height="6" rx="1"/><rect x="17" y="14" width="4" height="6" rx="1"/><path d="M19 20c0 1-2 2-5 2"/></symbol>
        <symbol id="arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="cal" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></symbol>
    </defs>
</svg>

<!-- Topbar -->
<div class="topbar">
    <div class="wrap">
        <div class="topbar-left">
            <span class="topbar-item"><svg class="i"><use href="#phone"/></svg> <?php echo e($settings['phone'] ?? '+91 98765 43210'); ?></span>
            <span class="topbar-item"><svg class="i"><use href="#mail"/></svg> <?php echo e($settings['email'] ?? 'info@netrika.com'); ?></span>
            <span class="topbar-item"><svg class="i"><use href="#pin"/></svg> <?php echo e($settings['location'] ?? 'Gurugram, India'); ?></span>
        </div>
        <div class="topbar-soc">
            <a href="#contact" aria-label="LinkedIn">in</a>
            <a href="#contact" aria-label="X">X</a>
            <a href="#contact" aria-label="YouTube">▶</a>
            <a href="#contact" aria-label="Facebook">f</a>
        </div>
    </div>
</div>

<!-- Header / Navigation -->
<header class="nav">
    <div class="wrap">
        <a href="#home" class="logo">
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
                <li><a href="#home" class="act">Home</a></li>
                <li class="has-dd">
                    <a href="#services" class="dd-trigger">Services <span class="caret">▾</span></a>
                    <div class="dd">
                        <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="#contact" data-open-contact data-service="<?php echo e($svc->title); ?>"><?php echo e($svc->title); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </li>
                <li><a href="#about">About Us</a></li>
                <li class="has-dd">
                    <a href="#insights" class="dd-trigger">Insights <span class="caret">▾</span></a>
                    <div class="dd">
                        <a href="#case-studies">Case Studies</a>
                        <a href="#insights">Latest Blog Articles</a>
                        <a href="#testimonials">Client Testimonials</a>
                    </div>
                </li>
                <li><a href="#why">Careers</a></li>
                <li><a href="#contact" data-open-contact>Contact Us</a></li>
            </ul>
        </nav>

        <a href="#contact" class="btn sm" data-open-contact>Get a Quote <svg class="i"><use href="#arrow"/></svg></a>
    </div>
</header>

<?php if(session('contact_success')): ?>
    <div style="background:#0b7a3e;color:#fff;text-align:center;padding:10px 20px;font-size:13px;font-weight:500;">
        <?php echo e(session('contact_success')); ?>

    </div>
<?php endif; ?>

<!-- Hero Slider -->
<div class="hero" id="home">
    <div class="slide on">
        <div class="bg" style="background-image:url('<?php echo e(asset('images/hero1.jpg')); ?>')"></div>
        <div class="wrap">
            <div class="eyebrow"><?php echo e($settings['hero_eyebrow'] ?? 'STRATEGY • TECHNOLOGY • TRANSFORMATION'); ?></div>
            <h1><?php echo e($settings['hero_title'] ?? 'Building a Smarter Future'); ?> <em><?php echo e($settings['hero_title_highlight'] ?? 'Together'); ?></em></h1>
            <p><?php echo e($settings['hero_subtitle'] ?? 'We help organizations navigate change, harness technology, and achieve sustainable growth.'); ?></p>
            <div class="btns">
                <a href="#services" class="btn">Explore Our Services <svg class="i"><use href="#arrow"/></svg></a>
                <a href="#about" class="btn ghost">▷ Watch Video</a>
            </div>
        </div>
    </div>

    <div class="slide">
        <div class="bg" style="background-image:url('<?php echo e(asset('images/case1.jpg')); ?>')"></div>
        <div class="wrap">
            <div class="eyebrow">CYBER SECURITY • RISK • COMPLIANCE</div>
            <h1>Protecting What<br>Matters <em>Most</em></h1>
            <p>Expert-led security and risk solutions that keep your business resilient against evolving threats.</p>
            <div class="btns">
                <a href="#services" class="btn">Explore Our Services <svg class="i"><use href="#arrow"/></svg></a>
                <a href="#contact" class="btn ghost" data-open-contact>Talk to an Expert</a>
            </div>
        </div>
    </div>

    <div class="slide">
        <div class="bg" style="background-image:url('<?php echo e(asset('images/about.jpg')); ?>')"></div>
        <div class="wrap">
            <div class="eyebrow">INVESTIGATION • DUE DILIGENCE • TRUST</div>
            <h1>Uncover the Truth,<br>Decide with <em>Confidence</em></h1>
            <p>From forensic investigations to due diligence, we deliver intelligence you can act on.</p>
            <div class="btns">
                <a href="#contact" class="btn" data-open-contact>Get a Free Consultation <svg class="i"><use href="#arrow"/></svg></a>
                <a href="#case-studies" class="btn ghost">View Case Studies</a>
            </div>
        </div>
    </div>

    <div class="dots"><div class="wrap"><i class="on"></i><i></i><i></i></div></div>
    <button class="arr p" aria-label="Previous Slide">‹</button>
    <button class="arr n" aria-label="Next Slide">›</button>
</div>

<!-- Our Services -->
<section id="services">
    <div class="wrap">
        <div class="head">
            <span class="lab">Our Services</span>
            <h2><?php echo e($settings['services_heading'] ?? 'End-to-End Consulting Solutions'); ?></h2>
            <p><?php echo e($settings['services_subtext'] ?? 'From strategy to execution, we offer comprehensive services to meet your business needs.'); ?></p>
        </div>

        <div class="cards">
            <?php $__currentLoopData = $featuredServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card">
                    <div class="ic">
                        <?php if($service->image_url): ?>
                            <img src="<?php echo e($service->image_url); ?>" alt="<?php echo e($service->title); ?>" width="48" height="48" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" loading="lazy">
                        <?php else: ?>
                            <svg class="i"><use href="#<?php echo e($service->icon ?: 'shield'); ?>"/></svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo e($service->title); ?></h3>
                    <p><?php echo e($service->short_description); ?></p>
                    <a class="more" href="#contact" data-open-contact data-service="<?php echo e($service->title); ?>">Learn More →</a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- About Netrika -->
<section class="about" id="about">
    <div class="wrap">
        <div class="pic">
            <img src="<?php echo e(asset('images/about.jpg')); ?>" alt="Netrika Consulting Executive Team" width="460" height="270" loading="lazy">
        </div>

        <div>
            <span class="lab">About Netrika</span>
            <h2><?php echo e($settings['about_heading'] ?? 'Trusted Partner for Business Transformation'); ?></h2>
            <p><?php echo e($settings['about_text'] ?? 'With decades of experience, Netrika Consulting helps organizations achieve their goals through innovative solutions, deep expertise and unwavering commitment to excellence.'); ?></p>
            <a href="#contact" class="btn sm" data-open-contact>Learn More About Us <svg class="i"><use href="#arrow"/></svg></a>
        </div>

        <div class="stats">
            <div class="stat">
                <span class="i"><svg class="i"><use href="#hand"/></svg></span>
                <div><b data-n="<?php echo e((int)($settings['stat_years'] ?? 10)); ?>"><?php echo e($settings['stat_years'] ?? '10'); ?>+</b><span><?php echo e($settings['stat_years_label'] ?? 'Years of Excellence'); ?></span></div>
            </div>
            <div class="stat">
                <span class="i"><svg class="i"><use href="#users"/></svg></span>
                <div><b data-n="<?php echo e((int)($settings['stat_clients'] ?? 500)); ?>"><?php echo e($settings['stat_clients'] ?? '500'); ?>+</b><span><?php echo e($settings['stat_clients_label'] ?? 'Happy Clients'); ?></span></div>
            </div>
            <div class="stat">
                <span class="i"><svg class="i"><use href="#globe"/></svg></span>
                <div><b data-n="<?php echo e((int)($settings['stat_countries'] ?? 25)); ?>"><?php echo e($settings['stat_countries'] ?? '25'); ?>+</b><span><?php echo e($settings['stat_countries_label'] ?? 'Countries'); ?></span></div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us + CTA Card -->
<section class="why" id="why">
    <div class="wrap">
        <div>
            <span class="lab">Why Choose Us</span>
            <h2><?php echo e($settings['why_heading'] ?? 'Your Success, Our Priority'); ?></h2>
            <div class="feat">
                <div>
                    <span class="i"><svg class="i"><use href="#bulb"/></svg></span>
                    <h4>Expert Team</h4>
                    <p>Industry-leading professionals with deep domain knowledge.</p>
                </div>
                <div>
                    <span class="i"><svg class="i"><use href="#rocket"/></svg></span>
                    <h4>Innovative Solutions</h4>
                    <p>Cutting-edge strategies for your business growth.</p>
                </div>
                <div>
                    <span class="i"><svg class="i"><use href="#shield"/></svg></span>
                    <h4>Commitment to Quality</h4>
                    <p>Delivering excellence in every project we undertake.</p>
                </div>
                <div>
                    <span class="i"><svg class="i"><use href="#head"/></svg></span>
                    <h4>Dedicated Support</h4>
                    <p>Always here to support you at every step.</p>
                </div>
            </div>
        </div>

        <div class="cta1" id="contact">
            <h3><?php echo e($settings['cta_card_title'] ?? "Let's Build Something Great Together"); ?></h3>
            <p><?php echo e($settings['cta_card_text'] ?? 'Get in touch with our experts today.'); ?></p>
            <a href="#contact" class="btn white sm" data-open-contact>Contact Us <svg class="i"><use href="#arrow"/></svg></a>
        </div>
    </div>
</section>

<!-- Case Studies -->
<section class="work" id="case-studies">
    <div class="wrap">
        <div class="top">
            <div><span class="lab">Our Work</span><h2>Case Studies</h2></div>
            <a class="va" href="#contact" data-open-contact>View All Case Studies →</a>
        </div>

        <div class="cs">
            <a href="#contact" data-open-contact data-service="Risk & Compliance">
                <img class="ph" src="<?php echo e(asset('images/case1.jpg')); ?>" alt="Global Enterprise Compliance" width="180" height="145" loading="lazy">
                <div class="tx">
                    <span class="tag">Risk &amp; Compliance</span>
                    <h4>Enhancing Compliance Framework for a Global Enterprise</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>

            <a href="#contact" data-open-contact data-service="Cyber Security">
                <img class="ph" src="<?php echo e(asset('images/case2.jpg')); ?>" alt="Financial Firm Cyber Defense" width="180" height="145" loading="lazy">
                <div class="tx">
                    <span class="tag">Cyber Security</span>
                    <h4>Strengthening Cyber Defenses for a Financial Firm</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>

            <a href="#contact" data-open-contact data-service="Forensic Investigation">
                <img class="ph" src="<?php echo e(asset('images/case3.jpg')); ?>" alt="High-Profile Digital Forensics" width="180" height="145" loading="lazy">
                <div class="tx">
                    <span class="tag">Forensic Investigation</span>
                    <h4>Digital Forensics for a High-Profile Case</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="test" id="testimonials">
    <div class="wrap">
        <div class="head" style="margin-bottom:18px">
            <span class="lab">What Our Clients Say</span>
            <h2 style="font-size:20px">Trusted by Businesses Worldwide</h2>
        </div>

        <div class="tw">
            <button class="tn p" aria-label="Previous Testimonial">‹</button>
            <div class="tslide">
                <div class="tsl on">
                    <div class="q">“</div>
                    <p>Netrika's expertise and commitment have been instrumental in our success. Their team is professional, responsive and truly understands our needs.</p>
                    <div class="who">
                        <img class="av" src="<?php echo e(asset('images/avatar1.jpg')); ?>" alt="Priya Sharma" width="36" height="36" loading="lazy">
                        <div><b>Priya Sharma</b><small>CEO, Global Enterprises</small></div>
                    </div>
                </div>
                <div class="tsl">
                    <div class="q">“</div>
                    <p>Their forensic and due diligence work gave us the clarity we needed to close a critical acquisition with complete confidence.</p>
                    <div class="who">
                        <div class="av-fallback">R</div>
                        <div><b>Rahul Mehta</b><small>CFO, Apex Holdings</small></div>
                    </div>
                </div>
                <div class="tsl">
                    <div class="q">“</div>
                    <p>A dependable cyber security partner. Their training programs transformed how our teams handle risk every day.</p>
                    <div class="who">
                        <div class="av-fallback">A</div>
                        <div><b>Anita Verma</b><small>CISO, FinServe Group</small></div>
                    </div>
                </div>
            </div>
            <button class="tn n" aria-label="Next Testimonial">›</button>
        </div>
    </div>
</section>

<!-- Blog / Insights -->
<section class="blog" id="insights">
    <div class="wrap">
        <div class="top">
            <div><span class="lab">Latest Insights</span><h2>From Our Blog</h2></div>
            <a class="va" href="#contact" data-open-contact>View All Articles →</a>
        </div>

        <div class="bl">
            <a href="#contact" data-open-contact>
                <img class="ph" src="<?php echo e(asset('images/blog1.jpg')); ?>" alt="Top 5 Cyber Security Trends for 2027" width="160" height="145" loading="lazy">
                <div class="tx">
                    <small><svg class="i"><use href="#cal"/></svg> Dec 10, 2026</small>
                    <h4>Top 5 Cyber Security Trends for 2027</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>

            <a href="#contact" data-open-contact>
                <img class="ph" src="<?php echo e(asset('images/blog2.jpg')); ?>" alt="Understanding the Latest Regulatory Changes" width="160" height="145" loading="lazy">
                <div class="tx">
                    <small><svg class="i"><use href="#cal"/></svg> Dec 05, 2026</small>
                    <h4>Understanding the Latest Regulatory Changes</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>

            <a href="#contact" data-open-contact>
                <img class="ph" src="<?php echo e(asset('images/blog3.jpg')); ?>" alt="How AI is Transforming Business Consulting" width="160" height="145" loading="lazy">
                <div class="tx">
                    <small><svg class="i"><use href="#cal"/></svg> Nov 28, 2026</small>
                    <h4>How AI is Transforming Business Consulting</h4>
                    <span class="more" style="margin:0">Read More →</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Bottom CTA Banner -->
<section class="band">
    <div class="wrap">
        <div>
            <h3><?php echo e($settings['cta_band_title'] ?? 'Ready to Transform Your Business?'); ?></h3>
            <p><?php echo e($settings['cta_band_text'] ?? 'Partner with Netrika for expert guidance and innovative solutions.'); ?></p>
        </div>
        <a href="#contact" class="btn white sm" data-open-contact>Get a Free Consultation <svg class="i"><use href="#arrow"/></svg></a>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="wrap">
        <div class="g">
            <div>
                <a href="#home" class="logo">
                    <svg width="42" height="38" viewBox="0 0 38 34" aria-hidden="true">
                        <path d="M2 32V4h10l12 18V4h8v28H22L10 14v18z" fill="#0b6fe0"/>
                        <path d="M26 4h8v8z" fill="#2f9bff"/>
                    </svg>
                    <span class="logo-text"><b>Netrika</b><small>Consulting</small></span>
                </a>
                <p style="margin-top:14px;color:#b2c5e8"><?php echo e($settings['footer_tagline'] ?? 'Strategy. Technology. Transformation.'); ?></p>
            </div>

            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#insights">Insights</a></li>
                    <li><a href="#contact" data-open-contact>Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h5>Our Services</h5>
                <ul>
                    <?php $__currentLoopData = $allServices->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="#services"><?php echo e($svc->title); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <div>
                <h5>Connect With Us</h5>
                <div class="soc2">
                    <a href="#contact" aria-label="LinkedIn">in</a>
                    <a href="#contact" aria-label="X">X</a>
                    <a href="#contact" aria-label="YouTube">▶</a>
                    <a href="#contact" aria-label="Facebook">f</a>
                </div>
                <p style="margin-bottom:6px"><svg class="i"><use href="#mail"/></svg> <?php echo e($settings['email'] ?? 'info@netrika.com'); ?></p>
                <p><svg class="i"><use href="#phone"/></svg> <?php echo e($settings['phone'] ?? '+91 98765 43210'); ?></p>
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
            <span><?php echo e($settings['footer_copyright'] ?? '© 2026 Netrika Consulting. All rights reserved.'); ?></span>
            <span><a href="<?php echo e(route('admin.login')); ?>" style="color:#9cc4ff">Admin Login</a> | Privacy Policy | Terms &amp; Conditions</span>
        </div>
    </div>
</footer>

<!-- Contact Form Modal -->
<div class="modal-backdrop" id="contactModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <button class="modal-close" id="closeContactModal" aria-label="Close">×</button>
        <h3 id="modalTitle">Get in Touch with Netrika</h3>
        <p class="subtext">Share your requirements and our consulting team will respond shortly.</p>

        <form id="demoContactForm" action="<?php echo e(route('contact.store')); ?>" method="POST" class="form-grid">
            <?php echo csrf_field(); ?>
            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">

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
                <label for="modalService">Service of Interest</label>
                <select id="modalService" name="service_id">
                    <option value="">General Consultation</option>
                    <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($svc->id); ?>"><?php echo e($svc->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<script src="<?php echo e(asset('js/main.js')); ?>"></script>
</body>
</html>
<?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/home.blade.php ENDPATH**/ ?>
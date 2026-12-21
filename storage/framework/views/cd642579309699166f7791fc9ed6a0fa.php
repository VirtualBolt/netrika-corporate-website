<?php
    $mediaUrl = fn (string $key, string $default): string => !empty($settings[$key])
        ? asset('storage/' . ltrim($settings[$key], '/'))
        : asset($default);

    $heroVideoUrl = $settings['hero_video_url'] ?? 'https://youtu.be/uAoIlrmhKVA?si=5AsJtITEoxOh6zCH';
    $ctaBgUrl = $mediaUrl('cta_network_image', 'images/cta-network.jpg');
    $servicesCols = max(1, min(5, $featuredServices->count() ?: 5));
    $caseCount = max(0, min(3, (int) ($settings['case_studies_display_count'] ?? 3)));
    $blogCount = max(0, min(3, (int) ($settings['blog_display_count'] ?? 3)));
    $footerServicesCount = max(1, min(12, (int) ($settings['footer_services_count'] ?? 5)));

    $caseStudies = [
        [
            'image' => $mediaUrl('case1_image', 'images/case1.jpg'),
            'alt' => 'Global Enterprise Compliance',
            'tag' => 'Risk & Compliance',
            'title' => 'Enhancing Compliance Framework for a Global Enterprise',
            'service' => 'Risk & Compliance',
        ],
        [
            'image' => $mediaUrl('case2_image', 'images/case2.jpg'),
            'alt' => 'Financial Firm Cyber Defense',
            'tag' => 'Cyber Security',
            'title' => 'Strengthening Cyber Defenses for a Financial Firm',
            'service' => 'Cyber Security',
        ],
        [
            'image' => $mediaUrl('case3_image', 'images/case3.jpg'),
            'alt' => 'High-Profile Digital Forensics',
            'tag' => 'Forensic Investigation',
            'title' => 'Digital Forensics for a High-Profile Case',
            'service' => 'Forensic Investigation',
        ],
    ];

    $blogPosts = [
        [
            'image' => $mediaUrl('blog1_image', 'images/blog1.jpg'),
            'alt' => 'Top 5 Cyber Security Trends for 2027',
            'date' => 'Dec 10, 2026',
            'title' => 'Top 5 Cyber Security Trends for 2027',
        ],
        [
            'image' => $mediaUrl('blog2_image', 'images/blog2.jpg'),
            'alt' => 'Understanding the Latest Regulatory Changes',
            'date' => 'Dec 05, 2026',
            'title' => 'Understanding the Latest Regulatory Changes',
        ],
        [
            'image' => $mediaUrl('blog3_image', 'images/blog3.jpg'),
            'alt' => 'How AI is Transforming Business Consulting',
            'date' => 'Nov 28, 2026',
            'title' => 'How AI is Transforming Business Consulting',
        ],
    ];

    $subServiceGroups = [
        'forensic-investigations' => [
            'label' => 'Forensic Investigations',
            'items' => [
                [
                    'title' => 'Anti-Money Laundering (AML) and Know Your Customers (KYC)',
                    'short' => 'Strengthen financial crime controls with end-to-end AML compliance reviews, transaction monitoring, and enhanced KYC verification.',
                    'points' => [
                        'Customer Due Diligence (CDD) & Enhanced Due Diligence (EDD)',
                        'Suspicious transaction analysis & regulatory reporting support',
                        'AML policy design, risk scoring & internal audit readiness',
                        'Sanctions, PEP & adverse media screening workflows',
                    ],
                ],
                [
                    'title' => 'Credit card Frauds',
                    'short' => 'Rapid investigation of card-not-present, skimming, identity theft, and internal payment-channel fraud to minimize financial loss.',
                    'points' => [
                        'Compromised card & merchant transaction trail reconstruction',
                        'Chargeback dispute evidence & root-cause analysis',
                        'Insider collusion & payment gateway vulnerability review',
                        'Preventive fraud control recommendations & reporting',
                    ],
                ],
                [
                    'title' => 'E-discovery & Cyber Forensics',
                    'short' => 'Court-admissible digital evidence collection, forensic imaging, and e-discovery review with strict chain-of-custody standards.',
                    'points' => [
                        'Laptop, server, cloud & mobile device forensic acquisition',
                        'Deleted data recovery, email & chat artifact analysis',
                        'Legal hold management & e-discovery document production',
                        'Data exfiltration, IP theft & insider-threat investigations',
                    ],
                ],
                [
                    'title' => 'Mystery Shopping/Mystery Audit',
                    'short' => 'Discreet on-ground and digital audits to evaluate compliance, customer experience, cash handling, and ethical standards.',
                    'points' => [
                        'Undercover branch, retail & dealership compliance checks',
                        'Sales ethics, mis-selling & SOP adherence audits',
                        'Call center & digital customer journey evaluations',
                        'Actionable scorecard reporting with photographic proof',
                    ],
                ],
            ],
        ],
        'due-diligence' => [
            'label' => 'Due Diligence',
            'items' => [
                [
                    'title' => 'Corporate Due Diligence Service',
                    'short' => 'Comprehensive pre-investment and M&A intelligence covering corporate ownership, litigation, regulatory filings, and market standing.',
                    'points' => [
                        'Beneficial ownership & group structure mapping',
                        'Civil, criminal & regulatory litigation history checks',
                        'Financial health, insolvency & lien/charge verification',
                        'Discreet industry source & reputation checks',
                    ],
                ],
                [
                    'title' => 'Counterparty Due Diligence',
                    'short' => 'Vet vendors, distributors, joint-venture partners, and agents before onboarding to reduce operational and compliance exposure.',
                    'points' => [
                        'Third-party registration, licensing & tax verification',
                        'Global sanctions, watchlists & debarment screening',
                        'FCPA / UKBA anti-bribery risk evaluation',
                        'Ongoing monitoring alerts for adverse changes',
                    ],
                ],
                [
                    'title' => 'Integrity Due Diligence',
                    'short' => 'Deep reputational and ethical background checks on promoters, executives, and key decision-makers across jurisdictions.',
                    'points' => [
                        'Political exposure (PEP) & conflict-of-interest checks',
                        'Adverse media, social footprint & controversy screening',
                        'Human-source inquiries on leadership integrity',
                        'Executive summary risk ratings for boards & investors',
                    ],
                ],
                [
                    'title' => 'NGO Due Diligence Service',
                    'short' => 'Verify credibility, governance, funding transparency, and statutory compliance of NGOs and CSR implementation partners.',
                    'points' => [
                        'Trust/society registration, 12A, 80G & FCRA checks',
                        'On-site project & beneficiary verification audits',
                        'Trustee background & related-party conflict reviews',
                        'Fund-utilization integrity & CSR compliance reporting',
                    ],
                ],
            ],
        ],
        'security-risk-consulting' => [
            'label' => 'Security & Risk Consulting',
            'items' => [
                [
                    'title' => 'Crisis Management and Business Continuity Planning',
                    'short' => 'Build resilient response playbooks, crisis command structures, and BCP/DR plans to keep critical operations running.',
                    'points' => [
                        'Business Impact Analysis (BIA) & risk assessment',
                        'Crisis management manuals & escalation matrices',
                        'Tabletop simulations & emergency response drills',
                        'ISO 22301-aligned continuity & recovery frameworks',
                    ],
                ],
                [
                    'title' => 'Embedded Resources',
                    'short' => 'Deploy experienced security, risk, and compliance specialists directly inside your organization for seamless operational support.',
                    'points' => [
                        'On-site regional security managers & analysts',
                        'Risk, investigation & compliance program coordinators',
                        'Flexible short-term and long-term deployment models',
                        'Backed by Netrika’s central intelligence & advisory team',
                    ],
                ],
                [
                    'title' => 'Executive Protection',
                    'short' => 'Discreet, intelligence-led close protection, journey management, and travel risk support for leadership and VIPs.',
                    'points' => [
                        'Threat assessments & advance route reconnaissance',
                        'Trained close protection officers & secure transport',
                        'Event, AGM & high-profile visit security planning',
                        '24/7 travel advisory & emergency extraction coordination',
                    ],
                ],
                [
                    'title' => 'Security Audits',
                    'short' => 'Independent physical and procedural audits for corporate offices, plants, warehouses, and data centers to close security gaps.',
                    'points' => [
                        'Site Threat & Vulnerability Risk Assessments (TVRA)',
                        'Guard force, access control & CCTV effectiveness review',
                        'Supply-chain, cargo & warehouse security audits',
                        'Prioritized remediation roadmap with cost benchmarks',
                    ],
                ],
                [
                    'title' => 'Security and Engineering Design',
                    'short' => 'End-to-end physical security architecture, electronic surveillance design, and integrated command-center engineering.',
                    'points' => [
                        'Perimeter protection, ACS & IP CCTV system design',
                        'SOC / Command Center layout & technology specification',
                        'BOQ preparation, vendor evaluation & tender support',
                        'Project supervision, commissioning & acceptance testing',
                    ],
                ],
            ],
        ],
    ];
?>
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
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=2">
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
                        <?php $__currentLoopData = $subServiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="dd-group">
                                <a href="#sub-services"><?php echo e($group['label']); ?> <span class="sub-arrow">›</span></a>
                                <div class="dd-sub">
                                    <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="#sub-services"
                                           data-sub-detail
                                           data-category="<?php echo e($group['label']); ?>"
                                           data-title="<?php echo e($sub['title']); ?>"
                                           data-desc="<?php echo e($sub['short']); ?>"
                                           data-points="<?php echo e(implode('|', $sub['points'])); ?>"><?php echo e($sub['title']); ?></a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <hr style="border:0;border-top:1px solid #edf2fa;margin:6px 4px;">
                        <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!in_array($svc->title, ['Forensic Investigation', 'Forensic Investigations', 'Due Diligence', 'Security & Risk Consulting'], true)): ?>
                                <a href="#contact" data-open-contact data-service="<?php echo e($svc->title); ?>"><?php echo e($svc->title); ?></a>
                            <?php endif; ?>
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
        <div class="bg" style="background-image:url('<?php echo e($mediaUrl('hero_slide1_image', 'images/hero1.jpg')); ?>')"></div>
        <div class="wrap">
            <div class="eyebrow"><?php echo e($settings['hero_eyebrow'] ?? 'STRATEGY • TECHNOLOGY • TRANSFORMATION'); ?></div>
            <h1><?php echo e($settings['hero_title'] ?? 'Building a Smarter Future'); ?> <em><?php echo e($settings['hero_title_highlight'] ?? 'Together'); ?></em></h1>
            <p><?php echo e($settings['hero_subtitle'] ?? 'We help organizations navigate change, harness technology, and achieve sustainable growth.'); ?></p>
            <div class="btns">
                <a href="#services" class="btn">Explore Our Services <svg class="i"><use href="#arrow"/></svg></a>
                <a href="#" class="btn ghost" data-open-video data-video-url="<?php echo e($heroVideoUrl); ?>">▷ Watch Video</a>
            </div>
        </div>
    </div>

    <div class="slide">
        <div class="bg" style="background-image:url('<?php echo e($mediaUrl('hero_slide2_image', 'images/case1.jpg')); ?>')"></div>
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
        <div class="bg" style="background-image:url('<?php echo e($mediaUrl('hero_slide3_image', 'images/about.jpg')); ?>')"></div>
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

        <div class="cards" style="grid-template-columns: repeat(<?php echo e($servicesCols); ?>, 1fr);">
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

<!-- Specialized Sub-Services (Frontend Showcase) -->
<section class="subservices" id="sub-services">
    <div class="wrap">
        <div class="head">
            <span class="lab">Sub Services</span>
            <h2>Specialized Consulting Solutions</h2>
            <p>Explore our focused practice areas under Forensic Investigations, Due Diligence, and Security &amp; Risk Consulting.</p>
        </div>

        <div class="sub-tabs" role="tablist">
            <?php $__currentLoopData = $subServiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button"
                        class="sub-tab <?php echo e($loop->first ? 'active' : ''); ?>"
                        data-tab="<?php echo e($groupKey); ?>"
                        role="tab"><?php echo e($group['label']); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php $__currentLoopData = $subServiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sub-panel <?php echo e($loop->first ? 'active' : ''); ?>" data-panel="<?php echo e($groupKey); ?>">
                <div class="sub-grid <?php echo e(count($group['items']) === 5 ? 'cols-5' : ''); ?>">
                    <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sub-card">
                            <span class="sub-badge"><?php echo e($group['label']); ?></span>
                            <h3><?php echo e($sub['title']); ?></h3>
                            <p><?php echo e($sub['short']); ?></p>
                            <div class="sub-card-actions">
                                <a href="#"
                                   data-sub-detail
                                   data-category="<?php echo e($group['label']); ?>"
                                   data-title="<?php echo e($sub['title']); ?>"
                                   data-desc="<?php echo e($sub['short']); ?>"
                                   data-points="<?php echo e(implode('|', $sub['points'])); ?>">View Details →</a>
                                <a href="#contact"
                                   class="sub-enquire"
                                   data-open-contact
                                   data-service="<?php echo e($sub['title']); ?>">Enquire →</a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<!-- About Netrika -->
<section class="about" id="about">
    <div class="wrap">
        <div class="pic">
            <img src="<?php echo e($mediaUrl('about_image', 'images/about.jpg')); ?>" alt="Netrika Consulting Executive Team" width="460" height="270" loading="lazy">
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

        <div class="cta1" id="contact" style="background-image:linear-gradient(115deg, rgba(6, 21, 52, 0.94) 0%, rgba(11, 59, 134, 0.78) 100%), url('<?php echo e($ctaBgUrl); ?>');">
            <h3><?php echo e($settings['cta_card_title'] ?? "Let's Build Something Great Together"); ?></h3>
            <p><?php echo e($settings['cta_card_text'] ?? 'Get in touch with our experts today.'); ?></p>
            <a href="#contact" class="btn white sm" data-open-contact>Contact Us <svg class="i"><use href="#arrow"/></svg></a>
        </div>
    </div>
</section>

<?php if($caseCount > 0): ?>
<!-- Case Studies -->
<section class="work" id="case-studies">
    <div class="wrap">
        <div class="top">
            <div><span class="lab">Our Work</span><h2>Case Studies</h2></div>
            <a class="va" href="#contact" data-open-contact>View All Case Studies →</a>
        </div>

        <div class="cs" style="grid-template-columns: repeat(<?php echo e($caseCount); ?>, 1fr);">
            <?php $__currentLoopData = array_slice($caseStudies, 0, $caseCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#contact" data-open-contact data-service="<?php echo e($cs['service']); ?>">
                    <img class="ph" src="<?php echo e($cs['image']); ?>" alt="<?php echo e($cs['alt']); ?>" width="180" height="145" loading="lazy">
                    <div class="tx">
                        <span class="tag"><?php echo e($cs['tag']); ?></span>
                        <h4><?php echo e($cs['title']); ?></h4>
                        <span class="more" style="margin:0">Read More →</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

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
                        <img class="av" src="<?php echo e($mediaUrl('testimonial1_avatar', 'images/avatar1.jpg')); ?>" alt="Priya Sharma" width="36" height="36" loading="lazy">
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

<?php if($blogCount > 0): ?>
<!-- Blog / Insights -->
<section class="blog" id="insights">
    <div class="wrap">
        <div class="top">
            <div><span class="lab">Latest Insights</span><h2>From Our Blog</h2></div>
            <a class="va" href="#contact" data-open-contact>View All Articles →</a>
        </div>

        <div class="bl" style="grid-template-columns: repeat(<?php echo e($blogCount); ?>, 1fr);">
            <?php $__currentLoopData = array_slice($blogPosts, 0, $blogCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#contact" data-open-contact>
                    <img class="ph" src="<?php echo e($post['image']); ?>" alt="<?php echo e($post['alt']); ?>" width="160" height="145" loading="lazy">
                    <div class="tx">
                        <small><svg class="i"><use href="#cal"/></svg> <?php echo e($post['date']); ?></small>
                        <h4><?php echo e($post['title']); ?></h4>
                        <span class="more" style="margin:0">Read More →</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Bottom CTA Banner -->
<section class="band" style="background-image:linear-gradient(100deg, rgba(6, 26, 69, 0.94) 0%, rgba(11, 74, 160, 0.85) 60%, rgba(10, 58, 133, 0.88) 100%), url('<?php echo e($ctaBgUrl); ?>');">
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
                    <?php $__currentLoopData = $allServices->take($footerServicesCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            <input type="hidden" name="subject" id="modalSubject" value="">

            <div class="form-group">
                <label for="modalService">Select Service</label>
                <select id="modalService" name="service_id">
                    <option value="">Select Service</option>
                    <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($svc->id); ?>"><?php echo e($svc->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $subServiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <optgroup label="<?php echo e($group['label']); ?> — Sub Services">
                            <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value=""><?php echo e($sub['title']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </optgroup>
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

<!-- YouTube Watch Video Popup Modal -->
<div class="modal-backdrop" id="videoModal" role="dialog" aria-modal="true" aria-label="Company Video">
    <div class="video-modal-box">
        <button class="modal-close" id="closeVideoModal" aria-label="Close Video">×</button>
        <div class="video-frame-wrap">
            <iframe id="videoFrame" src="" title="Netrika Consulting Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Sub-Service Detail Popup Modal (Frontend Only) -->
<div class="modal-backdrop" id="subServiceModal" role="dialog" aria-modal="true" aria-labelledby="subModalTitle">
    <div class="sub-modal-box">
        <button class="modal-close" id="closeSubServiceModal" aria-label="Close">×</button>
        <span class="tag" id="subModalCategory">Sub Service</span>
        <h3 id="subModalTitle">Sub Service Title</h3>
        <p id="subModalDesc"></p>
        <ul class="sub-detail-list" id="subModalPoints"></ul>
        <a href="#contact" class="btn" id="subModalEnquire">Request Consultation <svg class="i"><use href="#arrow"/></svg></a>
    </div>
</div>

<script src="<?php echo e(asset('js/main.js')); ?>?v=2"></script>
</body>
</html>
<?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/home.blade.php ENDPATH**/ ?>
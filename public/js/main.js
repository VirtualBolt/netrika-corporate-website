document.addEventListener('DOMContentLoaded', () => {
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

    // Mobile hamburger menu
    const burger = $('#burger');
    const nav = $('#nav');
    if (burger && nav) {
        burger.addEventListener('click', () => nav.classList.toggle('show'));
    }

    // Dropdown toggles (Services & Insights)
    $$('.has-dd').forEach((item) => {
        const trigger = item.querySelector('.dd-trigger');
        if (!trigger) return;

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = item.classList.contains('open');
            $$('.has-dd').forEach((other) => other.classList.remove('open'));
            if (!isOpen) item.classList.add('open');
        });

        item.addEventListener('mouseenter', () => {
            if (window.innerWidth > 980) item.classList.add('open');
        });

        item.addEventListener('mouseleave', () => {
            if (window.innerWidth > 980) item.classList.remove('open');
        });
    });

    document.addEventListener('click', () => {
        $$('.has-dd').forEach((item) => item.classList.remove('open'));
    });

    // Hero Slider
    const slides = $$('.slide');
    const dots = $$('.dots i');
    let currentSlide = 0;
    let slideTimer;

    function goToSlide(index) {
        if (!slides.length) return;
        currentSlide = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('on', i === currentSlide));
        dots.forEach((d, i) => d.classList.toggle('on', i === currentSlide));
    }

    function startAutoSlide() {
        clearInterval(slideTimer);
        slideTimer = setInterval(() => goToSlide(currentSlide + 1), 5500);
    }

    const nextBtn = $('.arr.n');
    const prevBtn = $('.arr.p');
    if (nextBtn) nextBtn.addEventListener('click', () => { goToSlide(currentSlide + 1); startAutoSlide(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(currentSlide - 1); startAutoSlide(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { goToSlide(i); startAutoSlide(); }));
    if (slides.length > 1) startAutoSlide();

    // Testimonials Slider
    const testimonials = $$('.tsl');
    let currentTestimonial = 0;

    function showTestimonial(index) {
        if (!testimonials.length) return;
        currentTestimonial = (index + testimonials.length) % testimonials.length;
        testimonials.forEach((t, i) => t.classList.toggle('on', i === currentTestimonial));
    }

    const tNext = $('.tn.n');
    const tPrev = $('.tn.p');
    if (tNext) tNext.addEventListener('click', () => showTestimonial(currentTestimonial + 1));
    if (tPrev) tPrev.addEventListener('click', () => showTestimonial(currentTestimonial - 1));
    if (testimonials.length > 1) setInterval(() => showTestimonial(currentTestimonial + 1), 7000);

    // Count-up Stats on Scroll
    const statEls = $$('[data-n]');
    if (statEls.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.n, 10) || 0;
                let value = 0;
                const step = Math.max(1, Math.ceil(target / 40));
                const timer = setInterval(() => {
                    value += step;
                    if (value >= target) {
                        value = target;
                        clearInterval(timer);
                    }
                    el.textContent = `${value}+`;
                }, 30);
                io.unobserve(el);
            });
        }, { threshold: 0.5 });

        statEls.forEach((el) => io.observe(el));
    }

    // Contact Modal (for Get a Quote / Contact Us / Service Learn More)
    const modal = $('#contactModal');
    const modalServiceSelect = $('#modalService');
    const openTriggers = $$('[data-open-contact]');
    const closeModalBtn = $('#closeContactModal');
    const contactForm = $('#demoContactForm');
    const formStatus = $('#demoFormStatus');

    function openModal(serviceName = '') {
        if (!modal) return;
        if (modalServiceSelect) {
            if (serviceName) {
                const target = serviceName.toLowerCase();
                const match = [...modalServiceSelect.options].find(
                    (opt) => opt.textContent.trim().toLowerCase() === target || opt.value.toLowerCase() === target
                );
                if (match) {
                    modalServiceSelect.value = match.value;
                    const subjectInput = $('#modalSubject');
                    if (subjectInput) subjectInput.value = serviceName;
                }
            } else {
                modalServiceSelect.value = '';
            }
        }
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    openTriggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal(btn.dataset.service || '');
        });
    });

    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    if (modalServiceSelect) {
        modalServiceSelect.addEventListener('change', () => {
            const subjectInput = $('#modalSubject');
            if (!subjectInput) return;
            const selected = modalServiceSelect.options[modalServiceSelect.selectedIndex];
            subjectInput.value = selected && selected.textContent.trim() !== 'Select Service'
                ? selected.textContent.trim()
                : '';
        });
    }

    if (contactForm && formStatus) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const res = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(contactForm),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Please check your input.');
                    formStatus.style.color = '#b91c1c';
                    formStatus.textContent = firstErr;
                    formStatus.classList.add('show');
                    return;
                }

                formStatus.style.color = '#0b7a3e';
                formStatus.textContent = data.message || 'Thank you! Your message has been sent.';
                formStatus.classList.add('show');
                contactForm.reset();
                setTimeout(() => {
                    formStatus.classList.remove('show');
                    closeModal();
                }, 2200);
            } catch {
                contactForm.submit();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // YouTube Watch Video Popup Modal
    const videoModal = $('#videoModal');
    const videoFrame = $('#videoFrame');
    const closeVideoBtn = $('#closeVideoModal');

    function toYouTubeEmbedUrl(url) {
        if (!url) return '';
        let videoId = '';
        const shortMatch = url.match(/youtu\.be\/([A-Za-z0-9_-]{6,})/);
        const watchMatch = url.match(/[?&]v=([A-Za-z0-9_-]{6,})/);
        const embedMatch = url.match(/youtube\.com\/embed\/([A-Za-z0-9_-]{6,})/);

        if (shortMatch) videoId = shortMatch[1];
        else if (watchMatch) videoId = watchMatch[1];
        else if (embedMatch) videoId = embedMatch[1];

        return videoId ? `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0` : url;
    }

    function closeVideoModal() {
        if (!videoModal) return;
        videoModal.classList.remove('open');
        if (videoFrame) videoFrame.src = '';
        document.body.style.overflow = '';
    }

    $$('[data-open-video]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            if (!videoModal || !videoFrame) return;
            const embedUrl = toYouTubeEmbedUrl(btn.dataset.videoUrl || '');
            if (!embedUrl) return;
            videoFrame.src = embedUrl;
            videoModal.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
    });

    if (closeVideoBtn) closeVideoBtn.addEventListener('click', closeVideoModal);
    if (videoModal) {
        videoModal.addEventListener('click', (e) => {
            if (e.target === videoModal) closeVideoModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal();
            closeVideoModal();
            closeSubServiceModal();
        }
    });

    // Mobile nested dropdown toggle inside Services menu
    $$('.dd-group > a').forEach((link) => {
        link.addEventListener('click', (e) => {
            if (window.innerWidth <= 980) {
                e.preventDefault();
                e.stopPropagation();
                link.parentElement.classList.toggle('open');
            }
        });
    });

    // Sub-Services Category Tabs
    const subTabs = $$('.sub-tab');
    const subPanels = $$('.sub-panel');
    subTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;
            subTabs.forEach((t) => t.classList.toggle('active', t === tab));
            subPanels.forEach((p) => p.classList.toggle('active', p.dataset.panel === target));
        });
    });

    // Sub-Service Detail Popup Modal (Frontend Only)
    const subModal = $('#subServiceModal');
    const subModalCategory = $('#subModalCategory');
    const subModalTitle = $('#subModalTitle');
    const subModalDesc = $('#subModalDesc');
    const subModalPoints = $('#subModalPoints');
    const subModalEnquire = $('#subModalEnquire');
    const closeSubModalBtn = $('#closeSubServiceModal');

    function closeSubServiceModal() {
        if (!subModal) return;
        subModal.classList.remove('open');
        document.body.style.overflow = '';
    }

    $$('[data-sub-detail]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            if (!subModal) return;
            const title = el.dataset.title || '';
            const category = el.dataset.category || '';
            const desc = el.dataset.desc || '';
            const points = (el.dataset.points || '').split('|').filter(Boolean);

            if (subModalCategory) subModalCategory.textContent = category;
            if (subModalTitle) subModalTitle.textContent = title;
            if (subModalDesc) subModalDesc.textContent = desc;
            if (subModalPoints) {
                subModalPoints.innerHTML = points.map((pt) => `<li>${pt}</li>`).join('');
            }
            if (subModalEnquire) {
                subModalEnquire.dataset.service = category;
                subModalEnquire.dataset.subService = title;
            }

            subModal.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
    });

    if (closeSubModalBtn) closeSubModalBtn.addEventListener('click', closeSubServiceModal);
    if (subModal) {
        subModal.addEventListener('click', (e) => {
            if (e.target === subModal) closeSubServiceModal();
        });
    }
    if (subModalEnquire) {
        subModalEnquire.addEventListener('click', (e) => {
            e.preventDefault();
            const serviceLabel = subModalEnquire.dataset.subService || subModalEnquire.dataset.service || '';
            closeSubServiceModal();
            openModal(subModalEnquire.dataset.service || '');
            const subjectInput = $('#modalSubject');
            if (subjectInput && serviceLabel) subjectInput.value = serviceLabel;
        });
    }
});

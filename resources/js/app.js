import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Micro haptic vibration helper for mobile devices (Android)
window.vibrateHaptic = function (pattern = 12) {
    if (typeof navigator !== 'undefined' && 'vibrate' in navigator) {
        try {
            navigator.vibrate(pattern);
        } catch (e) {
            // Ignore if vibration not permitted
        }
    }
};

Alpine.data('countUp', (target, options = {}) => ({
    val: 0,
    init() {
        const final = Number(target) || 0;
        const prefix = options.prefix ?? '';
        const duration = options.duration ?? 1000;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const formatter = new Intl.NumberFormat('id-ID');

        this.display = prefix + formatter.format(final);

        if (reduced || final === 0) {
            return;
        }

        const start = performance.now();
        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            this.val = Math.round(final * eased);
            this.display = prefix + formatter.format(this.val);

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        this.val = 0;
        requestAnimationFrame(step);
    },
}));

if (typeof window.sidebarCollapsed === 'undefined') {
    window.sidebarCollapsed = false;
}

if (typeof window.appLayout === 'function') {
    Alpine.data('appLayout', window.appLayout);
}

/* Premium text motion — split teks menjadi kata, lalu per-kata reveal */
(function initTextSplit() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.querySelectorAll('[data-split]').forEach(el => {
        const baseDelay = parseInt(el.getAttribute('data-split-delay') || '0', 10) || 0;
        const step = parseInt(el.getAttribute('data-split-step') || '70', 10) || 70;
        const grad = el.getAttribute('data-grad') || '';
        const raw = el.textContent;
        const words = raw.split(/\s+/).filter(Boolean);
        el.textContent = '';
        words.forEach((word, i) => {
            const outer = document.createElement('span');
            outer.className = 'tr-word';
            outer.setAttribute('aria-hidden', 'true');
            const inner = document.createElement('span');
            inner.className = 'tr-word-inner' + (grad ? ' ' + grad : '');
            inner.textContent = word;
            inner.style.setProperty('--tr-delay', (baseDelay + i * step) + 'ms');
            outer.appendChild(inner);
            el.appendChild(outer);
            if (i < words.length - 1) el.appendChild(document.createTextNode(' '));
        });
        // Jaga spasi antar-fragment (mis. span highlight & tail yang menempel di h1)
        if (/\s$/.test(raw)) el.appendChild(document.createTextNode(' '));
        // Jaga aksesibilitas: teks tetap terbaca screen reader lewat label asli
        el.setAttribute('aria-label', words.join(' '));
        el.classList.add('text-reveal');
    });

    /* Hero entrance: trigger setelah frame pertama ter-render */
    const heroEls = document.querySelectorAll('[data-hero-enter]');
    if (heroEls.length > 0) {
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                document.body.classList.add('hero-entered');
            });
        });
    }
})();

/* Scroll-triggered reveal system */
(function initScrollReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (typeof IntersectionObserver === 'undefined') return;

    const revealEls = document.querySelectorAll('.reveal, .reveal-up, .reveal-down, .reveal-left, .reveal-right, .reveal-scale, .section-reveal, .card-reveal, .stagger-reveal, .stagger-reveal-scale, .reveal-split-left, .reveal-split-right, .text-reveal, .blur-reveal');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(el => observer.observe(el));
})();

Alpine.start();


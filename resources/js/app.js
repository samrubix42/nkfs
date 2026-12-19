import './bootstrap';
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/*
 * Card slider: hero highlights and client reviews.
 * Markup: x-data="slider(ms)" on the wrapper, x-ref="track" on the scrolling row,
 * and buttons calling prev(), next() or go(i). `index` drives the indicator bars.
 */
Alpine.data('slider', (delay = 5000) => ({
    index: 0,
    timer: null,
    ticking: false,

    init() {
        this.start();
    },
    destroy() {
        this.stop();
    },

    slides() {
        return [...this.$refs.track.children];
    },
    maxScroll() {
        return this.$refs.track.scrollWidth - this.$refs.track.clientWidth;
    },
    atEnd() {
        return this.$refs.track.scrollLeft >= this.maxScroll() - 4;
    },

    // Work out which slide is showing after a swipe or scroll.
    sync() {
        if (this.ticking) return;
        this.ticking = true;
        requestAnimationFrame(() => {
            const track = this.$refs.track;
            const slides = this.slides();
            if (this.atEnd()) {
                this.index = slides.length - 1;
            } else {
                let best = 0;
                slides.forEach((s, i) => {
                    if (Math.abs(s.offsetLeft - track.scrollLeft) < Math.abs(slides[best].offsetLeft - track.scrollLeft)) best = i;
                });
                this.index = best;
            }
            this.ticking = false;
        });
    },

    go(i) {
        const slides = this.slides();
        this.index = (i + slides.length) % slides.length;
        this.$refs.track.scrollTo({
            left: Math.min(slides[this.index].offsetLeft, this.maxScroll()),
            behavior: reducedMotion() ? 'auto' : 'smooth',
        });
    },
    next() {
        this.atEnd() ? this.go(0) : this.go(this.index + 1);
    },
    prev() {
        this.$refs.track.scrollLeft <= 4 ? this.go(this.slides().length - 1) : this.go(this.index - 1);
    },

    start() {
        if (!reducedMotion() && !this.timer) this.timer = setInterval(() => this.next(), delay);
    },
    stop() {
        clearInterval(this.timer);
        this.timer = null;
    },
}));

/*
 * SIP calculator. Number boxes and sliders share the same x-model,
 * so they always stay in sync.
 */
Alpine.data('sip', (defaults) => ({
    amount: defaults.amount,
    rate: defaults.rate,
    years: defaults.years,
    limits: { amount: [500, 100000], rate: [1, 30], years: [1, 40] },
    inr: new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }),

    clamp(key, el) {
        const [min, max] = this.limits[key];
        const value = Number(el.value);
        this[key] = Number.isFinite(value) && el.value !== '' ? Math.min(max, Math.max(min, value)) : min;
    },
    safe(key) {
        const [min, max] = this.limits[key];
        const value = Number(this[key]);
        return Number.isFinite(value) ? Math.min(max, Math.max(min, value)) : min;
    },

    get invested() {
        return this.safe('amount') * this.safe('years') * 12;
    },
    get total() {
        const p = this.safe('amount');
        const r = this.safe('rate') / 12 / 100;
        const n = this.safe('years') * 12;
        return r === 0 ? p * n : p * ((Math.pow(1 + r, n) - 1) / r) * (1 + r);
    },
    get ring() {
        const circumference = 2 * Math.PI * 48;
        return `${(this.invested / this.total) * circumference} ${circumference}`;
    },

    format(key) {
        const gain = this.total - this.invested;
        if (key === 'invested') return this.inr.format(this.invested);
        if (key === 'returns') return this.inr.format(gain);
        if (key === 'total') return this.inr.format(this.total);
        if (key === 'gain') {
            if (gain >= 1e7) return '₹' + (gain / 1e7).toFixed(2) + ' Cr';
            if (gain >= 1e5) return '₹' + (gain / 1e5).toFixed(2) + ' L';
            return this.inr.format(gain);
        }
        return '';
    },
}));

/*
 * Enquiry pop-up. Opened by $dispatch('open-enquiry'); also opens by itself
 * once per browser session after 20 seconds.
 */
Alpine.data('enquiryModal', ({ autoOpen = true } = {}) => ({
    open: false,
    autoTimer: null,

    init() {
        if (!autoOpen) return;
        let seen = false;
        try { seen = sessionStorage.getItem('nkfs-enquiry-popup') === '1'; } catch (e) { /* storage blocked */ }
        if (!seen) this.autoTimer = setTimeout(() => this.show(), 20000);
    },
    destroy() {
        clearTimeout(this.autoTimer);
    },
    show() {
        clearTimeout(this.autoTimer);
        this.open = true;
        try { sessionStorage.setItem('nkfs-enquiry-popup', '1'); } catch (e) { /* storage blocked */ }
    },
    hide() {
        this.open = false;
    },
}));

/*
 * Financial health quiz. Each answer scores 0, 1 or 2; the result band
 * and "areas to work on" are worked out in the browser.
 */
const QUIZ_TOPICS = ['Emergency liquidity', 'Emergency fund', 'Life insurance cover', 'Family health insurance', 'Loan EMIs are a large share of income', 'Regular investing', 'Written financial goals', 'Retirement planning', 'Will & nominations', 'Regular reviews'];

Alpine.data('quiz', (total) => ({
    total,
    step: 0,
    done: false,
    answers: Array(total).fill(null),

    answered() { return this.answers.filter((a) => a !== null).length; },
    autoNext() { if (this.step < this.total - 1) setTimeout(() => this.step++, 250); },
    percent() { return Math.round((this.answers.reduce((s, a) => s + (a ?? 0), 0) / (this.total * 2)) * 100); },
    weak() { return this.answers.map((a, i) => (a === 0 ? QUIZ_TOPICS[i] : null)).filter(Boolean); },
    band() {
        const p = this.percent();
        if (p >= 75) return { label: 'Healthy', color: 'var(--color-teal-500)', title: 'You are in good financial shape.', text: 'Your foundations are strong. A periodic review will keep your plan aligned as your life and the markets change.' };
        if (p >= 45) return { label: 'Getting there', color: '#d29a1e', title: 'Good start, with a few gaps to close.', text: 'You have the basics in place, but some areas need attention. A focused plan can close these gaps quickly.' };
        return { label: 'Needs attention', color: '#d0473b', title: 'Your finances need some care.', text: 'Several key areas are exposed. This is common and fixable. Let our advisors help you build a step-by-step plan.' };
    },
    reset() { this.answers = Array(this.total).fill(null); this.step = 0; this.done = false; },
}));

/*
 * Fade sections in as they scroll into view. Runs on first load and after
 * every wire:navigate page change.
 */
document.addEventListener('livewire:navigated', () => {
    const items = document.querySelectorAll('.reveal:not(.is-visible)');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach((el) => io.observe(el));
});

// Links to pages that are switched off render as href="#" (see page_url()).
// Ignore clicks on them so the page does not jump to the top.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href="#"]');
    if (link) event.preventDefault();
});

Livewire.start();

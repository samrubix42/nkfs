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


/*
 * TinyMCE rich text editor bound to a Livewire property (self-hosted from public/tinymce).
 * Markup: <div wire:ignore x-data="richEditor({ property, baseUrl, uploadUrl, contentCss, draftKey })"><textarea x-ref="editor"></textarea></div>
 */
Alpine.data('richEditor', ({ property, baseUrl, uploadUrl, contentCss = [], draftKey = 'new' }) => ({
    editor: null,

    init() {
        if (!window.tinymce) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

        window.tinymce.init({
            target: this.$refs.editor,
            base_url: baseUrl,
            suffix: '.min',
            height: 640,
            min_height: 400,
            branding: false,
            promotion: false,
            browser_spellcheck: true,
            contextmenu: 'link image table',
            menubar: 'file edit view insert format tools table help',
            toolbar_mode: 'sliding',
            toolbar_sticky: true,
            toolbar_sticky_offset: 64,
            plugins: 'advlist anchor autolink autosave charmap code codesample directionality emoticons fullscreen help image insertdatetime link lists media nonbreaking preview quickbars searchreplace table visualblocks visualchars wordcount',
            toolbar: [
                'undo redo restoredraft | blocks styles fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify',
                'bullist numlist outdent indent | link anchor image media table | blockquote hr charmap emoticons codesample insertdatetime | subscript superscript | removeformat | searchreplace visualblocks code preview fullscreen | help',
            ],
            block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Preformatted=pre',
            font_size_formats: '14px 16px 18px 20px 24px 28px 32px',
            style_formats: [
                { title: 'Lead paragraph', selector: 'p', classes: 'lead' },
                { title: 'Note box', block: 'div', classes: 'note', wrapper: true },
                { title: 'Button link', selector: 'a', classes: 'button' },
                { title: 'Two-column list', selector: 'ul', classes: 'columns-2' },
            ],
            color_map: [
                '0d3360', 'Navy', '138f84', 'Teal', '0f776e', 'Dark teal', '16232e', 'Ink',
                '55646e', 'Muted', 'dc2626', 'Red', 'd97706', 'Amber', 'ffffff', 'White',
            ],
            quickbars_selection_toolbar: 'bold italic underline | quicklink h2 h3 blockquote',
            quickbars_insert_toolbar: 'quickimage quicktable hr',
            link_assume_external_targets: true,
            link_target_list: [{ title: 'Same tab', value: '' }, { title: 'New tab', value: '_blank' }],
            image_caption: true,
            image_advtab: true,
            image_title: true,
            automatic_uploads: true,
            paste_data_images: true,
            file_picker_types: 'image',
            images_upload_handler: (blobInfo, progress) => this.upload(uploadUrl, csrf, blobInfo, progress),
            media_live_embeds: true,
            table_default_attributes: {},
            table_default_styles: { width: '100%' },
            autosave_prefix: `nkfs-editor-${draftKey}-`,
            autosave_ask_before_unload: true,
            autosave_retention: '1440m',
            relative_urls: false,
            convert_urls: false,
            content_css: contentCss,
            body_class: 'service-content',
            content_style: 'body { padding: 1rem 1.25rem; background: #fff; }',
            setup: (editor) => {
                this.editor = editor;
                editor.on('init', () => editor.setContent(this.$wire.get(property) || ''));
                editor.on('change input undo redo', () => this.$wire.set(property, editor.getContent(), false));
            },
        });
    },

    destroy() {
        this.editor?.remove();
    },

    // Send an image to the admin upload endpoint and resolve with its public URL.
    upload(url, csrf, blobInfo, progress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.upload.onprogress = (e) => progress((e.loaded / e.total) * 100);
            xhr.onload = () => {
                const json = JSON.parse(xhr.responseText || '{}');
                if (xhr.status < 200 || xhr.status >= 300 || !json.location) {
                    reject({ message: json.message || `Upload failed (HTTP ${xhr.status})`, remove: true });
                    return;
                }
                resolve(json.location);
            };
            xhr.onerror = () => reject({ message: 'Upload failed: network error', remove: true });

            const data = new FormData();
            data.append('file', blobInfo.blob(), blobInfo.filename());
            xhr.send(data);
        });
    },
}));

Livewire.start();

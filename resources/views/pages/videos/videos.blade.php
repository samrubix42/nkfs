<div>
    <x-page-hero eyebrow="Knowledge &amp; workshop" title="Videos" crumb="Videos">
        Short, practical explainers on investing, insurance and banking from our YouTube channel.
    </x-page-hero>

    {{-- Videos --}}
    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <div class="reveal grid items-center gap-8 overflow-hidden rounded-[32px] border border-line bg-white lg:grid-cols-2">
                <div class="p-7 sm:p-12">
                    <span class="kicker">Videos</span>
                    <h2 class="mt-3 t-h2 font-bold text-navy-900">Watch our explainer videos</h2>
                    <p class="mt-4 t-lead text-muted">Short, practical sessions on investing, insurance and banking, in plain language.</p>
                    <a href="{{ config('site.social.youtube') }}" target="_blank" rel="noopener" class="btn-dark mt-8"><x-ri name="si-youtube" class="size-5" /> Visit our YouTube channel</a>
                </div>
                <a href="{{ config('site.social.youtube') }}" target="_blank" rel="noopener" class="group relative block h-full min-h-64">
                    <img src="{{ asset('images/advisor.webp') }}" alt="" width="1200" height="720" loading="lazy" class="absolute inset-0 size-full object-cover">
                    <span class="absolute inset-0 bg-navy-950/35 transition-colors group-hover:bg-navy-950/25"></span>
                    <span class="absolute top-1/2 left-1/2 grid size-20 -translate-1/2 place-items-center rounded-full bg-white text-navy-900 transition-transform group-hover:scale-105"><x-ri name="ri-play-fill" class="size-8" /></span>
                </a>
            </div>
        </div>
    </section>


    @include('partials.knowledge-nav', ['current' => 'videos'])

    <x-cta />
</div>

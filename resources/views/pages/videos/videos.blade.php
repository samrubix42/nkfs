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

    {{-- YouTube videos (managed in Admin → Videos) --}}
    @if ($videos->isNotEmpty())
        <section class="pb-14 sm:pb-20 lg:pb-24">
            <div class="container-x">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($videos as $video)
                        <article wire:key="video-{{ $video->id }}" class="reveal overflow-hidden rounded-[24px] border border-line bg-white" x-data="{ playing: false }">
                            <div class="relative aspect-video bg-navy-950">
                                <template x-if="playing">
                                    <iframe :src="@js($video->embed_url.'?autoplay=1&rel=0')" title="{{ $video->title }}" class="absolute inset-0 size-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </template>
                                <button type="button" x-show="! playing" x-on:click="playing = true" class="group absolute inset-0 block" aria-label="Play {{ $video->title }}">
                                    <img src="{{ $video->thumbnail_url }}" alt="" width="480" height="360" loading="lazy" class="absolute inset-0 size-full object-cover">
                                    <span class="absolute inset-0 bg-navy-950/25 transition-colors group-hover:bg-navy-950/10"></span>
                                    <span class="absolute top-1/2 left-1/2 grid size-16 -translate-1/2 place-items-center rounded-full bg-white text-navy-900 transition-transform group-hover:scale-105"><x-ri name="ri-play-fill" class="size-7" /></span>
                                </button>
                            </div>
                            <h3 class="p-5 font-display text-[1.05rem] leading-snug font-semibold text-navy-900">{{ $video->title }}</h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.knowledge-nav', ['current' => 'videos'])

    <x-cta />
</div>

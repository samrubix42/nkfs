@php $articles = config('site.articles'); $featured = array_shift($articles); @endphp
<div>
    <x-page-hero eyebrow="Knowledge &amp; workshop" title="Knowledge Centre" crumb="Knowledge Centre">
        Your trusted hub for financial insights, research articles and expert guidance curated by {{ config('site.name') }}.
    </x-page-hero>

    {{-- Articles --}}
    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Articles" title="Read, learn, decide better" />

            <div class="mt-12 grid gap-5 lg:grid-cols-12">
                <a href="{{ $featured['url'] }}" target="_blank" rel="noopener" class="reveal group panel grid overflow-hidden lg:col-span-12 lg:grid-cols-2">
                    <div class="overflow-hidden"><img src="{{ asset('images/services/'.$featured['image'].'.webp') }}" alt="" width="800" height="600" class="aspect-[16/10] size-full object-cover transition-transform duration-500 group-hover:scale-[1.03] lg:aspect-auto"></div>
                    <div class="flex flex-col justify-center p-7 sm:p-10">
                        <span class="kicker">Featured &middot; {{ $featured['tag'] }}</span>
                        <h2 class="mt-3 text-[1.75rem] leading-tight font-bold text-navy-900 group-hover:text-teal-600">{{ $featured['title'] }}</h2>
                        <p class="mt-4 leading-relaxed text-muted">{{ $featured['text'] }}</p>
                        <span class="link-arrow mt-6">Read article <x-ri name="lucide-arrow-up-right" class="size-4" /></span>
                    </div>
                </a>

                @foreach ($articles as $article)
                    <a href="{{ $article['url'] }}" target="_blank" rel="noopener" class="reveal service-card group sm:col-span-1 lg:col-span-3">
                        <div class="overflow-hidden rounded-[16px]"><img src="{{ asset('images/services/'.$article['image'].'.webp') }}" alt="" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"></div>
                        <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                            <span class="font-mono text-xs font-medium tracking-[0.08em] text-teal-600 uppercase">{{ $article['tag'] }}</span>
                            <h3 class="mt-2 t-h3 font-semibold text-navy-900 group-hover:text-teal-600">{{ $article['title'] }}</h3>
                            <p class="mt-2 flex-1 text-[0.95rem] leading-relaxed text-muted">{{ $article['text'] }}</p>
                            <span class="link-arrow mt-5">Read more <x-ri name="lucide-arrow-up-right" class="size-4" /></span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="reveal mt-5 flex flex-col items-start justify-between gap-6 rounded-[var(--radius-card)] bg-navy-900 p-7 text-white sm:flex-row sm:items-center sm:p-10">
                <div class="flex items-center gap-5">
                    <span class="grid size-12 shrink-0 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-scroll-text" class="size-6" /></span>
                    <div>
                        <h2 class="text-[1.4rem] font-bold">Download financial resources</h2>
                        <p class="mt-1 text-white/70">Checklists, guides and planning sheets you can use today.</p>
                    </div>
                </div>
                <a href="{{ config('site.resources_url') }}" target="_blank" rel="noopener" class="btn-primary shrink-0">Explore Resources <x-ri name="lucide-arrow-up-right" class="size-4" /></a>
            </div>
        </div>
    </section>

    @include('partials.knowledge-nav', ['current' => 'knowledge'])

    <x-cta />
</div>

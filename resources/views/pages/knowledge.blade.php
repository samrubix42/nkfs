<div>
    <x-page-hero eyebrow="Knowledge &amp; workshop" title="Knowledge Centre" crumb="Knowledge Centre">
        Financial insights, research articles and practical guidance curated by {{ config('site.name') }}.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <ul class="grid gap-4 md:grid-cols-2">
                @foreach (config('site.articles') as $article)
                    <li class="reveal">
                        <a href="{{ $article['url'] }}" target="_blank" rel="noopener" class="tile group flex h-full flex-col gap-3">
                            <span class="text-sm font-semibold tracking-wide text-teal-600 uppercase font-mono">{{ $article['tag'] }}</span>
                            <h2 class="flex-1 t-h3 font-semibold text-navy-900 group-hover:text-teal-600">{{ $article['title'] }}</h2>
                            <span class="link-arrow">Read <x-ri name="lucide-arrow-up-right" class="size-4" /></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="reveal mt-16 flex flex-col items-start justify-between gap-6 rounded-[var(--radius-card)] bg-paper p-8 sm:flex-row sm:items-center sm:p-10">
                <div>
                    <h2 class="text-[1.5rem] font-bold text-navy-900">Watch our explainer videos</h2>
                    <p class="mt-2 text-muted">Short, practical sessions on investing, insurance and banking.</p>
                </div>
                <a href="{{ config('site.social.youtube') }}" target="_blank" rel="noopener" class="btn-dark"><x-ri name="si-youtube" class="size-5" /> Visit YouTube</a>
            </div>
        </div>
    </section>

    <x-cta />
</div>

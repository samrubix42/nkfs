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

    {{-- News & workshops --}}
    <section id="news" class="scroll-mt-24 bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="News &amp; workshops" title="Stay ahead of what changes your money">
                    We run awareness workshops for employees, business owners and communities on investing, insurance and banking rights. Follow our channels for announcements and market updates.
                </x-section-heading>
                <div class="reveal mt-8 flex flex-wrap gap-3">
                    <a href="{{ config('site.social.whatsapp') }}" target="_blank" rel="noopener" class="btn-primary"><x-ri name="si-whatsapp" class="size-4" /> Follow on WhatsApp</a>
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-outline">Request a workshop</a>
                </div>
            </div>
            <ul class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                @foreach ([
                    ['lucide-building-2', 'Corporate workshops', 'Sessions for employees on tax planning, insurance and building wealth through SIPs.'],
                    ['lucide-factory', 'MSME banking clinics', 'Practical guidance for business owners on working capital, charges and grievances.'],
                    ['lucide-shield-check', 'Insurance awareness', 'Understanding your policy, claims process and your rights with IRDAI.'],
                    ['lucide-landmark', 'Banking rights', 'How to read your loan agreement and escalate issues through the RBI Ombudsman.'],
                ] as [$icon, $title, $text])
                    <li class="reveal tile bg-white">
                        <span class="icon-box"><x-ri :name="$icon" class="size-6" /></span>
                        <h3 class="mt-5 t-h3 font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Videos --}}
    <section id="videos" class="scroll-mt-24 py-14 sm:py-20 lg:py-24">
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

    <x-cta />
</div>

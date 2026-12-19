<div>
    {{-- Hero --}}
    <section class="pt-6 sm:pt-8">
        <div class="container-x">
            <div class="grid overflow-hidden rounded-[32px] bg-paper lg:grid-cols-12">
                <div class="px-6 py-12 sm:px-12 sm:py-16 lg:col-span-7">
                    <nav class="flex flex-wrap items-center gap-2 text-sm text-muted" aria-label="Breadcrumb">
                        <a href="{{ page_url('home') }}" wire:navigate class="hover:text-navy-900 hover:underline">Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ page_url($group) }}" wire:navigate class="hover:text-navy-900 hover:underline">{{ $groupLabel }}</a>
                        <span aria-hidden="true">/</span>
                        <span class="text-navy-900">{{ $service['title'] }}</span>
                    </nav>
                    <span class="kicker mt-8">{{ $groupLabel }}</span>
                    <h1 class="mt-3 t-h1 font-bold text-navy-900">{{ $page['headline'] }}</h1>
                    <p class="mt-5 max-w-2xl t-lead text-muted">{{ $page['intro'] }}</p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a>
                        <a href="tel:{{ config('site.contact.phone_raw') }}" class="btn-outline"><x-ri name="lucide-phone" class="size-4" /> {{ config('site.contact.phone') }}</a>
                    </div>
                </div>
                <div class="relative min-h-64 lg:col-span-5">
                    <img src="{{ asset('images/services/'.$service['slug'].'.webp') }}" alt="" width="800" height="600" class="absolute inset-0 size-full object-cover">
                    @if (! empty($page['points']))
                        <div class="relative flex h-full items-end p-4 sm:p-6">
                            <div class="w-full rounded-[20px] bg-white p-5 shadow-[var(--shadow-soft)] sm:p-6">
                                <p class="kicker">At a glance</p>
                                <ul class="mt-4 space-y-2.5">
                                    @foreach ($page['points'] as $point)
                                        <li class="flex items-start gap-3 text-[0.95rem] text-navy-900"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-[6px] bg-teal-50 text-teal-600"><x-ri name="lucide-check" class="size-3.5" /></span>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Long-form copy --}}
    @if (! empty($page['body']))
        <section class="pt-14 sm:pt-20 lg:pt-24">
            <div class="container-x grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-section-heading eyebrow="Overview" :title="$page['body_title'] ?? 'Overview'" />
                </div>
                <div class="reveal space-y-5 text-[1.05rem] leading-relaxed text-muted lg:col-span-7 lg:col-start-6">
                    @foreach ($page['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Feature blocks --}}
    @if (! empty($page['blocks']))
        <section class="pt-14 sm:pt-20 lg:pt-24">
            <div class="container-x">
                <x-section-heading eyebrow="{{ $service['title'] }}" :title="$page['blocks_title']" />
                <div @class([
                    'mt-12 grid gap-5 sm:grid-cols-2',
                    'lg:grid-cols-2' => count($page['blocks']) === 2,
                    'lg:grid-cols-3' => count($page['blocks']) === 3,
                    'lg:grid-cols-4' => count($page['blocks']) >= 4,
                ])>
                    @foreach ($page['blocks'] as [$icon, $title, $text])
                        <div class="reveal tile">
                            <span class="icon-box"><x-ri :name="$icon" class="size-6" /></span>
                            <h3 class="mt-6 t-h3 font-semibold text-navy-900">{{ $title }}</h3>
                            <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Process --}}
    @if (! empty($page['process']))
        <section class="mt-14 bg-paper py-14 sm:mt-20 sm:py-20 lg:mt-24 lg:py-24">
            <div class="container-x">
                <x-section-heading eyebrow="How it works" :title="$page['process_title']" />
                <ol @class([
                    'mt-12 grid gap-5 sm:grid-cols-2',
                    'lg:grid-cols-3' => count($page['process']) === 3,
                    'lg:grid-cols-4' => count($page['process']) === 4,
                    'lg:grid-cols-5' => count($page['process']) >= 5,
                ])>
                    @foreach ($page['process'] as [$title, $text])
                        <li class="reveal relative rounded-[var(--radius-card)] border border-line bg-white p-7">
                            <span class="font-mono text-sm font-medium text-teal-600">Step {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-4 t-h3 font-semibold text-navy-900">{{ $title }}</h3>
                            <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Why / secondary grid + checklist --}}
    @if (! empty($page['why']) || ! empty($page['list']))
        <section class="py-14 sm:py-20 lg:py-24">
            <div class="container-x grid gap-10 lg:grid-cols-12">
                @if (! empty($page['why']))
                    <div @class(['lg:col-span-7' => ! empty($page['list']), 'lg:col-span-12' => empty($page['list'])])>
                        <x-section-heading eyebrow="Our edge" :title="$page['why_title']" />
                        <div class="mt-10 grid gap-x-8 gap-y-8 sm:grid-cols-2">
                            @foreach ($page['why'] as [$icon, $title, $text])
                                <div class="reveal border-t border-line pt-6">
                                    <x-ri :name="$icon" class="size-6 text-teal-600" />
                                    <h3 class="mt-4 t-h3 font-semibold text-navy-900">{{ $title }}</h3>
                                    <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $text }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($page['list']))
                    <div @class(['reveal self-start rounded-[var(--radius-card)] bg-navy-900 p-7 text-white sm:p-10', 'lg:col-span-5' => ! empty($page['why']), 'lg:col-span-8' => empty($page['why'])])>
                        <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-shield-check" class="size-6" /></span>
                        <h2 class="mt-6 text-[1.6rem] leading-tight font-bold">{{ $page['list_title'] }}</h2>
                        <ul class="mt-6 space-y-3.5">
                            @foreach ($page['list'] as $item)
                                <li class="flex items-start gap-3 text-[0.95rem] text-white/85"><x-ri name="lucide-check" class="mt-0.5 size-5 shrink-0 text-teal-400" />{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- CTA --}}
    @isset($page['cta'])
        @php [$ctaTitle, $ctaText, $ctaButton] = $page['cta']; @endphp
        <section @class(['pb-14 sm:pb-20 lg:pb-24', 'pt-14 sm:pt-20 lg:pt-24' => empty($page['why']) && empty($page['list'])])>
            <div class="container-x">
                <div class="grid items-center gap-8 rounded-[32px] bg-teal-500 px-6 py-12 text-white sm:px-12 sm:py-14 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <h2 class="t-h2 font-bold">{{ $ctaTitle }}</h2>
                        <p class="mt-3 t-lead text-white/85">{{ $ctaText }}</p>
                    </div>
                    <div class="flex lg:col-span-4 lg:justify-end">
                        <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-light">{{ $ctaButton }} <x-ri name="lucide-arrow-right" class="size-4" /></a>
                    </div>
                </div>
            </div>
        </section>
    @endisset

    {{-- Related --}}
    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading eyebrow="Explore more" title="Related services" />
                <a href="{{ page_url($group) }}" wire:navigate class="btn-outline shrink-0">All {{ strtolower($groupLabel) }} <x-ri name="lucide-arrow-right" class="size-4" /></a>
            </div>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <li class="reveal">
                        <a href="{{ service_url($item['slug']) }}" wire:navigate class="service-card group">
                            <div class="overflow-hidden rounded-[16px]">
                                <img src="{{ asset('images/services/'.$item['slug'].'.webp') }}" alt="" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                            </div>
                            <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                                <h3 class="t-h3 font-semibold text-navy-900">{{ $item['title'] }}</h3>
                                <p class="mt-2 flex-1 text-[0.95rem] leading-relaxed text-muted">{{ $item['text'] }}</p>
                                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600">Learn more <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</div>

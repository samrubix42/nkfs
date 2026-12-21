<div>
    {{-- Hero --}}
    <section class="pt-6 sm:pt-8">
        <div class="container-x">
            <div class="grid overflow-hidden rounded-[32px] bg-paper lg:grid-cols-12">
                <div class="px-6 py-12 sm:px-12 sm:py-16 lg:col-span-7">
                    <nav class="flex flex-wrap items-center gap-2 text-sm text-muted" aria-label="Breadcrumb">
                        <a href="{{ page_url('home') }}" wire:navigate class="hover:text-navy-900 hover:underline">Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ page_url($groupRoute) }}" wire:navigate class="hover:text-navy-900 hover:underline">{{ $groupLabel }}</a>
                        <span aria-hidden="true">/</span>
                        <span class="text-navy-900">{{ $service->title }}</span>
                    </nav>
                    <span class="kicker mt-8">{{ $groupLabel }}</span>
                    <h1 class="mt-3 t-h1 font-bold text-navy-900">{{ $service->title }}</h1>
                    @if ($service->excerpt)
                        <p class="mt-5 max-w-2xl t-lead text-muted">{{ $service->excerpt }}</p>
                    @endif
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a>
                        <a href="tel:{{ config('site.contact.phone_raw') }}" class="btn-outline"><x-ri name="lucide-phone" class="size-4" /> {{ config('site.contact.phone') }}</a>
                    </div>
                </div>
                <div class="relative min-h-64 lg:col-span-5">
                    <x-service-image :service="$service" class="absolute inset-0 size-full object-cover" />
                </div>
            </div>
        </div>
    </section>

    {{-- Content (HTML managed from the admin panel) --}}
    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-10 lg:grid-cols-12">
            <article class="service-content lg:col-span-8">
                {!! $service->content !!}
            </article>

            <aside class="self-start lg:sticky lg:top-28 lg:col-span-4">
                <div class="rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                    <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri :name="$service->icon ?: 'lucide-briefcase-business'" class="size-6" /></span>
                    <h2 class="mt-6 t-h3 font-semibold">Talk to an expert</h2>
                    <p class="mt-2 text-[0.95rem] leading-relaxed text-white/70">Book a free one-hour consultation about {{ $service->title }}.</p>
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary mt-6 w-full">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a>
                </div>
            </aside>
        </div>
    </section>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="bg-paper py-14 sm:py-20 lg:py-24">
            <div class="container-x">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <x-section-heading eyebrow="Explore more" title="Related services" />
                    <a href="{{ page_url($groupRoute) }}" wire:navigate class="btn-outline shrink-0">All {{ strtolower($groupLabel) }} <x-ri name="lucide-arrow-right" class="size-4" /></a>
                </div>
                <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li class="reveal">
                            <a href="{{ $item->url() }}" wire:navigate class="service-card group">
                                <div class="overflow-hidden rounded-[16px]">
                                    <x-service-image :service="$item" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]" />
                                </div>
                                <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                                    <h3 class="t-h3 font-semibold text-navy-900">{{ $item->title }}</h3>
                                    <p class="mt-2 flex-1 text-[0.95rem] leading-relaxed text-muted">{{ $item->excerpt }}</p>
                                    <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600">Learn more <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <x-cta />
</div>

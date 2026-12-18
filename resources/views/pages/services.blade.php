<div>
    <x-page-hero eyebrow="Core services" title="Banking, insurance &amp; transaction solutions" crumb="Core Services">
        Optimising costs and resolving grievances for your business, with the experience of a veteran banker on your side.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <ol class="grid gap-4">
                @foreach (config('site.core_services') as $service)
                    <li id="{{ $service['slug'] }}" class="reveal tile grid scroll-mt-28 gap-4 md:grid-cols-12 md:items-center md:gap-8">
                        <span class="font-display text-sm font-semibold text-teal-600 md:col-span-1">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="flex items-center gap-4 md:col-span-4">
                            <span class="icon-box shrink-0"><x-ri :name="$service['icon']" class="size-6" /></span>
                            <h2 class="t-h3 font-semibold text-navy-900">{{ $service['title'] }}</h2>
                        </div>
                        <p class="leading-relaxed text-muted md:col-span-5">{{ $service['text'] }}</p>
                        <a href="{{ page_url('contact') }}" class="link-arrow md:col-span-2 md:justify-end">Enquire <x-ri name="lucide-arrow-right" class="size-4" /></a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-8 lg:grid-cols-2">
            <div class="reveal panel p-8 sm:p-10">
                <span class="kicker">Service 01</span>
                <h2 class="mt-3 text-[1.75rem] leading-tight font-bold text-navy-900">Banking cost optimisation for working capital</h2>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach (['Transaction fee reduction', 'Optimised lending rates', 'Treasury & cash-flow management', 'Digital banking solutions'] as $item)
                        <li class="flex items-center gap-3 text-[0.95rem] font-semibold text-navy-900"><x-ri name="lucide-check" class="size-5 text-teal-600" />{{ $item }}</li>
                    @endforeach
                </ul>
                <dl class="mt-8 grid grid-cols-3 divide-x divide-line border-t border-line pt-6">
                    @foreach (['Increased profitability', 'Enhanced liquidity', 'Better financial control'] as $benefit)
                        <div class="px-3 first:pl-0"><dt class="font-display text-2xl font-bold text-teal-600">0{{ $loop->iteration }}</dt><dd class="mt-1 text-sm font-semibold text-navy-900">{{ $benefit }}</dd></div>
                    @endforeach
                </dl>
            </div>
            <div class="reveal rounded-[var(--radius-card)] bg-navy-900 p-8 text-white sm:p-10">
                <span class="kicker text-teal-400">Service 02</span>
                <h2 class="mt-3 text-[1.75rem] leading-tight font-bold">Banking grievance management with RBI &amp; IRDA</h2>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach (['RBI grievance management', 'IRDA grievance management', 'Expert representation & follow-up', 'Timely resolution'] as $item)
                        <li class="flex items-center gap-3 text-[0.95rem] font-semibold"><x-ri name="lucide-check" class="size-5 text-teal-400" />{{ $item }}</li>
                    @endforeach
                </ul>
                <dl class="mt-8 grid grid-cols-3 divide-x divide-white/15 border-t border-white/15 pt-6">
                    @foreach (['Compliance assurance', 'Expert advocacy', 'Stress-free process'] as $benefit)
                        <div class="px-3 first:pl-0"><dt><x-ri name="lucide-shield-check" class="size-6 text-teal-400" /></dt><dd class="mt-2 text-sm font-semibold">{{ $benefit }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <x-cta />
</div>

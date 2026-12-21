<div>
    <x-page-hero eyebrow="Core services" title="Banking, insurance &amp; transaction solutions" crumb="Core Services">
        Optimising costs and resolving grievances for your business, with the experience of a veteran banker on your side.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="What we offer" :title="ucfirst(\Illuminate\Support\Number::spell(site_services('core')->count())).' ways we help you bank, borrow, invest and protect'">
                Choose a service to see how it works, what it covers and how we can help.
            </x-section-heading>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (site_services('core') as $service)
                    <li class="reveal">
                        <a href="{{ $service->url() }}" wire:navigate class="service-card group">
                            <div class="relative overflow-hidden rounded-[16px]">
                                <x-service-image :service="$service" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]" />
                                <span class="absolute top-3 left-3 grid size-11 place-items-center rounded-[12px] bg-white text-teal-600"><x-ri :name="$service->icon ?: 'lucide-briefcase-business'" class="size-5" /></span>
                            </div>
                            <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                                <h2 class="t-h3 font-semibold text-navy-900">{{ $service->title }}</h2>
                                <p class="mt-2 flex-1 text-[0.95rem] leading-relaxed text-muted">{{ $service->excerpt }}</p>
                                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600">Learn more <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                            </div>
                        </a>
                    </li>
                @endforeach
                <li class="reveal">
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="group flex h-full flex-col justify-between rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                        <div>
                            <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-phone" class="size-6" /></span>
                            <h2 class="mt-6 t-h3 font-semibold">Not sure which service fits?</h2>
                            <p class="mt-2 text-[0.95rem] leading-relaxed text-white/70">Book a free one-hour consultation and we will point you to the right solution.</p>
                        </div>
                        <span class="btn-primary mt-8 self-start">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="For businesses" title="Optimising costs &amp; resolving grievances" />
            <div class="mt-12 grid gap-8 lg:grid-cols-2">
            <div class="reveal panel p-8 sm:p-10">
                <span class="kicker">Service 01</span>
                <h2 class="mt-3 text-[1.75rem] leading-tight font-bold text-navy-900">Banking cost optimisation for working capital</h2>
                <p class="mt-4 leading-relaxed text-muted">We review what your business pays in transaction fees, interest and other charges, then negotiate and restructure to cut costs: fund transfer and forex charges, loan terms, short-term liquidity and digital banking tools.</p>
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
                <p class="mt-4 leading-relaxed text-white/75">From filing RBI complaints to insurance claim and policy disputes, we represent your business before banks, insurers and regulators, and follow up until the matter is resolved.</p>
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
        </div>
    </section>

    <x-cta />
</div>

<div>
    {{-- Hero --}}
    <section class="border-b border-line">
        <div class="container-x grid items-center gap-12 py-14 lg:grid-cols-12 lg:gap-16 lg:py-20">
            <div class="lg:col-span-7">
                <span class="kicker reveal">AMFI Registered MFD &middot; ARN-280175</span>
                <h1 class="reveal mt-5 t-h1 font-bold text-navy-900">
                    Invest smart, consult right, <span class="text-teal-500">succeed with confidence.</span>
                </h1>
                <p class="reveal mt-6 max-w-xl t-lead text-muted">
                    Wealth management, insurance, loans and business banking solutions from a team with {{ config('site.experience_years') }}+ years of real-world banking experience in Kolkata.
                </p>
                <div class="reveal mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a>
                    <a href="{{ page_enabled('services') ? page_url('services') : '#our-services' }}" class="btn-outline">Explore Services</a>
                </div>
                <dl class="reveal mt-12 grid max-w-xl grid-cols-3 divide-x divide-line border-y border-line">
                    @foreach ([
                        ['lucide-award', config('site.experience_years').'+', 'Years of experience'],
                        ['lucide-users', config('site.clients').'+', 'Satisfied clients'],
                        ['lucide-layers', count(config('site.core_services')) + count(config('site.consultancy_services')), 'Services offered'],
                    ] as [$icon, $value, $label])
                        <div @class(['flex flex-col-reverse py-5', 'pr-3 sm:pr-6' => $loop->first, 'px-3 sm:px-6' => ! $loop->first])>
                            <dt class="mt-1 text-xs leading-snug text-muted sm:text-sm">{{ $label }}</dt>
                            <dd class="font-display text-[1.65rem] leading-none font-bold text-navy-900 sm:text-[2.2rem]">{{ $value }}</dd>
                            <x-ri :name="$icon" class="mb-3 size-5 text-teal-600 sm:size-6" />
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Hero card slider --}}
            <div x-data="slider(5000)" x-on:mouseenter="stop()" x-on:mouseleave="start()" x-on:focusin="stop()" x-on:focusout="start()" x-on:pointerdown="stop()" x-on:visibilitychange.document="document.hidden ? stop() : start()" class="reveal min-w-0 lg:col-span-5" aria-roledescription="carousel" aria-label="Highlights">
                <div x-ref="track" x-on:scroll.passive="sync()" class="relative flex snap-x snap-mandatory gap-6 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @php $slide = 'relative flex h-[420px] w-full shrink-0 snap-start snap-always flex-col overflow-hidden rounded-[24px] sm:h-[460px]'; @endphp

                    <a href="{{ page_url('contact') }}" class="{{ $slide }} group justify-end" aria-roledescription="slide" aria-label="1 of 5">
                        <img src="{{ asset('images/advisor.webp') }}" alt="" width="1200" height="720" class="absolute inset-0 size-full object-cover object-[45%_20%]">
                        <div class="relative m-3 rounded-[18px] bg-navy-900 p-5 text-white">
                            <span class="kicker text-teal-400">Free consultation</span>
                            <p class="mt-2 font-display t-h3 font-semibold">One hour with an ex-banker, on us.</p>
                            <span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-400">Book a slot <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </div>
                    </a>

                    <a href="{{ page_url('services') }}" class="{{ $slide }} group justify-between bg-navy-900 p-7 text-white" aria-roledescription="slide" aria-label="2 of 5">
                        <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-building-2" class="size-6" /></span>
                        <div>
                            <span class="kicker text-teal-400">Business financial solutions</span>
                            <p class="mt-3 font-display text-[1.5rem] leading-tight font-semibold">Banking, investment &amp; insurance samadhan</p>
                            <ul class="mt-5 space-y-2 text-[0.95rem] text-white/80">
                                @foreach (['Working capital & business loans', 'Banking cost optimisation', 'All types of business insurance'] as $item)
                                    <li class="flex items-center gap-2.5"><x-ri name="lucide-check" class="size-4 text-teal-400" />{{ $item }}</li>
                                @endforeach
                            </ul>
                            <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-400">Explore services <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </div>
                    </a>

                    <a href="{{ page_url('about') }}" class="{{ $slide }} group justify-end" aria-roledescription="slide" aria-label="3 of 5">
                        <img src="{{ asset('images/team.webp') }}" alt="" width="640" height="800" loading="lazy" class="absolute inset-0 size-full object-cover object-[50%_20%]">
                        <div class="relative m-3 rounded-[18px] bg-white p-5">
                            <p class="font-display t-stat font-bold text-navy-900">{{ config('site.experience_years') }}+ <span class="text-lg font-semibold text-muted">years</span></p>
                            <p class="mt-1 text-[0.95rem] text-muted">AMFI registered MFD (ARN-280175) and IRDA registered financial consultant.</p>
                        </div>
                    </a>

                    <a href="#sip-calculator" class="{{ $slide }} group justify-between bg-teal-500 p-7 text-white" aria-roledescription="slide" aria-label="4 of 5">
                        <span class="grid size-12 place-items-center rounded-[14px] bg-white text-teal-600"><x-ri name="lucide-chart-line" class="size-6" /></span>
                        <div>
                            <span class="kicker text-white/80">Mutual funds</span>
                            <p class="mt-3 font-display text-[1.5rem] leading-tight font-semibold">Start a SIP from <span class="whitespace-nowrap">&#8377;500</span> a month</p>
                            <p class="mt-3 text-[0.95rem] text-white/85">&#8377;10,000 a month for 10 years at 12% could grow to about &#8377;23 lakh.</p>
                            <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold">Try the SIP calculator <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </div>
                    </a>

                    <a href="{{ page_url('services', 'banking-gyan-samadhan') }}" class="{{ $slide }} group justify-between border border-line bg-paper p-7" aria-roledescription="slide" aria-label="5 of 5">
                        <span class="icon-box bg-white"><x-ri name="lucide-scale" class="size-6" /></span>
                        <div>
                            <span class="kicker">Banking gyan &amp; samadhan</span>
                            <p class="mt-3 font-display text-[1.5rem] leading-tight font-semibold text-navy-900">Stuck with a bank or insurer? We take it to RBI &amp; IRDA.</p>
                            <p class="mt-3 text-[0.95rem] text-muted">Expert representation and follow-up until your grievance is resolved.</p>
                            <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600">How it works <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </div>
                    </a>
                </div>

                <div class="mt-5 flex items-center gap-5">
                    <div class="flex flex-1 gap-1.5">
                        @for ($i = 0; $i < 5; $i++)
                            <button type="button" x-on:click="go({{ $i }})" :class="index === {{ $i }} ? 'bg-teal-500' : 'bg-line'" :aria-current="index === {{ $i }}" aria-label="Go to slide {{ $i + 1 }}" class="h-6 flex-1 rounded-[2px] bg-line bg-clip-content py-2.5 transition-colors"></button>
                        @endfor
                    </div>
                    <div class="flex gap-2">
                        <button type="button" x-on:click="prev()" aria-label="Previous slide" class="grid size-10 place-items-center rounded-[12px] border border-line text-navy-900 transition-colors hover:border-navy-900"><x-ri name="lucide-arrow-left" class="size-4" /></button>
                        <button type="button" x-on:click="next()" aria-label="Next slide" class="grid size-10 place-items-center rounded-[12px] bg-navy-900 text-white transition-colors hover:bg-navy-950"><x-ri name="lucide-arrow-right" class="size-4" /></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Registrations --}}
    <section class="pt-10">
        <div class="container-x">
            <div class="grid gap-4 rounded-[var(--radius-card)] bg-navy-900 p-4 text-white sm:grid-cols-3 sm:p-5">
                @foreach (config('site.registrations') as $registration)
                    <div class="flex items-center gap-3 rounded-[16px] bg-navy-800 px-5 py-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-[12px] bg-teal-500 text-white"><x-ri name="lucide-shield-check" class="size-5" /></span>
                        <span class="text-[0.95rem] font-semibold">{{ $registration }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Wealth management + business financial solutions --}}
    <section class="pt-14 sm:pt-20 lg:pt-24">
        <div class="container-x">
            <x-section-heading eyebrow="How we help" title="For you, and for your business" />

            <div class="mt-12 grid gap-5 lg:grid-cols-2">
                <article class="reveal panel flex flex-col overflow-hidden">
                    <img src="{{ asset('images/wealth.webp') }}" alt="Advisors reviewing portfolio charts with a client" width="888" height="519" loading="lazy" class="aspect-[16/8] w-full object-cover object-[50%_30%]">
                    <div class="flex flex-1 flex-col p-7 sm:p-9">
                        <span class="kicker">Wealth management</span>
                        <h3 class="mt-3 text-[1.75rem] leading-tight font-bold text-navy-900">Empowering Your Financial Future</h3>
                        <p class="mt-4 flex-1 text-base leading-relaxed text-muted">At NKFS India, we provide tailored wealth management services, helping both individuals and institutions navigate investments with expert guidance and innovative tools for confident decision-making.</p>
                        <div class="mt-7"><a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a></div>
                    </div>
                </article>

                <article class="reveal flex flex-col rounded-[var(--radius-card)] bg-navy-900 p-7 text-white sm:p-9">
                    <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-building-2" class="size-6" /></span>
                    <span class="kicker mt-8 text-teal-400">For business owners</span>
                    <h3 class="mt-3 text-[1.75rem] leading-tight font-bold">Business Financial Solutions</h3>
                    <p class="mt-4 text-base leading-relaxed text-white/75">As a business owner, your financial health is crucial for long-term success. We offer a wide range of services, from cash flow management and business loans to financial forecasting and tax planning, with all types of insurance as protection tools tailored to the specific needs of your business.</p>
                    <ul class="mt-7 grid flex-1 content-start gap-3 sm:grid-cols-2">
                        @foreach ([['lucide-wallet', 'Cash flow management'], ['lucide-landmark', 'Business loans'], ['lucide-chart-line', 'Financial forecasting'], ['lucide-scroll-text', 'Tax planning'], ['lucide-umbrella', 'All types of insurance'], ['lucide-shield-check', 'Tailored protection']] as [$icon, $item])
                            <li class="flex items-center gap-3 rounded-[14px] bg-navy-800 px-4 py-3 text-[0.95rem] font-semibold"><x-ri :name="$icon" class="size-5 shrink-0 text-teal-400" />{{ $item }}</li>
                        @endforeach
                    </ul>
                    <div class="mt-8"><a href="{{ page_url('services', 'business-working-capital') }}" class="btn-primary">Explore Business Solutions <x-ri name="lucide-arrow-right" class="size-4" /></a></div>
                </article>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="our-services" class="scroll-mt-24 bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading eyebrow="Our services" title="Banking, investment &amp; insurance samadhan">
                    Business banking, government funding consultancy and wealth management, under one roof.
                </x-section-heading>
                @if (page_enabled('services'))
                    <a href="{{ page_url('services') }}" wire:navigate class="btn-outline shrink-0">View all services <x-ri name="lucide-arrow-right" class="size-4" /></a>
                @endif
            </div>

            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('site.core_services') as $service)
                    <li class="reveal">
                        <a href="{{ page_url('services', $service['slug']) }}" class="service-card group">
                            <div class="relative overflow-hidden rounded-[16px]">
                                <img src="{{ asset('images/services/'.$service['slug'].'.webp') }}" alt="" width="800" height="600" loading="lazy" class="aspect-[16/10] sm:aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                            </div>
                            <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                                <h3 class="t-h3 font-semibold text-navy-900">{{ $service['title'] }}</h3>
                                <p class="mt-2 flex-1 text-[0.95rem] leading-relaxed text-muted">{{ $service['text'] }}</p>
                                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600">Learn more <x-ri name="lucide-arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                            </div>
                        </a>
                    </li>
                @endforeach
                <li class="reveal">
                    <a href="{{ page_url('contact') }}" class="group flex h-full flex-col justify-between rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                        <div>
                            <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-phone" class="size-6" /></span>
                            <h3 class="mt-6 t-h3 font-semibold">Not sure where to start?</h3>
                            <p class="mt-2 text-[0.95rem] leading-relaxed text-white/70">Book a free one-hour consultation and we will point you to the right solution.</p>
                        </div>
                        <span class="btn-primary mt-8 self-start">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Consultancy (continuous auto-scroll) --}}
    <section class="overflow-hidden py-14 sm:py-20 lg:py-24">
        <div class="container-x flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <x-section-heading eyebrow="Consultancy services" title="Expert advice for every stage of growth">
                From MSME banking and SME IPO listing to retirement and estate planning.
            </x-section-heading>
            @if (page_enabled('consultancy'))
                <a href="{{ page_url('consultancy') }}" wire:navigate class="link-arrow shrink-0">View consultancy <x-ri name="lucide-arrow-right" class="size-4" /></a>
            @endif
        </div>

        <div class="marquee mt-12" aria-label="Consultancy services">
            <div class="marquee-track">
                @foreach ([false, true] as $copy)
                    <ul class="flex shrink-0 gap-5 pr-5" @if ($copy) aria-hidden="true" @endif>
                        @foreach (config('site.consultancy_services') as $service)
                            <li class="w-[270px] shrink-0 sm:w-[310px]">
                                <a href="{{ page_url('consultancy') }}" @if ($copy) tabindex="-1" @endif class="group block h-full rounded-[var(--radius-card)] border border-line bg-white p-2.5 transition-colors hover:border-teal-500/40">
                                    <div class="overflow-hidden rounded-[16px]">
                                        <img src="{{ asset('images/services/'.\Illuminate\Support\Str::slug($service['title']).'.webp') }}" alt="" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                                    </div>
                                    <div class="px-2 pt-4 pb-2">
                                        <h3 class="t-h3 font-semibold text-navy-900">{{ $service['title'] }}</h3>
                                        <p class="mt-1.5 text-[0.95rem] leading-relaxed text-muted">{{ $service['text'] }}</p>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why choose --}}
    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading eyebrow="Why choose NKFS" title="Don't let banking costs slow down your growth">
                    We optimise transactions, negotiate better lending terms and resolve grievances with RBI and IRDA.
                </x-section-heading>
                <a href="{{ page_url('contact') }}" class="btn-dark shrink-0">Get Started Today <x-ri name="lucide-arrow-right" class="size-4" /></a>
            </div>
            <div class="mt-12 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('site.features') as $feature)
                    <div class="reveal border-t border-line pt-6">
                        <x-ri :name="$feature['icon']" class="size-6 text-teal-600" />
                        <h3 class="mt-4 t-h3 font-semibold text-navy-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $feature['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SIP calculator --}}
    <section class="py-14 sm:py-20 lg:py-24" id="sip-calculator">
        <div class="container-x grid items-start gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="SIP Calculator" title="Calculate your risk <span class='text-teal-500'>through this</span> calculator">
                    Enter a monthly amount, an expected annual return and how long you plan to stay invested. See what your systematic investment plan could grow into.
                </x-section-heading>
                <ul class="reveal mt-8 space-y-3 text-[0.95rem] text-navy-900">
                    @foreach (['Start a SIP from as little as ₹500 a month', 'Compounding works best when you stay invested longer', 'We help you pick funds that match your goals and risk'] as $point)
                        <li class="flex items-start gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-[6px] bg-teal-50 text-teal-600"><x-ri name="lucide-check" class="size-3.5" /></span>{{ $point }}</li>
                    @endforeach
                </ul>
                <p class="reveal mt-8 flex items-start gap-2.5 rounded-[14px] bg-paper px-4 py-3 text-sm text-muted"><x-ri name="lucide-triangle-alert" class="mt-0.5 size-4 shrink-0 text-slate-brand" /> Illustrative only. Mutual fund investments are subject to market risks and returns are not guaranteed.</p>
            </div>

            <div x-data="sip({ amount: 5000, rate: 12, years: 10 })" class="reveal panel-raised overflow-hidden lg:col-span-7">
                <div class="grid gap-7 p-6 sm:p-8">
                    @foreach ([
                        ['amount', 'Monthly Investment', 500, 100000, 500, 5000, '₹', null],
                        ['rate', 'Expected Return (p.a.)', 1, 30, 0.5, 12, null, '%'],
                        ['years', 'Time Period', 1, 40, 1, 10, null, 'Yr'],
                    ] as [$key, $label, $min, $max, $step, $value, $prefix, $suffix])
                        <div>
                            <div class="flex items-center justify-between gap-4">
                                <label for="sip_{{ $key }}" class="text-[0.95rem] font-semibold text-navy-900">{{ $label }}</label>
                                <div class="field-group h-10 w-36 shrink-0">
                                    @if ($prefix)<span class="flex items-center border-r border-line bg-paper px-3 text-sm font-semibold text-navy-900">{{ $prefix }}</span>@endif
                                    <input id="sip_{{ $key }}" type="number" x-model.number="{{ $key }}" x-on:change="clamp('{{ $key }}', $el)" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" inputmode="decimal" class="min-w-0 flex-1 bg-transparent px-3 text-right text-[0.95rem] font-semibold text-navy-900 focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                    @if ($suffix)<span class="flex items-center border-l border-line bg-paper px-3 text-sm font-semibold text-navy-900">{{ $suffix }}</span>@endif
                                </div>
                            </div>
                            <input type="range" x-model.number="{{ $key }}" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" aria-label="{{ $label }}" class="mt-4">
                            <div class="mt-1 flex justify-between font-mono text-xs text-muted"><span>{{ $prefix }}{{ number_format($min, $min < 1 || fmod($min, 1) ? 1 : 0) }}{{ $suffix ? ' '.$suffix : '' }}</span><span>{{ $prefix }}{{ $key === 'amount' ? '1,00,000' : $max }}{{ $suffix ? ' '.$suffix : '' }}</span></div>
                        </div>
                    @endforeach
                </div>

                <div class="grid items-center gap-8 border-t border-line bg-paper p-6 sm:grid-cols-[auto_1fr] sm:p-8">
                    <div class="relative mx-auto size-40">
                        <svg viewBox="0 0 120 120" class="size-full -rotate-90" aria-hidden="true">
                            <circle cx="60" cy="60" r="48" fill="none" stroke="var(--color-teal-500)" stroke-width="16" />
                            <circle cx="60" cy="60" r="48" fill="none" stroke="var(--color-navy-900)" stroke-width="16" :stroke-dasharray="ring" class="transition-[stroke-dasharray] duration-300" />
                        </svg>
                        <div class="absolute inset-0 grid place-content-center text-center">
                            <span class="text-xs text-muted">Gain</span>
                            <span x-text="format('gain')" class="font-display text-lg font-bold text-navy-900"></span>
                        </div>
                    </div>
                    <dl class="grid gap-3">
                        <div class="flex items-center justify-between gap-4 rounded-[14px] bg-white px-4 py-3"><dt class="flex items-center gap-2.5 text-[0.95rem] text-muted"><span class="size-3 rounded-[4px] bg-navy-900"></span>Invested Amount</dt><dd x-text="format('invested')" class="font-semibold text-navy-900 tabular-nums"></dd></div>
                        <div class="flex items-center justify-between gap-4 rounded-[14px] bg-white px-4 py-3"><dt class="flex items-center gap-2.5 text-[0.95rem] text-muted"><span class="size-3 rounded-[4px] bg-teal-500"></span>Est. Returns</dt><dd x-text="format('returns')" class="font-semibold text-navy-900 tabular-nums"></dd></div>
                        <div class="flex items-center justify-between gap-4 rounded-[14px] bg-navy-900 px-4 py-3.5 text-white"><dt class="text-[0.95rem] font-semibold">Total Value</dt><dd x-text="format('total')" class="font-display text-[1.3rem] font-bold tabular-nums"></dd></div>
                    </dl>
                </div>

                <div class="flex flex-col gap-3 border-t border-line p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <p class="text-[0.95rem] text-muted">Want help choosing the right funds?</p>
                    <a href="{{ page_url('contact') }}" class="btn-primary">Start your SIP <x-ri name="lucide-arrow-right" class="size-4" /></a>
                </div>
            </div>
        </div>
    </section>

    {{-- Reviews (auto-slide) --}}
    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-4">
                <x-section-heading eyebrow="Client reviews" title="Trusted by business leaders across Kolkata">
                    What our clients say about working with NKFS FinVision.
                </x-section-heading>
            </div>

            <div x-data="slider(6000)" x-on:mouseenter="stop()" x-on:mouseleave="start()" x-on:focusin="stop()" x-on:focusout="start()" x-on:pointerdown="stop()" x-on:visibilitychange.document="document.hidden ? stop() : start()" class="reveal min-w-0 rounded-[28px] bg-navy-900 p-6 text-white sm:rounded-[32px] sm:p-12 lg:col-span-8" aria-roledescription="carousel" aria-label="Client reviews">
                <div x-ref="track" x-on:scroll.passive="sync()" class="relative flex snap-x snap-mandatory gap-8 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach (config('site.testimonials') as $testimonial)
                        <figure class="flex w-full shrink-0 snap-start snap-always flex-col" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
                            <x-ri name="lucide-quote" class="size-9 text-teal-400 sm:size-11" />
                            <blockquote class="mt-6 t-h3 leading-relaxed font-medium sm:text-[1.5rem]">{{ $testimonial['quote'] }}</blockquote>
                            <figcaption class="mt-10 flex items-center gap-4">
                                <span class="grid size-12 shrink-0 place-items-center rounded-[14px] bg-teal-500 font-display font-semibold">{{ \Illuminate\Support\Str::of($testimonial['name'])->after('. ')->substr(0, 1) }}</span>
                                <span>
                                    <span class="block font-semibold">{{ $testimonial['name'] }}</span>
                                    <span class="block text-sm text-white/60">{{ $testimonial['role'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="mt-10 flex gap-2">
                    @foreach (config('site.testimonials') as $testimonial)
                        <button type="button" x-on:click="go({{ $loop->index }})" :class="index === {{ $loop->index }} ? 'bg-teal-500' : 'bg-line'" :aria-current="index === {{ $loop->index }}" aria-label="Show review {{ $loop->iteration }}" class="h-6 w-10 rounded-[2px] bg-line bg-clip-content py-2.5 transition-colors"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Call to action --}}
    <x-cta />
</div>

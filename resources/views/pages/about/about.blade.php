<div>
    <x-page-hero eyebrow="About NKFS FinVision" title="15+ years of excellence in the financial industry" crumb="About Us">
        {{ config('site.name') }} is a part of {{ config('site.legal_name') }}. We guide clients with expertise built on real-world banking experience, not just numbers.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-section-heading eyebrow="Our philosophy" :title="config('site.philosophy')">
                    NKFS Fin Vision is part of {{ config('site.legal_name') }}. For over {{ config('site.experience_years') }} years we have helped individuals and businesses make better financial decisions, combining financial expertise with personal guidance so you can reach financial freedom with confidence.
                </x-section-heading>
                <div class="reveal mt-10 grid gap-8 sm:grid-cols-2">
                    <div class="tile">
                        <h3 class="t-h3 font-semibold text-navy-900">Mission</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ config('site.mission') }}</p>
                    </div>
                    <div class="tile">
                        <h3 class="t-h3 font-semibold text-navy-900">Vision</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ config('site.vision') }}</p>
                    </div>
                </div>
            </div>
            <aside class="reveal self-start panel-raised overflow-hidden lg:col-span-5">
                <div class="flex items-center gap-5 border-b border-line bg-paper p-6 sm:p-8">
                    <img src="{{ asset('images/logo-mark.png') }}" alt="" width="240" height="256" class="h-16 w-auto">
                    <div>
                        <p class="font-display t-h3 font-bold text-navy-900">{{ config('site.founder.name') }}</p>
                        <p class="text-sm font-semibold text-teal-600">{{ config('site.founder.role') }}</p>
                    </div>
                </div>
                <p class="p-6 leading-relaxed text-muted sm:p-8">{{ config('site.founder.bio') }}</p>
                <dl class="grid grid-cols-2 divide-x divide-line border-t border-line">
                    <div class="p-6 sm:p-8"><dd class="font-display t-stat font-bold text-navy-900">{{ config('site.experience_years') }}+</dd><dt class="mt-1 text-sm text-muted">Years of experience</dt></div>
                    <div class="p-6 sm:p-8"><dd class="font-display t-stat font-bold text-navy-900">{{ config('site.clients') }}+</dd><dt class="mt-1 text-sm text-muted">Satisfied clients</dt></div>
                </dl>
            </aside>
        </div>
    </section>

    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Core values" title="What we stand for" />
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('site.values') as $value)
                    <div class="reveal tile p-8">
                        <span class="icon-box"><x-ri :name="$value['icon']" class="size-6" /></span>
                        <h3 class="mt-6 t-h3 font-semibold text-navy-900">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pt-14 sm:pt-20 lg:pt-24">
        <div class="container-x grid items-center gap-10 lg:grid-cols-12">
            <div class="reveal overflow-hidden rounded-[var(--radius-card)] lg:col-span-5">
                <img src="{{ asset('images/team.webp') }}" alt="The NKFS FinVision advisory team" width="640" height="800" loading="lazy" class="aspect-[4/3] w-full object-cover object-[50%_20%] lg:aspect-[4/4.2]">
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <x-section-heading eyebrow="Our experience" title="15+ years of excellence in the financial industry">
                    We have guided clients across wealth creation, investment planning, insurance, taxation and portfolio management. Our advice is grounded in real-world banking experience, not just numbers.
                </x-section-heading>
                <ul class="reveal mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach (['Wealth creation', 'Investment planning', 'Insurance & protection', 'Taxation', 'Portfolio management', 'Business banking'] as $item)
                        <li class="flex items-center gap-3 rounded-[14px] bg-paper px-4 py-3 text-[0.95rem] font-semibold text-navy-900"><x-ri name="lucide-check" class="size-5 shrink-0 text-teal-600" />{{ $item }}</li>
                    @endforeach
                </ul>
                <div class="reveal mt-8 flex flex-wrap gap-3">
                    <a href="{{ page_url('quiz') }}" wire:navigate class="btn-dark">Take the Financial Health Quiz <x-ri name="lucide-arrow-right" class="size-4" /></a>
                    <a href="{{ page_url('compatibility-check') }}" wire:navigate class="btn-outline">Compatibility Check</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Registrations" title="Regulated, certified, accountable" />
            <ul class="mt-10 grid gap-4 md:grid-cols-3">
                @foreach (config('site.registrations') as $registration)
                    <li class="reveal tile flex items-center gap-4">
                        <span class="icon-box shrink-0"><x-ri name="lucide-award" class="size-6" /></span><span class="font-semibold text-navy-900">{{ $registration }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta />
</div>

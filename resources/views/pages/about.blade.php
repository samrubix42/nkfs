<div>
    <x-page-hero eyebrow="About NKFS FinVision" title="15+ years of excellence in the financial industry" crumb="About Us">
        {{ config('site.name') }} is a part of {{ config('site.legal_name') }}. We guide clients with expertise built on real-world banking experience, not just numbers.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-section-heading eyebrow="Our philosophy" :title="config('site.philosophy')" />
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
                        <span class="icon-box"><x-dynamic-component :component="$value['icon']" class="size-6" /></span>
                        <h3 class="mt-6 t-h3 font-semibold text-navy-900">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Registrations" title="Regulated, certified, accountable" />
            <ul class="mt-10 grid gap-4 md:grid-cols-3">
                @foreach (config('site.registrations') as $registration)
                    <li class="reveal tile flex items-center gap-4">
                        <span class="icon-box shrink-0"><x-lucide-award class="size-6" /></span><span class="font-semibold text-navy-900">{{ $registration }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta />
</div>

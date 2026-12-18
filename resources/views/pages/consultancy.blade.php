<div>
    <x-page-hero eyebrow="Consultancy &amp; advisory" title="Advice that turns goals into a plan" crumb="Consultancy Services">
        Personalised advisory for individuals and businesses, so every financial decision is an informed one.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="What we consult on" title="From MSME banking to estate planning" />
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('site.consultancy_services') as $service)
                    <div class="reveal tile">
                        <span class="icon-box"><x-ri :name="$service['icon']" class="size-6" /></span>
                        <h3 class="mt-6 t-h3 font-semibold text-navy-900">{{ $service['title'] }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $service['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-10 lg:grid-cols-3">
            <div class="reveal tile">
                <h2 class="text-[1.5rem] font-bold text-navy-900">What we offer</h2>
                <ul class="mt-5 space-y-3">
                    @foreach (config('site.advisory.offer') as $item)
                        <li class="flex gap-3 text-[0.95rem] text-muted"><x-ri name="lucide-check" class="mt-0.5 size-5 shrink-0 text-teal-600" />{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal tile">
                <h2 class="text-[1.5rem] font-bold text-navy-900">Governance &amp; compliance</h2>
                <ul class="mt-5 space-y-3">
                    @foreach (config('site.advisory.governance') as $item)
                        <li class="flex gap-3 text-[0.95rem] text-muted"><x-ri name="lucide-check" class="mt-0.5 size-5 shrink-0 text-teal-600" />{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal rounded-[var(--radius-card)] border border-amber-300 bg-amber-50 p-6">
                <h2 class="flex items-center gap-2 text-[1.5rem] font-bold text-navy-900"><x-ri name="lucide-triangle-alert" class="size-6 text-amber-600" /> Important disclosures</h2>
                <ul class="mt-5 space-y-3 text-[0.95rem] leading-relaxed text-navy-900/80">
                    @foreach (config('site.advisory.disclosures') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <x-cta />
</div>

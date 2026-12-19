<div>
    <x-page-hero eyebrow="Partnerships" title="Partner with NKFS FinVision" crumb="Partner With Us">
        Grow with a trusted financial services brand. We work with professionals, businesses and channel partners across India.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="Why partner" title="Built on trust and shared growth" />
                <ul class="mt-8 grid gap-4">
                    @foreach ([
                        ['lucide-handshake', 'Transparent partnership', 'Clear terms and honest communication from day one.'],
                        ['lucide-layout-grid', 'Wide product range', 'Mutual funds, insurance, loans and consultancy to offer your network.'],
                        ['lucide-users', 'Dedicated support', 'Backed by a team with 15+ years of banking experience.'],
                    ] as [$icon, $heading, $body])
                        <li class="reveal tile flex gap-4"><span class="icon-box shrink-0"><x-ri :name="$icon" class="size-6" /></span><div><h3 class="t-h3 font-semibold text-navy-900">{{ $heading }}</h3><p class="mt-1 text-[0.95rem] text-muted">{{ $body }}</p></div></li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal panel-raised self-start p-6 sm:p-10 lg:col-span-7">
                <livewire:partner-form />
            </div>
        </div>
    </section>

    <section class="bg-paper py-14 sm:py-20 lg:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Who we partner with" title="Grow your practice with us" center />
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['lucide-scroll-text', 'Chartered Accountants', 'Offer clients investment, insurance and loan solutions alongside tax and audit.'],
                    ['lucide-scale', 'Lawyers & Consultants', 'Add estate planning and grievance support to your advisory.'],
                    ['lucide-users', 'Sub-brokers & Agents', 'Access a wider product shelf backed by an experienced team.'],
                    ['lucide-building-2', 'Businesses & HR teams', 'Financial wellness workshops and benefits for your employees.'],
                ] as [$icon, $heading, $body])
                    <li class="reveal tile bg-white">
                        <span class="icon-box"><x-ri :name="$icon" class="size-6" /></span>
                        <h3 class="mt-5 t-h3 font-semibold text-navy-900">{{ $heading }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $body }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</div>

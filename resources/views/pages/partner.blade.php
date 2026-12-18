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
                        <li class="reveal tile flex gap-4"><span class="icon-box shrink-0"><x-dynamic-component :component="$icon" class="size-6" /></span><div><h3 class="t-h3 font-semibold text-navy-900">{{ $heading }}</h3><p class="mt-1 text-[0.95rem] text-muted">{{ $body }}</p></div></li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal panel-raised self-start p-6 sm:p-10 lg:col-span-7">
                <livewire:partner-form />
            </div>
        </div>
    </section>
</div>

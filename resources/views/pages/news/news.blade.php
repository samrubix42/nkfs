<div>
    <x-page-hero eyebrow="Knowledge &amp; workshop" title="News &amp; Workshops" crumb="News &amp; Workshops">
        Awareness workshops, announcements and updates from {{ config('site.name') }}.
    </x-page-hero>

    {{-- News & workshops --}}
    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="News &amp; workshops" title="Stay ahead of what changes your money">
                    We run awareness workshops for employees, business owners and communities on investing, insurance and banking rights. Follow our channels for announcements and market updates.
                </x-section-heading>
                <div class="reveal mt-8 flex flex-wrap gap-3">
                    <a href="{{ config('site.social.whatsapp') }}" target="_blank" rel="noopener" class="btn-primary"><x-ri name="si-whatsapp" class="size-4" /> Follow on WhatsApp</a>
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-outline">Request a workshop</a>
                </div>
            </div>
            <ul class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                @foreach ([
                    ['lucide-building-2', 'Corporate workshops', 'Sessions for employees on tax planning, insurance and building wealth through SIPs.'],
                    ['lucide-factory', 'MSME banking clinics', 'Practical guidance for business owners on working capital, charges and grievances.'],
                    ['lucide-shield-check', 'Insurance awareness', 'Understanding your policy, claims process and your rights with IRDAI.'],
                    ['lucide-landmark', 'Banking rights', 'How to read your loan agreement and escalate issues through the RBI Ombudsman.'],
                ] as [$icon, $title, $text])
                    <li class="reveal tile">
                        <span class="icon-box"><x-ri :name="$icon" class="size-6" /></span>
                        <h3 class="mt-5 t-h3 font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>


    @include('partials.knowledge-nav', ['current' => 'news'])

    <x-cta />
</div>

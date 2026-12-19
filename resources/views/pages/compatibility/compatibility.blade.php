@php
    $qualities = [
        ['lucide-users', 'Ability to work closely with other professionals such as Lawyers, CAs, etc.', 'We coordinate with your chartered accountant and lawyer so that tax, compliance and legal advice point in the same direction, instead of leaving you to stitch it together.'],
        ['lucide-wallet', 'Low Cost of Advice', 'Transparent fees, clearly disclosed up front. Our recommendations are driven by your goals, not by product commissions.'],
        ['lucide-lightbulb', 'Problem-solving & Consulting Beyond Investments', 'Good advice covers the whole picture: debt, insurance, banking issues and retirement readiness, not just which fund to buy.'],
        ['lucide-chart-pie', 'Ability to Create a Balanced, High-Return Portfolio', 'Diversified, data-backed asset allocation that matches your risk profile, with ongoing monitoring as markets move.'],
        ['lucide-sparkles', 'Technological Sophistication', 'Online access to your portfolio, real-time insights and easy tracking through our MF login platform.'],
        ['lucide-target', 'Active Portfolio Management', 'Regular reviews and timely rebalancing, with clear communication so you always know what changed and why.'],
    ];
@endphp

<div>
    <x-page-hero eyebrow="About NKFS FinVision" title="Selecting the right financial partner" crumb="Compatibility Check">
        Choosing an advisor means matching expertise with integrity. Use this checklist to see whether we are the right fit for you.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-12 lg:grid-cols-12" x-data="{ open: 0, picked: [] }">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="How do you differentiate?" title="A good advisor listens, analyses and guides, rather than just sells">
                    {{ config('site.name') }} combines {{ config('site.experience_years') }}+ years of banking experience with advice that spans investment, tax and long-term wealth planning.
                </x-section-heading>
                <div class="reveal mt-8 rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                    <p class="font-display text-[3rem] leading-none font-bold"><span x-text="picked.length">0</span><span class="text-teal-400">/6</span></p>
                    <p class="mt-3 text-white/70">Tick the qualities that matter to you. Every one of them is part of how we work.</p>
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary mt-6">Book a free consultation <x-ri name="lucide-arrow-right" class="size-4" /></a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <h2 class="reveal t-h3 font-semibold text-navy-900">What qualities do you look for in your advisor?</h2>
                <ul class="mt-6 grid gap-3">
                    @foreach ($qualities as $i => [$icon, $title, $text])
                        <li class="reveal panel overflow-hidden" :class="picked.includes({{ $i }}) && '!border-teal-500 ring-1 ring-teal-500'">
                            <div class="flex items-center gap-4 p-4 sm:p-5">
                                <label class="grid size-6 shrink-0 cursor-pointer place-items-center rounded-[7px] border border-line transition-colors" :class="picked.includes({{ $i }}) && 'border-teal-500 bg-teal-500 text-white'">
                                    <input type="checkbox" value="{{ $i }}" x-model.number="picked" class="sr-only" aria-label="{{ $title }}">
                                    <x-ri name="lucide-check" class="size-4" x-show="picked.includes({{ $i }})" />
                                </label>
                                <button type="button" x-on:click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="(open === {{ $i }}).toString()" class="flex flex-1 items-center gap-4 text-left">
                                    <span class="icon-box hidden size-10 shrink-0 sm:grid"><x-ri :name="$icon" class="size-5" /></span>
                                    <span class="flex-1 font-semibold text-navy-900">{{ $title }}</span>
                                    <x-ri name="lucide-chevron-down" class="size-4 shrink-0 text-slate-brand transition-transform" x-bind:class="open === {{ $i }} && 'rotate-180'" />
                                </button>
                            </div>
                            <div x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                                <p class="border-t border-line px-5 py-4 text-[0.95rem] leading-relaxed text-muted sm:pl-[5.5rem]">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <x-cta />
</div>

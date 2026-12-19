@php $contact = config('site.contact'); @endphp
<div>
    <x-page-hero eyebrow="Contact Us" title="Get in Touch" crumb="Contact Us">
        We'd love to hear from you! Please fill out the form below and our team will reach out soon.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-8 lg:grid-cols-12 lg:gap-12">
            {{-- Details (as on nkfsindia.com) --}}
            <aside class="space-y-4 self-start lg:col-span-4">
                <div class="reveal rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                    <span class="kicker text-teal-400">NKFS Finvision</span>
                    <p class="mt-3 font-display text-[1.3rem] leading-snug font-semibold">Do you have questions about your existing insurance, loans, or investment portfolio?</p>
                    <a href="tel:{{ $contact['phone_raw'] }}" class="btn-primary mt-6 w-full"><x-ri name="lucide-phone" class="size-4" /> {{ $contact['phone'] }}</a>
                </div>

                <div class="reveal panel p-2">
                    <p class="px-4 pt-4 pb-2 font-display text-[1.1rem] font-semibold text-navy-900">Customer Care</p>
                    <p class="px-4 pb-3 text-sm text-muted">Have general questions?</p>
                    @foreach ([
                        ['lucide-phone', 'Call us', $contact['phone'], 'tel:'.$contact['phone_raw']],
                        ['si-whatsapp', 'WhatsApp', $contact['phone'], $contact['whatsapp']],
                        ['lucide-mail', 'Email', $contact['email'], 'mailto:'.$contact['email']],
                        ['lucide-map-pin', 'Location', $contact['location'], $contact['map']],
                    ] as [$icon, $label, $value, $href])
                        <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="flex items-center gap-4 rounded-[14px] p-3 transition-colors hover:bg-paper">
                            <span class="icon-box size-11 shrink-0"><x-ri :name="$icon" class="size-5" /></span>
                            <span class="min-w-0">
                                <span class="block text-sm text-muted">{{ $label }}</span>
                                <span class="block truncate font-semibold text-navy-900">{{ $value }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="reveal panel p-6">
                    <p class="font-semibold text-navy-900">{{ config('site.founder.name') }}</p>
                    <p class="text-sm text-muted">{{ config('site.founder.role') }}</p>
                    <p class="mt-5 font-mono text-xs font-medium tracking-[0.08em] text-muted uppercase">Social connect</p>
                    <div class="mt-3 flex gap-2">
                        @foreach (config('site.social') as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="grid size-10 place-items-center rounded-[12px] border border-line text-navy-900 transition-colors hover:border-navy-900 hover:bg-navy-900 hover:text-white"><x-ri :name="'si-'.$network" class="size-4" /></a>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- Form --}}
            <div class="reveal panel-raised p-6 sm:p-10 lg:col-span-8">
                <livewire:enquiry-form />
            </div>
        </div>
    </section>

    {{-- Google map --}}
    <section class="pb-14 sm:pb-20 lg:pb-24">
        <div class="container-x">
            <div class="reveal relative overflow-hidden rounded-[32px] border border-line bg-paper">
                <iframe src="{{ $contact['map_embed'] }}" title="Google Map: {{ $contact['location'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen class="block h-[420px] w-full sm:h-[480px]"></iframe>
                <div class="pointer-events-none absolute inset-x-3 bottom-3 sm:inset-x-auto sm:bottom-6 sm:left-6">
                    <div class="pointer-events-auto flex items-center gap-4 rounded-[18px] bg-white p-4 pr-5 shadow-[var(--shadow-soft)] sm:max-w-sm">
                        <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-teal-500 text-white"><x-ri name="lucide-map-pin" class="size-5" /></span>
                        <div class="min-w-0">
                            <p class="font-semibold text-navy-900">{{ config('site.name') }}</p>
                            <p class="truncate text-sm text-muted">{{ $contact['location'] }}</p>
                        </div>
                        <a href="{{ $contact['map'] }}" target="_blank" rel="noopener" class="ml-auto shrink-0 text-sm font-semibold text-teal-600 hover:underline">Directions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

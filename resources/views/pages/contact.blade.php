<div>
    <x-page-hero eyebrow="Contact" title="Get in touch" crumb="Contact Us">
        We'd love to hear from you. Fill out the form and our team will reach out soon.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <dl class="grid gap-3 self-start lg:col-span-4">
                @foreach ([
                    ['lucide-phone', 'Call us', config('site.contact.phone'), 'tel:'.config('site.contact.phone_raw')],
                    ['si-whatsapp', 'WhatsApp', 'Chat with our team', config('site.contact.whatsapp')],
                    ['lucide-mail', 'Email', config('site.contact.email'), 'mailto:'.config('site.contact.email')],
                    ['lucide-map-pin', 'Location', config('site.contact.location'), config('site.contact.map')],
                    ['lucide-clock', 'Working hours', config('site.contact.hours'), null],
                ] as [$icon, $label, $value, $href])
                    <div class="reveal flex items-center gap-4 rounded-[16px] bg-paper p-4">
                        <span class="icon-box shrink-0 bg-white"><x-dynamic-component :component="$icon" class="size-5" /></span>
                        <div class="min-w-0">
                            <dt class="text-sm text-muted">{{ $label }}</dt>
                            <dd>
                                @if ($href)
                                    <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="block truncate font-semibold text-navy-900 hover:underline">{{ $value }}</a>
                                @else
                                    <span class="font-semibold text-navy-900">{{ $value }}</span>
                                @endif
                            </dd>
                        </div>
                    </div>
                @endforeach
            </dl>
            <div class="reveal panel-raised p-6 sm:p-10 lg:col-span-8">
                <livewire:enquiry-form />
            </div>
        </div>
    </section>

    <section class="pb-20">
        <div class="container-x">
            <iframe src="{{ config('site.contact.map_embed') }}" title="Map: {{ config('site.contact.location') }}" loading="lazy" class="h-96 w-full rounded-[var(--radius-card)] border border-line"></iframe>
        </div>
    </section>
</div>

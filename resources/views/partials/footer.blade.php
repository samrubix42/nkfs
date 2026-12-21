<footer class="bg-paper text-muted">
    <div class="container-x grid grid-cols-2 gap-x-6 gap-y-10 py-14 sm:py-16 lg:grid-cols-12 lg:gap-12">
        <div class="col-span-2 lg:col-span-4">
            <x-logo class="h-16" />
            <p class="mt-6 max-w-sm text-[0.95rem] leading-relaxed">{{ config('site.name') }} is a part of {{ config('site.legal_name') }}, bringing over {{ config('site.experience_years') }} years of experience in banking, investments and insurance.</p>
            <div class="mt-6 flex gap-2">
                @foreach (config('site.social') as $network => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="grid size-10 place-items-center rounded-[12px] border border-line bg-white text-navy-900 transition-colors hover:border-navy-900 hover:bg-navy-900 hover:text-white">
                        <x-ri :name="'si-'.$network" class="size-4" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="col-span-1 lg:col-span-2">
            <h3 class="text-[1.2rem] font-bold text-navy-900">Company</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach (site_menu() as $item)
                    <li><a href="{{ $item['href'] }}" @if ($item['enabled']) wire:navigate @else x-data x-on:click.prevent aria-disabled="true" @endif class="hover:text-navy-900 hover:underline">{{ $item['label'] }}</a></li>
                @endforeach
                <li><a href="{{ page_url('contact') }}" x-data x-on:click.prevent="$dispatch('open-enquiry')" class="hover:text-navy-900 hover:underline">Contact</a></li>
            </ul>
        </div>

        <div class="col-span-1 lg:col-span-3">
            <h3 class="text-[1.2rem] font-bold text-navy-900">Core Services</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach (site_services('core')->take(6) as $service)
                    <li><a href="{{ $service->url() }}" wire:navigate class="hover:text-navy-900 hover:underline">{{ $service->title }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="col-span-2 lg:col-span-3">
            <h3 class="text-[1.2rem] font-bold text-navy-900">Customer Care</h3>
            <ul class="mt-4 space-y-3.5 text-sm">
                <li class="flex gap-3"><x-ri name="lucide-phone" class="mt-1 size-4 shrink-0 text-teal-600" /><a href="tel:{{ config('site.contact.phone_raw') }}" class="hover:text-navy-900">{{ config('site.contact.phone') }}</a></li>
                <li class="flex gap-3"><x-ri name="lucide-mail" class="mt-1 size-4 shrink-0 text-teal-600" /><a href="mailto:{{ config('site.contact.email') }}" class="break-all hover:text-navy-900">{{ config('site.contact.email') }}</a></li>
                <li class="flex gap-3"><x-ri name="lucide-map-pin" class="mt-1 size-4 shrink-0 text-teal-600" /><a href="{{ config('site.contact.map') }}" target="_blank" rel="noopener" class="hover:text-navy-900">{{ config('site.contact.location') }}</a></li>
            </ul>
            @if (config('site.contact.map_embed'))
                <div class="mt-5 overflow-hidden rounded-[16px] border border-line bg-white">
                    <iframe src="{{ config('site.contact.map_embed') }}" title="Google Map: {{ config('site.contact.location') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="block h-44 w-full"></iframe>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-navy-950 text-white/65">
        <div class="container-x py-6 text-[0.85rem] leading-relaxed">
            <p>{{ implode(' | ', config('site.registrations')) }} | Category: {{ config('site.categories') }}</p>
            <p class="mt-2">Mutual fund investments are subject to market risks. Read all scheme related documents carefully before investing.</p>
            <div class="mt-4 flex flex-col justify-between gap-2 border-t border-white/10 pt-4 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</p>
                <p>Principal Officer: {{ config('site.founder.name') }} (Ex Veteran Banker &amp; MSME Expert)</p>
            </div>
        </div>
    </div>
</footer>

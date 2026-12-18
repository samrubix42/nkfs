@php
    $menu = site_menu();

    // Attributes for a menu link: SPA navigation for live pages, pop-up for "enquiry",
    // new tab for external links, and a no-op for pages that are switched off.
    $linkAttrs = function (array $item, string $close = '') {
        if ($item['enquiry']) {
            return 'x-on:click.prevent="'.$close.'$dispatch(\'open-enquiry\')"';
        }
        if ($item['external']) {
            return 'target="_blank" rel="noopener"';
        }
        if (! $item['enabled']) {
            return 'x-on:click.prevent aria-disabled="true"';
        }

        return 'wire:navigate';
    };
@endphp

{{--
    Two-row header.
    Row 1: logo, contact details, MF Login, Book Appointment (sticky on small screens).
    Row 2: full-width menu bar (desktop only, sticky). Items wrap onto a second line if
    the menu ever grows past one row, so more options can be added in config/site.php.
--}}
<div x-data="{ menu: false }" x-on:keydown.escape.window="menu = false" class="sticky top-0 z-50 border-b border-line bg-white xl:static xl:z-auto">
    <div class="container-x flex h-20 items-center justify-between gap-6 xl:h-24">
        <x-logo class="h-12 sm:h-14 xl:h-16" />

        <div class="flex items-center gap-3 xl:gap-8">
            <a href="tel:{{ config('site.contact.phone_raw') }}" class="hidden items-center gap-3 xl:flex">
                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-teal-50 text-teal-600"><x-icon name="phone" class="size-5" /></span>
                <span class="leading-tight">
                    <span class="block text-xs text-muted">Call us</span>
                    <span class="block text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.phone') }}</span>
                </span>
            </a>
            <a href="mailto:{{ config('site.contact.email') }}" class="hidden items-center gap-3 xl:flex">
                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-teal-50 text-teal-600"><x-icon name="mail" class="size-5" /></span>
                <span class="leading-tight">
                    <span class="block text-xs text-muted">Email us</span>
                    <span class="block text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.email') }}</span>
                </span>
            </a>

            <span class="hidden h-10 w-px bg-line xl:block" aria-hidden="true"></span>

            <a href="{{ config('site.mf_login') }}" target="_blank" rel="noopener" class="btn-outline hidden !px-4 !py-2.5 md:inline-flex"><x-icon name="login" class="size-4" /> MF Login</a>
            <a href="{{ page_url('contact') }}" x-on:click.prevent="menu = false; $dispatch('open-enquiry')" class="btn-primary hidden !px-5 !py-2.5 whitespace-nowrap sm:inline-flex">Book Appointment</a>

            <button type="button" x-on:click="menu = ! menu" :aria-expanded="menu.toString()" aria-controls="mobile-menu" aria-label="Toggle menu" class="grid size-11 place-items-center rounded-[12px] border border-line text-navy-900 xl:hidden">
                <x-icon name="menu" class="size-5" x-show="! menu" />
                <svg x-show="menu" x-cloak viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile / tablet menu --}}
    <div id="mobile-menu" x-show="menu" x-collapse x-cloak class="max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-line bg-white xl:hidden">
        <nav class="container-x flex flex-col gap-1 py-3" aria-label="Mobile">
            @foreach ($menu as $item)
                @if ($item['children'])
                    <div x-data="{ open: false }">
                        <button type="button" x-on:click="open = ! open" :aria-expanded="open.toString()"
                                @class(['flex w-full items-center justify-between rounded-[12px] px-4 py-3 text-left text-[0.95rem] font-semibold', 'bg-teal-50 text-navy-900' => $item['active'], 'text-navy-900/80' => ! $item['active']])>
                            {{ $item['label'] }}
                            <x-icon name="chevron" class="size-4 transition-transform" x-bind:class="open && 'rotate-180'" />
                        </button>
                        <ul x-show="open" x-collapse x-cloak class="ml-4 border-l border-line py-1 pl-3">
                            @foreach ($item['children'] as $child)
                                <li>
                                    <a href="{{ $child['href'] }}" {!! $linkAttrs($child, 'menu = false; ') !!} class="block rounded-[10px] px-3 py-2.5 text-[0.9rem] text-navy-900/80 hover:bg-paper">{{ $child['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" {!! $linkAttrs($item) !!} @class(['rounded-[12px] px-4 py-3 text-[0.95rem] font-semibold', 'bg-teal-50 text-navy-900' => $item['active'], 'text-navy-900/80' => ! $item['active']])>{{ $item['label'] }}</a>
                @endif
            @endforeach

            <div class="mt-2 grid gap-2 border-t border-line pt-4">
                <a href="tel:{{ config('site.contact.phone_raw') }}" class="flex items-center gap-3 px-4 py-2 text-[0.95rem] text-navy-900"><x-icon name="phone" class="size-4 text-teal-600" />{{ config('site.contact.phone') }}</a>
                <a href="mailto:{{ config('site.contact.email') }}" class="flex items-center gap-3 px-4 py-2 text-[0.95rem] text-navy-900"><x-icon name="mail" class="size-4 text-teal-600" />{{ config('site.contact.email') }}</a>
                <a href="{{ config('site.mf_login') }}" target="_blank" rel="noopener" class="btn-outline md:hidden"><x-icon name="login" class="size-4" /> MF Login</a>
                <a href="{{ page_url('contact') }}" x-on:click.prevent="menu = false; $dispatch('open-enquiry')" class="btn-primary sm:hidden">Book Appointment</a>
            </div>
        </nav>
    </div>
</div>

{{-- Desktop menu bar --}}
<nav x-data="{ scrolled: false }" x-init="scrolled = window.scrollY > 120" x-on:scroll.window.passive="scrolled = window.scrollY > 120" :class="scrolled && 'shadow-md'"
     class="sticky top-0 z-50 hidden bg-navy-900 transition-shadow xl:block" aria-label="Main">
    <ul class="container-x flex flex-wrap items-stretch">
        @foreach ($menu as $item)
            @if ($item['children'])
                <li x-data="{ open: false }" x-on:mouseenter="open = true" x-on:mouseleave="open = false" x-on:keydown.escape="open = false; $refs.button.focus()" x-on:focusout="if (! $el.contains($event.relatedTarget)) open = false" class="relative">
                    <button type="button" x-ref="button" x-on:click="open = ! open" :aria-expanded="open.toString()" aria-haspopup="true"
                            @class([
                                'flex h-14 items-center gap-1.5 border-b-[3px] px-4 pt-[3px] text-[0.9rem] font-semibold whitespace-nowrap transition-colors',
                                'border-teal-400 text-white' => $item['active'],
                                'border-transparent text-white/80 hover:text-white' => ! $item['active'],
                            ])
                            x-bind:class="open && '!text-white bg-navy-800'">
                        {{ $item['label'] }}
                        <x-icon name="chevron" class="size-3.5 transition-transform" x-bind:class="open && 'rotate-180'" />
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="translate-y-1 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
                         x-transition:leave="transition duration-100 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         @class(['absolute top-full z-50 pt-2', 'left-0' => ! $loop->last, 'right-0' => $loop->last])>
                        <ul @class([
                            'rounded-[18px] border border-line bg-white p-2 shadow-[var(--shadow-soft)]',
                            'grid w-[560px] grid-cols-2 gap-x-1' => count($item['children']) > 6,
                            'w-64' => count($item['children']) <= 6,
                        ])>
                            @foreach ($item['children'] as $child)
                                <li>
                                    <a href="{{ $child['href'] }}" {!! $linkAttrs($child, 'open = false; ') !!}
                                       class="flex items-center justify-between gap-3 rounded-[12px] px-3.5 py-2.5 text-[0.9rem] font-medium text-navy-900 transition-colors hover:bg-teal-50 hover:text-teal-700">
                                        {{ $child['label'] }}
                                        @if ($child['external'])<x-icon name="arrow-up-right" class="size-3.5 shrink-0 text-slate-brand" />@endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            @else
                <li class="flex">
                    <a href="{{ $item['href'] }}" {!! $linkAttrs($item) !!}
                       @class([
                           'flex h-14 items-center border-b-[3px] px-4 pt-[3px] text-[0.9rem] font-semibold whitespace-nowrap transition-colors',
                           'border-teal-400 text-white' => $item['active'],
                           'border-transparent text-white/80 hover:text-white' => ! $item['active'],
                       ])
                       @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                </li>
            @endif
        @endforeach
    </ul>
</nav>

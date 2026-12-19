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
                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-teal-50 text-teal-600"><x-ri name="lucide-phone" class="size-5" /></span>
                <span class="leading-tight">
                    <span class="block text-xs text-muted">Call us</span>
                    <span class="block text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.phone') }}</span>
                </span>
            </a>
            <a href="mailto:{{ config('site.contact.email') }}" class="hidden items-center gap-3 xl:flex">
                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-teal-50 text-teal-600"><x-ri name="lucide-mail" class="size-5" /></span>
                <span class="leading-tight">
                    <span class="block text-xs text-muted">Email us</span>
                    <span class="block text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.email') }}</span>
                </span>
            </a>

            <span class="hidden h-10 w-px bg-line xl:block" aria-hidden="true"></span>

            <a href="{{ config('site.mf_login') }}" target="_blank" rel="noopener" class="btn-outline hidden !px-4 !py-2.5 md:inline-flex"><x-ri name="lucide-log-in" class="size-4" /> MF Login</a>
            <a href="{{ page_url('contact') }}" x-on:click.prevent="menu = false; $dispatch('open-enquiry')" class="btn-primary hidden !px-5 !py-2.5 whitespace-nowrap sm:inline-flex">Book Appointment</a>

            <button type="button" x-on:click="menu = ! menu" :aria-expanded="menu.toString()" aria-controls="mobile-menu" :aria-label="menu ? 'Close menu' : 'Open menu'"
                    class="relative grid size-11 place-items-center rounded-[14px] border border-line text-navy-900 transition-colors hover:border-navy-900 xl:hidden">
                <x-ri name="lucide-align-right" class="size-5 transition duration-200" x-bind:class="menu && 'scale-50 opacity-0'" />
                <x-ri name="lucide-x" class="absolute size-5 scale-50 opacity-0 transition duration-200" x-bind:class="menu && '!scale-100 !opacity-100'" />
            </button>
        </div>
    </div>

    {{-- Mobile / tablet menu --}}
    <div id="mobile-menu" x-show="menu" x-collapse x-cloak class="max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-line bg-white xl:hidden">
        <nav class="container-x flex flex-col gap-1 py-3" aria-label="Mobile">
            @foreach ($menu as $item)
                @php
                    $rowClass = 'flex w-full items-center gap-3 rounded-[14px] px-2.5 py-2 text-left text-[0.95rem] font-semibold transition-colors '.($item['active'] ? 'bg-paper text-navy-900' : 'text-navy-900/85 hover:bg-paper');
                    $iconClass = 'grid size-9 shrink-0 place-items-center text-current';
                @endphp
                @if ($item['children'])
                    <div x-data="{ open: false }">
                        <button type="button" x-on:click="open = ! open" :aria-expanded="open.toString()" class="{{ $rowClass }}">
                            <span class="{{ $iconClass }}"><x-ri :name="$item['icon'] ?? 'lucide-circle'" class="size-[18px]" /></span>
                            <span class="flex-1">{{ $item['label'] }}</span>
                            <x-ri name="lucide-chevron-down" class="size-4 text-slate-brand transition-transform" x-bind:class="open && 'rotate-180'" />
                        </button>
                        <ul x-show="open" x-collapse x-cloak class="mt-1 mb-2 ml-[1.85rem] border-l border-line pl-4">
                            @if ($item['enabled'] && ! $item['enquiry'] && ! $item['external'] && ! collect($item['children'])->contains('href', $item['href']))
                                <li>
                                    <a href="{{ $item['href'] }}" wire:navigate class="flex items-center justify-between gap-2 rounded-[10px] px-3 py-2.5 text-[0.9rem] font-semibold text-teal-700 hover:bg-paper">
                                        All {{ $item['label'] }} <x-ri name="lucide-arrow-right" class="size-3.5 shrink-0" />
                                    </a>
                                </li>
                            @endif
                            @foreach ($item['children'] as $child)
                                <li>
                                    <a href="{{ $child['href'] }}" {!! $linkAttrs($child, 'menu = false; ') !!} class="flex items-center justify-between gap-2 rounded-[10px] px-3 py-2.5 text-[0.9rem] text-navy-900/80 hover:bg-paper">
                                        {{ $child['label'] }}
                                        @if ($child['external'])<x-ri name="lucide-arrow-up-right" class="size-3.5 shrink-0 text-slate-brand" />@endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" {!! $linkAttrs($item) !!} class="{{ $rowClass }}" @if ($item['active']) aria-current="page" @endif>
                        <span class="{{ $iconClass }}"><x-ri :name="$item['icon'] ?? 'lucide-circle'" class="size-[18px]" /></span>
                        <span class="flex-1">{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach

            <div class="mt-3 grid gap-2 border-t border-line pt-4">
                <a href="tel:{{ config('site.contact.phone_raw') }}" class="flex items-center gap-3 rounded-[14px] bg-paper px-3 py-2.5">
                    <span class="grid size-9 shrink-0 place-items-center text-navy-900"><x-ri name="lucide-phone-call" class="size-[18px]" /></span>
                    <span class="leading-tight"><span class="block text-xs text-muted">Call us</span><span class="block text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.phone') }}</span></span>
                </a>
                <a href="mailto:{{ config('site.contact.email') }}" class="flex items-center gap-3 rounded-[14px] bg-paper px-3 py-2.5">
                    <span class="grid size-9 shrink-0 place-items-center text-navy-900"><x-ri name="lucide-mail" class="size-[18px]" /></span>
                    <span class="min-w-0 leading-tight"><span class="block text-xs text-muted">Email us</span><span class="block truncate text-[0.95rem] font-semibold text-navy-900">{{ config('site.contact.email') }}</span></span>
                </a>
                <div class="mt-1 grid grid-cols-2 gap-2 sm:grid-cols-1">
                    <a href="{{ config('site.mf_login') }}" target="_blank" rel="noopener" class="btn-outline !px-3 md:hidden"><x-ri name="lucide-chart-candlestick" class="size-4" /> MF Login</a>
                    <a href="{{ page_url('contact') }}" x-on:click.prevent="menu = false; $dispatch('open-enquiry')" class="btn-primary !px-3 sm:hidden"><x-ri name="lucide-calendar-check" class="size-4" /> Book Now</a>
                </div>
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
                    @php
                        $parentClass = 'flex h-14 items-center gap-1.5 border-b-[3px] pt-[3px] text-[0.9rem] font-semibold whitespace-nowrap transition-colors '
                            .($item['active'] ? 'border-teal-400 text-white' : 'border-transparent text-white/80 hover:text-white');
                    @endphp
                    @if ($item['enabled'] && ! $item['enquiry'] && ! $item['external'])
                        {{-- Label goes to the section page; hovering or focusing it opens the dropdown. --}}
                        <div class="flex" x-bind:class="open && 'bg-navy-800'">
                            <a href="{{ $item['href'] }}" wire:navigate x-on:focus="open = true" class="{{ $parentClass }} pl-4" x-bind:class="open && '!text-white'" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                            <button type="button" x-ref="button" x-on:click="open = ! open" :aria-expanded="open.toString()" aria-haspopup="true" aria-label="{{ $item['label'] }} menu"
                                    class="{{ $parentClass }} pr-4 pl-1.5" x-bind:class="open && '!text-white'">
                                <x-ri name="lucide-chevron-down" class="size-3.5 transition-transform" x-bind:class="open && 'rotate-180'" />
                            </button>
                        </div>
                    @else
                        <button type="button" x-ref="button" x-on:click="open = ! open" :aria-expanded="open.toString()" aria-haspopup="true"
                                class="{{ $parentClass }} px-4" x-bind:class="open && '!text-white bg-navy-800'">
                            {{ $item['label'] }}
                            <x-ri name="lucide-chevron-down" class="size-3.5 transition-transform" x-bind:class="open && 'rotate-180'" />
                        </button>
                    @endif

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
                                        @if ($child['external'])<x-ri name="lucide-arrow-up-right" class="size-3.5 shrink-0 text-slate-brand" />@endif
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

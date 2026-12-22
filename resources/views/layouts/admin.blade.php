@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f6f7f9]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? $title.' · ' : '' }}Admin · {{ config('site.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
@php
    $nav = [
        ['Dashboard', 'admin.dashboard', 'ri-dashboard-line', null],
        ['Enquiries', 'admin.enquiries', 'ri-inbox-line', \App\Models\Enquiry::where('status', 'new')->count()],
        ['Partner requests', 'admin.partners', 'ri-shake-hands-line', \App\Models\PartnerRequest::where('status', 'new')->count()],
        ['Services', 'admin.services', 'ri-briefcase-4-line', null],
        ['Videos', 'admin.videos', 'ri-youtube-line', null],
        ['Testimonials', 'admin.testimonials', 'ri-chat-quote-line', null],
    ];
    $user = auth()->user();
@endphp
<body class="h-full bg-[#f6f7f9] text-ink" x-data="{ sidebar: false }" x-on:keydown.escape.window="sidebar = false">
    {{-- Mobile overlay --}}
    <div x-show="sidebar" x-cloak x-transition.opacity x-on:click="sidebar = false" class="fixed inset-0 z-40 bg-navy-950/40 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-16 items-center gap-3 border-b border-line px-5">
            <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-8 w-auto">
            <div class="leading-tight">
                <p class="font-display text-[0.95rem] font-semibold text-navy-900">{{ config('site.name') }}</p>
                <p class="text-xs text-muted">Admin panel</p>
            </div>
        </div>

        <nav class="flex-1 space-y-0.5 overflow-y-auto p-3" aria-label="Admin">
            <p class="px-3 pt-2 pb-2 font-mono text-[0.7rem] font-medium tracking-[0.08em] text-muted uppercase">Overview</p>
            @foreach ($nav as [$label, $route, $icon, $badge])
                @php $active = request()->routeIs($route, $route.'.*'); @endphp
                <a href="{{ route($route) }}" @class([
                    'group flex items-center gap-3 rounded-[10px] px-3 py-2 text-[0.9rem] font-semibold transition-colors',
                    'bg-navy-900 text-white' => $active,
                    'text-navy-900/75 hover:bg-[#f2f4f6] hover:text-navy-900' => ! $active,
                ]) @if ($active) aria-current="page" @endif>
                    <i class="{{ $icon }} text-[1.1rem] leading-none {{ $active ? 'text-teal-400' : 'text-slate-brand group-hover:text-navy-900' }}"></i>
                    <span class="flex-1">{{ $label }}</span>
                    @if ($badge)
                        <span @class(['rounded-full px-2 py-0.5 text-[0.7rem] font-bold tabular-nums', 'bg-white/15 text-white' => $active, 'bg-teal-50 text-teal-700' => ! $active])>{{ $badge }}</span>
                    @endif
                </a>
            @endforeach

            <p class="px-3 pt-6 pb-2 font-mono text-[0.7rem] font-medium tracking-[0.08em] text-muted uppercase">Settings</p>
            <a href="{{ route('admin.settings') }}" @class([
                'group flex items-center gap-3 rounded-[10px] px-3 py-2 text-[0.9rem] font-semibold transition-colors',
                'bg-navy-900 text-white' => request()->routeIs('admin.settings'),
                'text-navy-900/75 hover:bg-[#f2f4f6] hover:text-navy-900' => ! request()->routeIs('admin.settings'),
            ])>
                <i class="ri-settings-3-line text-[1.1rem] leading-none {{ request()->routeIs('admin.settings') ? 'text-teal-400' : 'text-slate-brand group-hover:text-navy-900' }}"></i>
                <span>Site settings</span>
            </a>
            <a href="{{ route('admin.account') }}" @class([
                'group flex items-center gap-3 rounded-[10px] px-3 py-2 text-[0.9rem] font-semibold transition-colors',
                'bg-navy-900 text-white' => request()->routeIs('admin.account'),
                'text-navy-900/75 hover:bg-[#f2f4f6] hover:text-navy-900' => ! request()->routeIs('admin.account'),
            ])>
                <i class="ri-user-settings-line text-[1.1rem] leading-none {{ request()->routeIs('admin.account') ? 'text-teal-400' : 'text-slate-brand group-hover:text-navy-900' }}"></i>
                <span>Account</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="group flex items-center gap-3 rounded-[10px] px-3 py-2 text-[0.9rem] font-semibold text-navy-900/75 transition-colors hover:bg-[#f2f4f6] hover:text-navy-900">
                <i class="ri-external-link-line text-[1.1rem] leading-none text-slate-brand group-hover:text-navy-900"></i>
                <span>View website</span>
            </a>
        </nav>

        <div class="border-t border-line p-3">
            <div class="flex items-center gap-3 rounded-[12px] px-2 py-2">
                <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-teal-50 font-display text-sm font-semibold text-teal-700">{{ \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper() }}</span>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="truncate text-sm font-semibold text-navy-900">{{ $user->name }}</p>
                    <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="grid size-8 place-items-center rounded-[8px] text-slate-brand transition-colors hover:bg-[#f2f4f6] hover:text-navy-900" aria-label="Sign out" title="Sign out"><i class="ri-logout-box-r-line text-[1.05rem]"></i></button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white/90 px-4 backdrop-blur sm:px-8">
            <button type="button" x-on:click="sidebar = true" class="grid size-9 place-items-center rounded-[10px] border border-line text-navy-900 lg:hidden" aria-label="Open menu"><i class="ri-menu-line"></i></button>
            <h1 class="font-display text-[1.05rem] font-semibold text-navy-900">{{ $title }}</h1>
            <div class="ml-auto flex items-center gap-2 text-sm text-muted">
                <i class="ri-calendar-line"></i> {{ now()->format('D, j M Y') }}
            </div>
        </header>

        <main class="px-4 py-6 sm:px-8 sm:py-8">
            {{ $slot }}
        </main>
    </div>

    {{-- Toasts --}}
    <div x-data="{ items: [] }" @if (session('toast')) x-init="$nextTick(() => $dispatch('toast', { message: @js(session('toast')) }))" @endif x-on:toast.window="const id = Date.now(); items.push({ id, message: $event.detail.message }); setTimeout(() => items = items.filter(i => i.id !== id), 2600)"
         class="pointer-events-none fixed right-4 bottom-4 z-[60] flex flex-col gap-2" aria-live="polite">
        <template x-for="item in items" :key="item.id">
            <div x-transition class="flex items-center gap-2.5 rounded-[12px] bg-navy-900 px-4 py-3 text-sm font-semibold text-white shadow-lg">
                <i class="ri-checkbox-circle-fill text-teal-400"></i><span x-text="item.message"></span>
            </div>
        </template>
    </div>

    @livewireScriptConfig
</body>
</html>

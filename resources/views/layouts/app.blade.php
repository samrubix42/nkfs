@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? $title.' | ' : '' }}{{ config('site.name') }} - {{ config('site.tagline') }}</title>
    <meta name="description" content="{{ $description ?? 'NKFS FinVision, Kolkata: AMFI registered mutual fund distributor and IRDA registered financial consultant offering wealth management, insurance, loans, banking cost optimisation and MSME consultancy.' }}">
    <meta name="theme-color" content="#0d3360">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mark.png') }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    @include('partials.header')

    <main id="main">
        {{ $slot }}
    </main>

    @include('partials.footer')

    <x-enquiry-modal />

    <a href="{{ config('site.contact.whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed right-4 bottom-4 z-40 flex items-center gap-2 rounded-[12px] bg-[#1f9d55] px-4 py-3 text-sm font-semibold text-white shadow-md transition-colors hover:bg-[#188247]">
        <x-ri name="si-whatsapp" class="size-5" /> <span class="hidden sm:inline">WhatsApp us</span>
    </a>
    @livewireScriptConfig
</body>
</html>

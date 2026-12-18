@props(['class' => 'h-12 sm:h-14'])
<a href="{{ page_url('home') }}" wire:navigate class="inline-flex shrink-0 items-center" aria-label="{{ config('site.name') }} home">
    <img src="{{ asset('images/logo.png') }}" alt="NKFS Fin Vision by NK Financial Services" width="640" height="271" @class(['w-auto', $class])>
</a>

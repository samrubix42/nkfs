@props(['eyebrow' => null, 'title', 'center' => false, 'light' => false])
<div @class(['reveal max-w-2xl', 'mx-auto text-center' => $center])>
    @if ($eyebrow)
        <span @class(['kicker', 'text-teal-400' => $light])>{{ $eyebrow }}</span>
    @endif
    <h2 @class(['mt-3 t-h2 font-bold', 'text-white' => $light, 'text-navy-900' => ! $light])>{!! $title !!}</h2>
    @if ($slot->isNotEmpty())
        <p @class(['mt-4 t-lead', 'text-white/75' => $light, 'text-muted' => ! $light])>{{ $slot }}</p>
    @endif
</div>

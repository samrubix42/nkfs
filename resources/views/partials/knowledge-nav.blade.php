{{-- Links between the Knowledge & Workshop pages. --}}
<section class="bg-paper py-14 sm:py-20">
    <div class="container-x">
        <x-section-heading eyebrow="Knowledge &amp; workshop" title="Keep exploring" />
        <ul class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['knowledge', 'lucide-graduation-cap', 'Knowledge Centre', 'Articles and downloadable financial resources.'],
                ['news', 'lucide-calendar-check', 'News & Workshops', 'Awareness sessions for employees, MSMEs and communities.'],
                ['videos', 'si-youtube', 'Videos', 'Explainers on investing, insurance and banking.'],
            ] as [$route, $icon, $title, $text])
                <li class="reveal">
                    <a href="{{ page_url($route) }}" wire:navigate @class([
                        'group flex h-full items-start gap-4 rounded-[var(--radius-card)] border p-6 transition-colors',
                        'border-navy-900 bg-navy-900 text-white' => $current === $route,
                        'border-line bg-white hover:border-teal-500/40' => $current !== $route,
                    ]) @if ($current === $route) aria-current="page" @endif>
                        <span @class(['grid size-12 shrink-0 place-items-center rounded-[14px]', 'bg-teal-500 text-white' => $current === $route, 'bg-teal-50 text-teal-600' => $current !== $route])><x-ri :name="$icon" class="size-6" /></span>
                        <span class="flex-1">
                            <span @class(['block t-h3 font-semibold', 'text-navy-900' => $current !== $route])>{{ $title }}</span>
                            <span @class(['mt-1 block text-[0.95rem]', 'text-white/70' => $current === $route, 'text-muted' => $current !== $route])>{{ $text }}</span>
                        </span>
                        @if ($current !== $route)<x-ri name="lucide-arrow-right" class="mt-1 size-5 shrink-0 text-teal-600 transition-transform group-hover:translate-x-1" />@endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

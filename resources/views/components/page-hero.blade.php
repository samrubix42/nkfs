@props(['eyebrow', 'title', 'crumb'])
<section class="pt-6 sm:pt-8">
    <div class="container-x">
        <div class="grid gap-8 rounded-[32px] bg-paper px-6 py-12 sm:px-12 sm:py-16 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <nav class="flex items-center gap-2 text-sm text-muted" aria-label="Breadcrumb">
                    <a href="{{ page_url('home') }}" class="hover:text-navy-900 hover:underline">Home</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-navy-900">{{ $crumb }}</span>
                </nav>
                <span class="kicker mt-8">{{ $eyebrow }}</span>
                <h1 class="mt-3 t-h1 font-bold text-navy-900">{!! $title !!}</h1>
            </div>
            @if ($slot->isNotEmpty())
                <p class="self-end t-lead text-muted lg:col-span-4">{{ $slot }}</p>
            @endif
        </div>
    </div>
</section>

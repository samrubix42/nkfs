{{-- Heading, status tabs, search and export for a LeadTable page. --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h2 class="font-display text-[1.5rem] font-bold text-navy-900">{{ $heading }}</h2>
        <p class="mt-1 text-sm text-muted">{{ $sub }}</p>
    </div>
    <a href="{{ route('admin.export', $export) }}" class="a-btn-ghost self-start sm:self-auto"><i class="ri-download-2-line"></i> Export CSV</a>
</div>

<div class="mt-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
    <nav class="flex gap-1 overflow-x-auto rounded-[12px] border border-line bg-white p-1" aria-label="Filter by status">
        @foreach (['' => 'All'] + $statuses as $key => $label)
            <button type="button" wire:click="$set('status', '{{ $key }}')" wire:key="tab-{{ $key ?: 'all' }}" @class([
                'flex items-center gap-2 rounded-[9px] px-3 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors',
                'bg-navy-900 text-white' => $status === $key,
                'text-muted hover:bg-[#f2f4f6] hover:text-navy-900' => $status !== $key,
            ])>
                {{ $label }}
                <span @class(['rounded-full px-1.5 text-[0.7rem] tabular-nums', 'bg-white/15' => $status === $key, 'bg-[#eef1f3]' => $status !== $key])>{{ $counts[$key] ?? 0 }}</span>
            </button>
        @endforeach
    </nav>
    <div class="relative lg:w-80">
        <i class="ri-search-line pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-brand"></i>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $placeholder }}" class="a-input pl-9" aria-label="Search">
        <i wire:loading wire:target="search" class="ri-loader-4-line absolute top-1/2 right-3 -translate-y-1/2 animate-spin text-slate-brand"></i>
    </div>
</div>

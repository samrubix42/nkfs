<div>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-[1.5rem] font-bold text-navy-900">Services</h2>
            <p class="mt-1 text-sm text-muted">Core and consultancy services shown on the website, menu and footer.</p>
        </div>
        <a href="{{ route('admin.services.create', $type ? ['type' => $type] : []) }}" class="a-btn-primary self-start sm:self-auto"><i class="ri-add-line"></i> New service</a>
    </div>

    <div class="mt-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <nav class="flex gap-1 overflow-x-auto rounded-[12px] border border-line bg-white p-1" aria-label="Filter by type">
            @foreach (['' => 'All'] + $types as $key => $label)
                <button type="button" wire:click="$set('type', '{{ $key }}')" wire:key="tab-{{ $key ?: 'all' }}" @class([
                    'flex items-center gap-2 rounded-[9px] px-3 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors',
                    'bg-navy-900 text-white' => $type === $key,
                    'text-muted hover:bg-[#f2f4f6] hover:text-navy-900' => $type !== $key,
                ])>
                    {{ $label }}
                    <span @class(['rounded-full px-1.5 text-[0.7rem] tabular-nums', 'bg-white/15' => $type === $key, 'bg-[#eef1f3]' => $type !== $key])>{{ $counts[$key] ?? 0 }}</span>
                </button>
            @endforeach
        </nav>
        <div class="relative lg:w-80">
            <i class="ri-search-line pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-brand"></i>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search title or slug" class="a-input pl-9" aria-label="Search">
            <i wire:loading wire:target="search" class="ri-loader-4-line absolute top-1/2 right-3 -translate-y-1/2 animate-spin text-slate-brand"></i>
        </div>
    </div>

    <div class="a-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px]">
                <thead class="border-b border-line bg-[#fafbfc]">
                    <tr>
                        <th class="a-th">Service</th>
                        <th class="a-th">Type</th>
                        <th class="a-th">Order</th>
                        <th class="a-th">Status</th>
                        <th class="a-th">Updated</th>
                        <th class="a-th"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($rows as $row)
                        <tr wire:key="service-{{ $row->id }}" class="transition-colors hover:bg-[#fafbfc]">
                            <td class="a-td">
                                <a href="{{ route('admin.services.edit', $row) }}" class="flex items-center gap-3 text-left">
                                    <span class="grid size-9 shrink-0 place-items-center overflow-hidden rounded-[9px] bg-teal-50 text-teal-600">
                                        @if ($row->image_url)
                                            <img src="{{ $row->image_url }}" alt="" class="size-full object-cover">
                                        @else
                                            <x-ri :name="$row->icon ?: 'lucide-briefcase-business'" class="size-4" />
                                        @endif
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold text-navy-900 hover:underline">{{ $row->title }}</span>
                                        <span class="block truncate font-mono text-xs text-muted">/{{ $row->slug }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="a-td text-muted">{{ $row->type_label }}</td>
                            <td class="a-td tabular-nums text-muted">{{ $row->sort_order }}</td>
                            <td class="a-td">
                                <button type="button" wire:click="toggleActive({{ $row->id }})" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="Show {{ $row->title }} on the website" @class([
                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition-colors',
                                    'bg-emerald-50 text-emerald-700 ring-emerald-600/20' => $row->is_active,
                                    'bg-slate-100 text-slate-600 ring-slate-500/20' => ! $row->is_active,
                                ])>
                                    <span class="size-1.5 rounded-full bg-current"></span>{{ $row->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </td>
                            <td class="a-td whitespace-nowrap text-muted">{{ $row->updated_at->format('j M Y') }}</td>
                            <td class="a-td">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($row->is_active)
                                        <a href="{{ $row->url() }}" target="_blank" class="grid size-8 place-items-center rounded-[8px] text-slate-brand hover:bg-[#f2f4f6] hover:text-navy-900" aria-label="View {{ $row->title }} on the website" title="View on website"><i class="ri-external-link-line"></i></a>
                                    @endif
                                    <a href="{{ route('admin.services.edit', $row) }}" class="grid size-8 place-items-center rounded-[8px] text-slate-brand hover:bg-[#f2f4f6] hover:text-navy-900" aria-label="Edit {{ $row->title }}" title="Edit"><i class="ri-pencil-line"></i></a>
                                    <button type="button" wire:click="confirmDelete({{ $row->id }})" class="grid size-8 place-items-center rounded-[8px] text-red-500 hover:bg-red-50 hover:text-red-600" aria-label="Delete {{ $row->title }}" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">@include('partials.admin.empty', ['icon' => 'ri-briefcase-4-line', 'text' => $search || $type ? 'No services match your filters.' : 'No services yet. Click “New service” to add the first one.'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rows->hasPages())
            <div class="border-t border-line px-4 py-3">{{ $rows->links() }}</div>
        @endif
    </div>

    @if ($deleting)
        @include('partials.admin.confirm-delete', [
            'title' => 'Delete this service?',
            'text' => '“'.$deleting->title.'” will be removed from the website, menu and footer. This cannot be undone.',
            'confirm' => 'delete',
            'cancel' => 'cancelDelete',
        ])
    @endif
</div>

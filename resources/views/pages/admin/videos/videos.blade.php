<div>
    <div>
        <h2 class="font-display text-[1.5rem] font-bold text-navy-900">Videos</h2>
        <p class="mt-1 text-sm text-muted">YouTube videos shown on the website’s Videos page. Only active videos are visible.</p>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Add / edit form --}}
        <form wire:submit="save" class="a-card h-fit space-y-5 p-6 lg:order-last">
            <h3 class="flex items-center gap-2 font-display font-semibold text-navy-900">
                <i class="{{ $editingId ? 'ri-pencil-line' : 'ri-add-line' }} text-slate-brand"></i> {{ $editingId ? 'Edit video' : 'Add video' }}
            </h3>
            <div>
                <label for="title" class="a-label">Title</label>
                <input id="title" wire:model="title" @class(['a-input', 'field-error' => $errors->has('title')])>
                @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="link" class="a-label">YouTube link</label>
                <input id="link" type="url" wire:model.live.debounce.400ms="link" placeholder="https://www.youtube.com/watch?v=..." @class(['a-input', 'field-error' => $errors->has('link')])>
                @error('link')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                @if ($previewId)
                    <img src="https://i.ytimg.com/vi/{{ $previewId }}/hqdefault.jpg" alt="" class="mt-3 aspect-video w-full rounded-[10px] border border-line object-cover">
                @endif
            </div>
            <div>
                <label for="sort_order" class="a-label">Order <span class="font-normal text-muted">(lower shows first)</span></label>
                <input id="sort_order" type="number" min="0" wire:model="sort_order" @class(['a-input', 'field-error' => $errors->has('sort_order')])>
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <label class="flex cursor-pointer items-center justify-between gap-3">
                <span>
                    <span class="block text-sm font-semibold text-navy-900">Active</span>
                    <span class="block text-xs text-muted">Show this video on the website</span>
                </span>
                <input type="checkbox" wire:model="is_active" class="size-4 accent-teal-600">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="a-btn-primary flex-1" wire:loading.attr="disabled" wire:target="save">
                    <i class="ri-save-line"></i> {{ $editingId ? 'Save changes' : 'Add video' }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="cancelEdit" class="a-btn-ghost">Cancel</button>
                @endif
            </div>
        </form>

        {{-- List --}}
        <div class="a-card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px]">
                    <thead class="border-b border-line bg-[#fafbfc]">
                        <tr>
                            <th class="a-th">Video</th>
                            <th class="a-th">Order</th>
                            <th class="a-th">Status</th>
                            <th class="a-th"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($rows as $row)
                            <tr wire:key="video-{{ $row->id }}" @class(['transition-colors hover:bg-[#fafbfc]', 'bg-teal-50/40' => $editingId === $row->id])>
                                <td class="a-td">
                                    <div class="flex items-center gap-3">
                                        <span class="block aspect-video w-24 shrink-0 overflow-hidden rounded-[8px] bg-[#f2f4f6]">
                                            @if ($row->thumbnail_url)
                                                <img src="{{ $row->thumbnail_url }}" alt="" loading="lazy" class="size-full object-cover">
                                            @endif
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-semibold text-navy-900">{{ $row->title }}</span>
                                            <a href="{{ $row->link }}" target="_blank" rel="noopener" class="block truncate font-mono text-xs text-muted hover:underline">{{ $row->link }}</a>
                                        </span>
                                    </div>
                                </td>
                                <td class="a-td tabular-nums text-muted">{{ $row->sort_order }}</td>
                                <td class="a-td">
                                    <button type="button" wire:click="toggleActive({{ $row->id }})" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="Show {{ $row->title }} on the website" @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition-colors',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20' => $row->is_active,
                                        'bg-slate-100 text-slate-600 ring-slate-500/20' => ! $row->is_active,
                                    ])>
                                        <span class="size-1.5 rounded-full bg-current"></span>{{ $row->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="a-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" wire:click="edit({{ $row->id }})" class="grid size-8 place-items-center rounded-[8px] text-slate-brand hover:bg-[#f2f4f6] hover:text-navy-900" aria-label="Edit {{ $row->title }}" title="Edit"><i class="ri-pencil-line"></i></button>
                                        <button type="button" wire:click="confirmDelete({{ $row->id }})" class="grid size-8 place-items-center rounded-[8px] text-red-500 hover:bg-red-50 hover:text-red-600" aria-label="Delete {{ $row->title }}" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">@include('partials.admin.empty', ['icon' => 'ri-youtube-line', 'text' => 'No videos yet. Paste a YouTube link in the form to add the first one.'])</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($rows->hasPages())
                <div class="border-t border-line px-4 py-3">{{ $rows->links() }}</div>
            @endif
        </div>
    </div>

    @if ($deleting)
        @include('partials.admin.confirm-delete', [
            'title' => 'Delete this video?',
            'text' => '“'.$deleting->title.'” will be removed from the website. This cannot be undone.',
            'confirm' => 'delete',
            'cancel' => 'cancelDelete',
        ])
    @endif
</div>

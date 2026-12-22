<div>
    <div>
        <h2 class="font-display text-[1.5rem] font-bold text-navy-900">Testimonials</h2>
        <p class="mt-1 text-sm text-muted">Client reviews shown in the home page carousel. Only active testimonials are visible.</p>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Add / edit form --}}
        <form wire:submit="save" class="a-card h-fit space-y-5 p-6 lg:order-last">
            <h3 class="flex items-center gap-2 font-display font-semibold text-navy-900">
                <i class="{{ $editingId ? 'ri-pencil-line' : 'ri-add-line' }} text-slate-brand"></i> {{ $editingId ? 'Edit testimonial' : 'Add testimonial' }}
            </h3>
            <div>
                <label for="name" class="a-label">Client name</label>
                <input id="name" wire:model="name" placeholder="Mr. A. Sharma" @class(['a-input', 'field-error' => $errors->has('name')])>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="role" class="a-label">Role / company <span class="font-normal text-muted">(optional)</span></label>
                <input id="role" wire:model="role" placeholder="CFO, Company Name, Kolkata" @class(['a-input', 'field-error' => $errors->has('role')])>
                @error('role')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div x-data="{ get length() { return ($wire.quote || '').length } }">
                <label for="quote" class="a-label flex justify-between">Review <span class="font-normal tabular-nums" :class="length > 1000 ? 'text-red-600' : 'text-muted'" x-text="length + '/1000'"></span></label>
                <textarea id="quote" wire:model="quote" rows="5" @class(['a-input h-auto resize-y py-2.5 leading-relaxed', 'field-error' => $errors->has('quote')])></textarea>
                @error('quote')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="sort_order" class="a-label">Order <span class="font-normal text-muted">(lower shows first)</span></label>
                <input id="sort_order" type="number" min="0" wire:model="sort_order" @class(['a-input', 'field-error' => $errors->has('sort_order')])>
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <label class="flex cursor-pointer items-center justify-between gap-3">
                <span>
                    <span class="block text-sm font-semibold text-navy-900">Active</span>
                    <span class="block text-xs text-muted">Show this review on the website</span>
                </span>
                <input type="checkbox" wire:model="is_active" class="size-4 accent-teal-600">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="a-btn-primary flex-1" wire:loading.attr="disabled" wire:target="save">
                    <i class="ri-save-line"></i> {{ $editingId ? 'Save changes' : 'Add testimonial' }}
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
                            <th class="a-th">Client</th>
                            <th class="a-th">Order</th>
                            <th class="a-th">Status</th>
                            <th class="a-th"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($rows as $row)
                            <tr wire:key="testimonial-{{ $row->id }}" @class(['transition-colors hover:bg-[#fafbfc]', 'bg-teal-50/40' => $editingId === $row->id])>
                                <td class="a-td">
                                    <div class="flex items-start gap-3">
                                        <span class="grid size-9 shrink-0 place-items-center rounded-[9px] bg-teal-50 font-display text-sm font-semibold text-teal-700">{{ $row->initial }}</span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-semibold text-navy-900">{{ $row->name }}</span>
                                            @if ($row->role)
                                                <span class="block truncate text-xs text-muted">{{ $row->role }}</span>
                                            @endif
                                            <span class="mt-1 line-clamp-2 block max-w-md text-sm text-muted">“{{ $row->quote }}”</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="a-td tabular-nums text-muted">{{ $row->sort_order }}</td>
                                <td class="a-td">
                                    <button type="button" wire:click="toggleActive({{ $row->id }})" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="Show {{ $row->name }}’s review on the website" @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition-colors',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20' => $row->is_active,
                                        'bg-slate-100 text-slate-600 ring-slate-500/20' => ! $row->is_active,
                                    ])>
                                        <span class="size-1.5 rounded-full bg-current"></span>{{ $row->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="a-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" wire:click="edit({{ $row->id }})" class="grid size-8 place-items-center rounded-[8px] text-slate-brand hover:bg-[#f2f4f6] hover:text-navy-900" aria-label="Edit {{ $row->name }}" title="Edit"><i class="ri-pencil-line"></i></button>
                                        <button type="button" wire:click="confirmDelete({{ $row->id }})" class="grid size-8 place-items-center rounded-[8px] text-red-500 hover:bg-red-50 hover:text-red-600" aria-label="Delete {{ $row->name }}" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">@include('partials.admin.empty', ['icon' => 'ri-chat-quote-line', 'text' => 'No testimonials yet. Use the form to add the first review.'])</td></tr>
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
            'title' => 'Delete this testimonial?',
            'text' => 'The review from “'.$deleting->name.'” will be removed from the website. This cannot be undone.',
            'confirm' => 'delete',
            'cancel' => 'cancelDelete',
        ])
    @endif
</div>

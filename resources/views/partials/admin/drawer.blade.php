{{-- Slide-over detail panel for a LeadTable record. Expects $record, $statuses, $title, $fields, $message, $whatsapp. --}}
<div class="fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="drawer-title" x-data x-on:keydown.escape.window="$wire.close()" wire:key="drawer-{{ $record->id }}">
    <div class="absolute inset-0 bg-navy-950/30" wire:click="close"></div>
    <aside class="absolute inset-y-0 right-0 flex w-full max-w-md flex-col bg-white shadow-2xl">
        <header class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
            <div class="min-w-0">
                <p class="font-mono text-xs text-muted">#{{ str_pad($record->id, 4, '0', STR_PAD_LEFT) }}</p>
                <h2 id="drawer-title" class="mt-1 truncate font-display text-lg font-semibold text-navy-900">{{ $title }}</h2>
            </div>
            <button type="button" wire:click="close" class="grid size-9 shrink-0 place-items-center rounded-[10px] border border-line text-navy-900 hover:border-slate-brand" aria-label="Close"><i class="ri-close-line"></i></button>
        </header>

        <div class="flex-1 space-y-6 overflow-y-auto px-6 py-6">
            {{-- Status --}}
            <div>
                <p class="a-label">Status</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($statuses as $key => $label)
                        <button type="button" wire:click="setStatus({{ $record->id }}, '{{ $key }}')" @class([
                            'flex items-center gap-2 rounded-[10px] border px-3 py-2 text-sm font-semibold transition-colors',
                            'border-navy-900 bg-navy-900 text-white' => $record->status === $key,
                            'border-line text-navy-900 hover:border-slate-brand' => $record->status !== $key,
                        ])>
                            <span class="status-{{ $key }} size-2 rounded-full !bg-current"></span>{{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Details --}}
            <dl class="divide-y divide-line rounded-[12px] border border-line">
                @foreach ($fields as [$icon, $label, $value, $href])
                    <div class="flex items-start gap-3 px-4 py-3">
                        <i class="{{ $icon }} mt-0.5 text-slate-brand"></i>
                        <dt class="w-20 shrink-0 text-sm text-muted">{{ $label }}</dt>
                        <dd class="min-w-0 flex-1 text-sm font-medium break-words text-navy-900">
                            @if ($value && $href)
                                <a href="{{ $href }}" class="hover:text-teal-600 hover:underline">{{ $value }}</a>
                            @else
                                {{ $value ?: '—' }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>

            {{-- Message --}}
            <div>
                <p class="a-label">Message</p>
                <div class="rounded-[12px] bg-[#f6f7f9] px-4 py-3 text-sm leading-relaxed whitespace-pre-line text-navy-900">{{ $message ?: 'No message provided.' }}</div>
            </div>

            {{-- Notes --}}
            <form wire:submit="saveNotes">
                <label for="notes" class="a-label">Internal notes</label>
                <textarea id="notes" wire:model="notes" rows="4" placeholder="Call outcome, follow-up date..." class="a-input h-auto resize-none py-2.5 leading-relaxed"></textarea>
                @error('notes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                <button type="submit" class="a-btn-ghost mt-2" wire:loading.attr="disabled" wire:target="saveNotes"><i class="ri-save-line"></i> Save notes</button>
            </form>
        </div>

        <footer class="flex items-center gap-2 border-t border-line px-6 py-4">
            <a href="tel:{{ $record->phone }}" class="a-btn-primary flex-1"><i class="ri-phone-line"></i> Call</a>
            @if ($whatsapp)
                <a href="https://wa.me/{{ strlen($whatsapp) === 10 ? '91'.$whatsapp : $whatsapp }}" target="_blank" rel="noopener" class="a-btn-ghost flex-1"><i class="ri-whatsapp-line"></i> WhatsApp</a>
            @endif
            <button type="button" wire:click="delete({{ $record->id }})" wire:confirm="Delete this record permanently?" class="a-btn-danger !px-3" aria-label="Delete"><i class="ri-delete-bin-line"></i></button>
        </footer>
    </aside>
</div>

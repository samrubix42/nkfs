{{-- Delete confirmation modal. Expects $title, $text, $confirm (Livewire action) and $cancel (Livewire action). --}}
<div class="fixed inset-0 z-[55] flex items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-text"
     x-data x-init="$nextTick(() => $refs.cancel.focus())" x-on:keydown.escape.window="$wire.{{ $cancel }}()">
    <div class="absolute inset-0 bg-navy-950/40" wire:click="{{ $cancel }}"></div>
    <div class="relative w-full max-w-md rounded-[18px] bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-4">
            <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-red-50 text-xl text-red-600"><i class="ri-delete-bin-line"></i></span>
            <div class="min-w-0">
                <h2 id="confirm-title" class="font-display text-lg font-semibold text-navy-900">{{ $title }}</h2>
                <p id="confirm-text" class="mt-1.5 text-sm leading-relaxed text-muted">{{ $text }}</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" x-ref="cancel" wire:click="{{ $cancel }}" class="a-btn-ghost">Cancel</button>
            <button type="button" wire:click="{{ $confirm }}" wire:loading.attr="disabled" wire:target="{{ $confirm }}" class="a-btn !border-red-600 !bg-red-600 !text-white hover:!bg-red-700">
                <span wire:loading.remove wire:target="{{ $confirm }}">Delete</span>
                <span wire:loading wire:target="{{ $confirm }}">Deleting...</span>
            </button>
        </div>
    </div>
</div>

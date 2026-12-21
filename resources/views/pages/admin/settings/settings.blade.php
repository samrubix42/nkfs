<form wire:submit="save" class="max-w-3xl space-y-6">
    <div>
        <h2 class="font-display text-[1.5rem] font-bold text-navy-900">Site settings</h2>
        <p class="mt-1 text-sm text-muted">Contact details and links shown in the header, footer, contact page and buttons across the website.</p>
    </div>

    @foreach ($groups as $group => $fields)
        <section class="a-card" wire:key="group-{{ $group }}">
            <div class="border-b border-line px-6 py-4">
                <h3 class="font-display font-semibold text-navy-900">{{ $group }}</h3>
            </div>
            <div class="grid gap-5 p-6 sm:grid-cols-2">
                @foreach ($fields as $field)
                    @php $error = 'values.'.$field['name']; @endphp
                    <div wire:key="setting-{{ $field['name'] }}">
                        <label for="{{ $field['name'] }}" class="a-label">{{ $field['label'] }} @unless ($field['required'])<span class="font-normal text-muted">(optional)</span>@endunless</label>
                        <input id="{{ $field['name'] }}" type="{{ $field['type'] }}" wire:model="values.{{ $field['name'] }}" @class(['a-input', 'field-error' => $errors->has($error)])>
                        @if ($field['hint'])<p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $field['hint'] }}</p>@endif
                        @error($error)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            @if ($group === 'Google Map' && preg_match('#^https://(www\.)?(google\.com/maps|maps\.google\.com/)#',$values['contact__map_embed'] ?? ''))
                <div class="border-t border-line p-6 pt-5">
                    <p class="a-label">Preview</p>
                    <iframe src="{{ $values['contact__map_embed'] }}" title="Map preview" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="h-64 w-full rounded-[12px] border border-line"></iframe>
                </div>
            @endif
        </section>
    @endforeach

    <div class="flex items-center justify-between gap-4">
        <p class="text-xs text-muted">Call and WhatsApp buttons use these numbers automatically.</p>
        <button type="submit" class="a-btn-primary" wire:loading.attr="disabled" wire:target="save">
            <span wire:loading.remove wire:target="save">Save settings</span>
            <span wire:loading wire:target="save">Saving...</span>
        </button>
    </div>
</form>

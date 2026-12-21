@assets
    <script src="{{ asset('tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
@endassets

<form wire:submit="save" class="mx-auto max-w-6xl">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="{{ route('admin.services') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-muted hover:text-navy-900"><i class="ri-arrow-left-line"></i> All services</a>
            <h2 class="mt-2 font-display text-[1.5rem] font-bold text-navy-900">{{ $service ? 'Edit service' : 'New service' }}</h2>
            @if ($service)
                <p class="mt-1 text-sm text-muted">Last updated {{ $service->updated_at->format('j M Y, g:i A') }}</p>
            @endif
        </div>
        @if ($service?->is_active)
            <a href="{{ $service->url() }}" target="_blank" class="a-btn-ghost self-start sm:self-auto"><i class="ri-external-link-line"></i> View on website</a>
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Main column --}}
        <div class="space-y-6 lg:col-span-2">
            <section class="a-card space-y-5 p-6">
                <div>
                    <label for="title" class="a-label">Title</label>
                    <input id="title" wire:model.blur="title" @class(['a-input', 'field-error' => $errors->has('title')])>
                    @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="a-label">Slug</label>
                    <div @class(['field-group !h-10 !rounded-[10px] !shadow-none', 'field-error' => $errors->has('slug')])>
                        <span class="flex items-center border-r border-line bg-[#fafbfc] px-3 font-mono text-xs whitespace-nowrap text-muted">/{{ $type === 'consultancy' ? 'consultancy-services' : 'core-services' }}/</span>
                        <input id="slug" wire:model.blur="slug" class="min-w-0 flex-1 bg-transparent px-3 font-mono text-sm text-ink focus:outline-none">
                    </div>
                    @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="excerpt" class="a-label">Short description <span class="font-normal text-muted">(cards and page intro)</span></label>
                    <textarea id="excerpt" wire:model="excerpt" rows="3" @class(['a-input h-auto resize-y py-2.5 leading-relaxed', 'field-error' => $errors->has('excerpt')])></textarea>
                    @error('excerpt')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="a-card p-6">
                <label for="content" class="a-label">Content</label>
                <div wire:ignore x-data="richEditor({
                    property: 'content',
                    baseUrl: @js(asset('tinymce')),
                    uploadUrl: @js(route('admin.editor.images')),
                    contentCss: [@js('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@600;700&display=swap'), @js(Vite::asset('resources/css/app.css'))],
                    draftKey: @js('service-'.($service?->id ?? 'new')),
                })">
                    <textarea id="content" x-ref="editor" class="a-input h-[560px]"></textarea>
                </div>
                <p class="mt-2 text-xs text-muted">Use Heading 2 for sections and Heading 3 for sub-points; numbered lists show as steps. Drag, paste or upload images straight into the editor. Drafts autosave in this browser (Restore draft button).</p>
                @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </section>

            <section class="a-card space-y-5 p-6">
                <h3 class="flex items-center gap-2 font-display font-semibold text-navy-900"><i class="ri-search-eye-line text-slate-brand"></i> SEO</h3>
                <div x-data="{ get length() { return ($wire.meta_title || '').length } }">
                    <label for="meta_title" class="a-label flex justify-between">Meta title <span class="font-normal tabular-nums" :class="length > 60 ? 'text-amber-600' : 'text-muted'" x-text="length + '/60'"></span></label>
                    <input id="meta_title" wire:model="meta_title" placeholder="Defaults to the title" @class(['a-input', 'field-error' => $errors->has('meta_title')])>
                    @error('meta_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ get length() { return ($wire.meta_description || '').length } }">
                    <label for="meta_description" class="a-label flex justify-between">Meta description <span class="font-normal tabular-nums" :class="length > 160 ? 'text-amber-600' : 'text-muted'" x-text="length + '/160'"></span></label>
                    <textarea id="meta_description" wire:model="meta_description" rows="3" placeholder="Defaults to the short description" @class(['a-input h-auto resize-y py-2.5 leading-relaxed', 'field-error' => $errors->has('meta_description')])></textarea>
                    @error('meta_description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </section>
        </div>

        {{-- Side column --}}
        <div class="space-y-6">
            <section class="a-card space-y-5 p-6">
                <div>
                    <label for="type" class="a-label">Type</label>
                    <select id="type" wire:model.live="type" @class(['a-input', 'field-error' => $errors->has('type')])>
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center justify-between gap-3 rounded-[10px] border border-line px-3 py-2.5">
                    <span>
                        <span class="block text-sm font-semibold text-navy-900">Active</span>
                        <span class="block text-xs text-muted">Show on the website</span>
                    </span>
                    <input type="checkbox" wire:model="is_active" class="size-4 rounded accent-teal-500">
                </label>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="icon" class="a-label">Icon</label>
                        <input id="icon" wire:model="icon" list="service-icons" placeholder="ri-bank-line" @class(['a-input', 'field-error' => $errors->has('icon')])>
                        <datalist id="service-icons">
                            @foreach ($icons as $option)
                                <option value="{{ $option }}"></option>
                            @endforeach
                        </datalist>
                        @error('icon')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sort_order" class="a-label">Order</label>
                        <input id="sort_order" type="number" min="0" wire:model="sort_order" @class(['a-input', 'field-error' => $errors->has('sort_order')])>
                        @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="a-card p-6">
                <p class="a-label">Image</p>
                <div class="overflow-hidden rounded-[12px] border border-line">
                    @if ($preview)
                        <img src="{{ $preview }}" alt="" class="aspect-[16/10] w-full object-cover">
                    @else
                        <div class="grid aspect-[16/10] place-items-center bg-[#f6f7f9] text-sm text-muted"><span><i class="ri-image-line"></i> No image</span></div>
                    @endif
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <label class="a-btn-ghost flex-1 cursor-pointer !h-9 !text-xs">
                        <i class="ri-upload-2-line"></i> <span wire:loading.remove wire:target="image">Upload</span><span wire:loading wire:target="image">Uploading...</span>
                        <input type="file" wire:model="image" accept="image/*" class="sr-only">
                    </label>
                    @if ($preview)
                        <button type="button" wire:click="$set('removeImage', true); $set('image', null)" class="a-btn-danger !h-9 !px-3 !text-xs" aria-label="Remove image"><i class="ri-delete-bin-line"></i></button>
                    @endif
                </div>
                <p class="mt-1.5 text-xs text-muted">JPG, PNG or WebP, max 2 MB.</p>
                @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </section>
        </div>
    </div>

    {{-- Action bar --}}
    <div class="sticky bottom-0 z-20 mt-6 -mx-4 flex items-center justify-between gap-2 border-t border-line bg-white/95 px-4 py-3 backdrop-blur sm:-mx-8 sm:px-8">
        @if ($service)
            <button type="button" wire:click="$set('confirmingDelete', true)" class="a-btn-danger"><i class="ri-delete-bin-line"></i> Delete</button>
        @else
            <span></span>
        @endif
        <div class="flex gap-2">
            <a href="{{ route('admin.services') }}" class="a-btn-ghost">Cancel</a>
            <button type="submit" class="a-btn-primary" wire:loading.attr="disabled" wire:target="save, image">
                <span wire:loading.remove wire:target="save">{{ $service ? 'Save changes' : 'Create service' }}</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
        </div>
    </div>

    @if ($confirmingDelete && $service)
        @include('partials.admin.confirm-delete', [
            'title' => 'Delete this service?',
            'text' => '“'.$service->title.'” will be removed from the website, menu and footer. This cannot be undone.',
            'confirm' => 'delete',
            'cancel' => 'cancelDelete',
        ])
    @endif
</form>

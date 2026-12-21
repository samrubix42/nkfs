<?php

use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/*
 | Create (/admin/services/create) and edit (/admin/services/{service}/edit) page for a service.
 */
new #[Layout('layouts::admin')] class extends Component
{
    use WithFileUploads;

    public ?Service $service = null;

    /** Set once the slug is typed by hand, so the title stops overwriting it. */
    public bool $slugTouched = false;

    public bool $confirmingDelete = false;

    public string $type = 'core';

    public string $title = '';

    public string $slug = '';

    public string $icon = '';

    public string $excerpt = '';

    public string $content = '';

    public string $meta_title = '';

    public string $meta_description = '';

    public bool $is_active = true;

    public int $sort_order = 0;

    public bool $removeImage = false;

    /** @var TemporaryUploadedFile|null */
    public $image = null;

    public function mount(?Service $service = null): void
    {
        if (! $service?->exists) {
            $this->type = array_key_exists((string) request('type'), Service::TYPES) ? request('type') : 'core';
            $this->sort_order = (int) Service::ofType($this->type)->max('sort_order') + 1;

            return;
        }

        $this->service = $service;
        $this->slugTouched = true;
        $this->fill($service->only(['type', 'title', 'slug', 'is_active', 'sort_order']));
        $this->fill(collect($service->only(['icon', 'excerpt', 'content', 'meta_title', 'meta_description']))->map(fn ($value) => (string) $value)->all());
    }

    public function updatedTitle(): void
    {
        if (! $this->slugTouched) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function updatedSlug(): void
    {
        $this->slugTouched = true;
        $this->slug = Str::slug($this->slug);
    }

    public function save(): void
    {
        $data = $this->validate([
            'type' => ['required', Rule::in(array_keys(Service::TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('services', 'slug')->ignore($this->service?->id)],
            'icon' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $service = $this->service ?? new Service;
        $attributes = collect($data)->except('image')->map(fn ($value) => $value === '' ? null : $value)->all();

        if ($this->image || $this->removeImage) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $attributes['image'] = $this->image?->store('services', 'public');
        }

        $service->fill($attributes)->save();

        session()->flash('toast', $this->service ? 'Service updated' : 'Service created');
        $this->redirectRoute('admin.services');
    }

    public function cancelDelete(): void
    {
        $this->confirmingDelete = false;
    }

    public function delete(): void
    {
        $this->service?->delete();

        session()->flash('toast', 'Service deleted');
        $this->redirectRoute('admin.services');
    }

    public function render(): View
    {
        $preview = $this->image?->isPreviewable() ? $this->image->temporaryUrl() : ($this->removeImage ? null : $this->service?->image_url);

        return $this->view([
            'types' => Service::TYPES,
            'icons' => Service::query()->whereNotNull('icon')->distinct()->orderBy('icon')->pluck('icon'),
            'preview' => $preview,
        ])->title($this->service ? 'Edit service' : 'New service');
    }
};

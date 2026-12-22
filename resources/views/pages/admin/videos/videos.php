<?php

use App\Models\Video;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/*
 | YouTube videos shown on the public /videos page: add, edit, hide and delete.
 */
new #[Layout('layouts::admin')] #[Title('Videos')] class extends Component
{
    use WithPagination;

    /** Video being edited in the form (null while adding a new one). */
    public ?int $editingId = null;

    /** Video waiting for delete confirmation. */
    public ?int $deletingId = null;

    public string $title = '';

    public string $link = '';

    public bool $is_active = true;

    public int $sort_order = 0;

    public function mount(): void
    {
        $this->resetForm();
    }

    public function with(): array
    {
        return [
            'rows' => $this->rows(),
            'deleting' => $this->deletingId ? Video::find($this->deletingId) : null,
            'previewId' => Video::youtubeId($this->link),
        ];
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'link' => ['required', 'string', 'max:255', function (string $attribute, mixed $value, Closure $fail) {
                if (! Video::youtubeId($value)) {
                    $fail('Enter a valid YouTube video link.');
                }
            }],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['link'] = trim($data['link']);

        $video = $this->editingId ? Video::findOrFail($this->editingId) : new Video;
        $video->fill($data)->save();

        $this->dispatch('toast', message: $this->editingId ? 'Video updated' : 'Video added');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $video = Video::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $video->id;
        $this->fill($video->only(['title', 'link', 'is_active', 'sort_order']));
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $video = Video::findOrFail($id);
        $video->update(['is_active' => ! $video->is_active]);

        $this->dispatch('toast', message: $video->is_active ? 'Video is live' : 'Video hidden');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = Video::findOrFail($id)->id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        Video::find($this->deletingId)?->delete();

        if ($this->editingId === $this->deletingId) {
            $this->resetForm();
        }

        $this->deletingId = null;
        $this->dispatch('toast', message: 'Video deleted');
    }

    protected function resetForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->title = '';
        $this->link = '';
        $this->is_active = true;
        $this->sort_order = (int) Video::max('sort_order') + 1;
    }

    protected function rows(): LengthAwarePaginator
    {
        return Video::query()->ordered()->paginate(20);
    }
};

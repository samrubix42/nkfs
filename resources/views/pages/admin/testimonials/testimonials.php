<?php

use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/*
 | Client reviews shown in the home page carousel: add, edit, hide and delete.
 */
new #[Layout('layouts::admin')] #[Title('Testimonials')] class extends Component
{
    use WithPagination;

    /** Testimonial being edited in the form (null while adding a new one). */
    public ?int $editingId = null;

    /** Testimonial waiting for delete confirmation. */
    public ?int $deletingId = null;

    public string $name = '';

    public string $role = '';

    public string $quote = '';

    public bool $is_active = true;

    public int $sort_order = 0;

    public function mount(): void
    {
        $this->resetForm();
    }

    public function with(): array
    {
        return [
            'rows' => Testimonial::query()->ordered()->paginate(20),
            'deleting' => $this->deletingId ? Testimonial::find($this->deletingId) : null,
        ];
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:1000'],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['role'] = $data['role'] === '' ? null : $data['role'];

        $testimonial = $this->editingId ? Testimonial::findOrFail($this->editingId) : new Testimonial;
        $testimonial->fill($data)->save();

        $this->dispatch('toast', message: $this->editingId ? 'Testimonial updated' : 'Testimonial added');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $testimonial->id;
        $this->fill($testimonial->only(['name', 'quote', 'is_active', 'sort_order']));
        $this->role = (string) $testimonial->role;
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        $this->dispatch('toast', message: $testimonial->is_active ? 'Testimonial is live' : 'Testimonial hidden');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = Testimonial::findOrFail($id)->id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        Testimonial::find($this->deletingId)?->delete();

        if ($this->editingId === $this->deletingId) {
            $this->resetForm();
        }

        $this->deletingId = null;
        $this->dispatch('toast', message: 'Testimonial deleted');
    }

    protected function resetForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->role = '';
        $this->quote = '';
        $this->is_active = true;
        $this->sort_order = (int) Testimonial::max('sort_order') + 1;
    }
};

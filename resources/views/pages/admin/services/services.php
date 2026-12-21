<?php

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('Services')] class extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $type = '';

    /** Service waiting for delete confirmation. */
    public ?int $deletingId = null;

    public function with(): array
    {
        $counts = Service::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

        return [
            'rows' => $this->rows(),
            'types' => Service::TYPES,
            'counts' => ['' => $counts->sum()] + collect(Service::TYPES)->map(fn ($label, $key) => $counts[$key] ?? 0)->all(),
            'deleting' => $this->deletingId ? Service::find($this->deletingId) : null,
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => ! $service->is_active]);

        $this->dispatch('toast', message: $service->is_active ? 'Service is live' : 'Service hidden');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = Service::findOrFail($id)->id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        Service::find($this->deletingId)?->delete();

        $this->deletingId = null;
        $this->dispatch('toast', message: 'Service deleted');
    }

    protected function rows(): LengthAwarePaginator
    {
        return Service::query()
            ->ofType($this->type ?: null)
            ->when($this->search !== '', function (Builder $query) {
                $term = '%'.$this->search.'%';
                $query->where(fn (Builder $q) => $q->where('title', 'like', $term)->orWhere('slug', 'like', $term));
            })
            ->orderBy('type')
            ->ordered()
            ->paginate(20);
    }
};

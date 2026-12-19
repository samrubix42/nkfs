<?php

namespace App\Livewire;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Shared list / detail / status logic for the admin enquiries and partner request pages
 * (resources/views/pages/admin/enquiries and .../partners).
 */
abstract class LeadTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(as: 'view', except: null)]
    public ?int $viewing = null;

    public string $notes = '';

    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Columns searched by the search box. */
    abstract protected function searchable(): array;

    public function with(): array
    {
        $model = $this->model();

        return [
            'rows' => $this->rows(),
            'counts' => $this->counts(),
            'record' => $this->record(),
            'statuses' => $model::STATUSES,
        ];
    }

    public function mount(): void
    {
        if ($this->viewing) {
            $this->open($this->viewing);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function open(int $id): void
    {
        $this->viewing = $id;
        $this->notes = (string) $this->record()?->notes;
    }

    public function close(): void
    {
        $this->viewing = null;
        $this->notes = '';
    }

    public function setStatus(int $id, string $status): void
    {
        $model = $this->model();
        abort_unless(array_key_exists($status, $model::STATUSES), 422);

        $model::findOrFail($id)->update(['status' => $status]);
    }

    public function saveNotes(): void
    {
        $this->validate(['notes' => ['nullable', 'string', 'max:5000']]);
        $this->record()?->update(['notes' => $this->notes ?: null]);
        $this->dispatch('toast', message: 'Notes saved');
    }

    public function delete(int $id): void
    {
        $this->model()::findOrFail($id)->delete();

        if ($this->viewing === $id) {
            $this->close();
        }

        $this->dispatch('toast', message: 'Record deleted');
    }

    protected function record(): ?Model
    {
        return $this->viewing ? $this->model()::find($this->viewing) : null;
    }

    protected function rows(): LengthAwarePaginator
    {
        return $this->model()::query()
            ->status($this->status ?: null)
            ->when($this->search !== '', function (Builder $query) {
                $term = '%'.$this->search.'%';
                $query->where(fn (Builder $q) => collect($this->searchable())->each(fn ($col) => $q->orWhere($col, 'like', $term)));
            })
            ->latest()
            ->paginate(15);
    }

    protected function counts(): array
    {
        $model = $this->model();
        $counts = $model::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return ['' => $counts->sum()] + collect($model::STATUSES)->map(fn ($label, $key) => $counts[$key] ?? 0)->all();
    }
}

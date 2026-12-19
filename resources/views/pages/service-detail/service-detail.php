<?php

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/*
 | One template for every core and consultancy service page.
 | Summary comes from config('site.*_services'), long-form copy from config('service_pages').
 */
new class extends Component
{
    public string $slug;

    public string $group = 'services';

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->group = request()->routeIs('consultancy.show') ? 'consultancy' : 'services';

        abort_unless($this->service && config('service_pages.'.$slug), 404);
    }

    #[Computed]
    public function services(): Collection
    {
        return collect(config($this->group === 'consultancy' ? 'site.consultancy_services' : 'site.core_services'));
    }

    #[Computed]
    public function service(): ?array
    {
        return $this->services->firstWhere('slug', $this->slug);
    }

    public function render(): View
    {
        return $this->view([
            'service' => $this->service,
            'page' => config('service_pages.'.$this->slug),
            'groupLabel' => $this->group === 'consultancy' ? 'Consultancy Services' : 'Core Services',
            'related' => $this->services->where('slug', '!=', $this->slug)->take(3)->values(),
        ])->title($this->service['title']);
    }
};

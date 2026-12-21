<?php

use App\Models\Service;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/*
 | One template for every core and consultancy service page, loaded from the services table.
 | /core-services/{slug} shows 'core' services, /consultancy-services/{slug} shows 'consultancy' ones.
 */
new class extends Component
{
    public Service $service;

    public function mount(string $slug): void
    {
        $type = request()->routeIs('consultancy.show') ? 'consultancy' : 'core';

        $this->service = Service::active()->ofType($type)->where('slug', $slug)->firstOrFail();
    }

    public function render(): View
    {
        $service = $this->service;

        return $this->view([
            'groupRoute' => Service::ROUTES[$service->type][0],
            'groupLabel' => $service->type_label,
            'related' => site_services($service->type)->where('id', '!=', $service->id)->take(3),
        ])
            ->title($service->meta_title ?: $service->title)
            ->layoutData(['description' => $service->meta_description ?: $service->excerpt]);
    }
};

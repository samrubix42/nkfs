<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (! function_exists('page_enabled')) {
    /**
     * Whether a named page route is currently registered (see routes/web.php).
     */
    function page_enabled(?string $name): bool
    {
        return $name !== null && Route::has($name);
    }
}

if (! function_exists('page_url')) {
    /**
     * Link to a named page, or "#" while that page's route is switched off.
     * Lets templates link to pages that are not live yet without breaking.
     */
    function page_url(?string $name, ?string $fragment = null, array $params = []): string
    {
        if (! page_enabled($name)) {
            return '#';
        }

        return route($name, $params).($fragment ? '#'.$fragment : '');
    }
}

if (! function_exists('service_url')) {
    /**
     * Link to a core or consultancy service detail page by slug.
     */
    function service_url(string $slug): string
    {
        $group = collect(config('site.consultancy_services'))->contains('slug', $slug) ? 'consultancy' : 'services';

        return page_url($group.'.show', null, ['slug' => $slug]);
    }
}

if (! function_exists('site_menu')) {
    /**
     * The main menu from config('site.menu'), with links resolved.
     *
     * Each item: label, href, enabled (false while its page is off), external,
     * enquiry (opens the pop-up), active, children (same shape).
     */
    function site_menu(): array
    {
        $resolve = function (array $item) use (&$resolve): array {
            $children = $item['children'] ?? [];

            if (isset($item['children_from'])) {
                $children = array_map(fn (array $service) => [
                    'label' => $service['title'],
                    'route' => $item['child_route'] ?? $item['route'],
                    'params' => ['slug' => $service['slug'] ?? Str::slug($service['title'])],
                ], config('site.'.$item['children_from'], []));
            }

            $route = $item['route'] ?? null;
            $external = isset($item['url']);
            $enquiry = ($item['action'] ?? null) === 'enquiry';

            $href = match (true) {
                $external => $item['url'],
                $enquiry => page_url('contact'),
                default => page_url($route, $item['fragment'] ?? null, $item['params'] ?? []),
            };

            $children = array_map($resolve, $children);

            return [
                'label' => $item['label'],
                'icon' => $item['icon'] ?? null,
                'href' => $href,
                'enabled' => $external || $enquiry || $href !== '#',
                'external' => $external,
                'enquiry' => $enquiry,
                'active' => (page_enabled($route) && request()->routeIs($route) && empty($item['fragment'])
                        && (empty($item['params']) || request()->route('slug') === $item['params']['slug']))
                    || (isset($item['child_route']) && request()->routeIs($item['child_route']))
                    || collect($children)->contains('active', true),
                'children' => $children,
            ];
        };

        return array_map($resolve, config('site.menu', []));
    }
}

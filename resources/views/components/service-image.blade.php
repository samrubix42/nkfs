@props(['service'])
{{-- Service card / hero image, or an icon tile when the service has no image. --}}
@if ($service->image_url)
    <img src="{{ $service->image_url }}" alt="" width="800" height="600" loading="lazy" {{ $attributes }}>
@else
    <div {{ $attributes->merge(['class' => 'grid place-items-center bg-teal-50 text-teal-600']) }}>
        <x-ri :name="$service->icon ?: 'lucide-briefcase-business'" class="size-12" />
    </div>
@endif

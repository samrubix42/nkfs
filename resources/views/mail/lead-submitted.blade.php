<x-mail::message>
# {{ $heading }}

Someone just submitted a form on the {{ config('site.name') }} website.

<x-mail::table>
| | |
|:--|:--|
@foreach ($fields as $label => $value)
| **{{ $label }}** | {{ $value ?: '—' }} |
@endforeach
</x-mail::table>

@if ($message)
**Message**

<x-mail::panel>
{{ $message }}
</x-mail::panel>
@endif

<x-mail::button :url="$adminUrl">
Open in admin panel
</x-mail::button>

Received {{ now()->format('j M Y, g:i A') }}
</x-mail::message>

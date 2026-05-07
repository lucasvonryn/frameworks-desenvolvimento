@props([
    'value' => null,
])

@php
    $formatted = $value?->setTimezone(config('app.display_timezone'))?->format('d/m/Y \\à\\s H:i');
@endphp

{{ $formatted ?? '—' }}

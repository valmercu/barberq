@php
    $paths = [
        'orders' =>
            '<rect x="8" y="2.5" width="8" height="4" rx="1.4" />' .
            '<path d="M16 4.5h2.5A1.5 1.5 0 0 1 20 6v13.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19.5V6a1.5 1.5 0 0 1 1.5-1.5H8" />' .
            '<path d="M8.5 12h7M8.5 16h4.5" />',
        'capster' =>
            '<circle cx="6.5" cy="6.5" r="2.6" />' .
            '<circle cx="6.5" cy="17.5" r="2.6" />' .
            '<path d="M8.4 8.4 19.5 19.5M19.5 4.5 8.4 15.6" />',
        'service' =>
            '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4.5A1.5 1.5 0 0 0 3 3.5v6.7a2 2 0 0 0 .6 1.4l7.9 7.9a2.4 2.4 0 0 0 3.4 0l6-6a2.4 2.4 0 0 0 0-3.4Z" />' .
            '<circle cx="7.6" cy="7.6" r="1.15" fill="currentColor" stroke="none" />',
        'schedule' =>
            '<rect x="3.5" y="4.5" width="17" height="16" rx="2.2" />' .
            '<path d="M8 2.5v4M16 2.5v4M3.5 10h17" />' .
            '<path d="M8 14h2M14 14h2M8 17.5h2M14 17.5h2" />',
        'history' =>
            '<path d="M3.5 12a8.5 8.5 0 1 0 2.6-6.1L3.5 8.2" />' .
            '<path d="M3.5 3.6v4.6h4.6" />' .
            '<path d="M12 7.8V12l3 1.9" />',
        'customer' =>
            '<circle cx="12" cy="12" r="8.7" />' .
            '<path d="M3.4 12h17.2" />' .
            '<path d="M12 3.3c2.4 2.3 3.8 5.4 3.8 8.7s-1.4 6.4-3.8 8.7c-2.4-2.3-3.8-5.4-3.8-8.7S9.6 5.6 12 3.3Z" />',
        'logout' =>
            '<path d="M9.5 20.5H5.8A1.8 1.8 0 0 1 4 18.7V5.3a1.8 1.8 0 0 1 1.8-1.8h3.7" />' .
            '<path d="m15.5 16.5 4.5-4.5-4.5-4.5" />' .
            '<path d="M20 12H9" />',
    ];
@endphp

<svg class="bq-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $paths[$name] ?? '' !!}</svg>

@props([
    'href' => '#',
    'image',
    'title',
    'badge' => null,
    'tall' => false,
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'm-photo-tile'.($tall ? ' m-photo-tile--tall' : '')]) }}>
    <img src="{{ $image }}" alt="{{ $title }}" loading="lazy">
    <div class="m-photo-tile-overlay"></div>
    @if ($badge)
        <span class="m-photo-tile-badge">{{ $badge }}</span>
    @endif
    <div class="m-photo-tile-caption">
        <h3>{{ $title }}</h3>
    </div>
</a>

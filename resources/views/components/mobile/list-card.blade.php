@props([
    'href' => '#',
    'image',
    'title',
    'subtitle' => null,
    'meta' => null,
    'price' => null,
    'priceSuffix' => null,
    'priceUnit' => null,
    'badge' => null,
    'badgeTone' => 'info',
    'showArrow' => true,
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'm-list-card']) }}>
    <div class="m-list-card-media">
        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy">
    </div>
    <div class="m-list-card-body">
        <h3 class="m-list-card-title">{{ $title }}</h3>
        @if ($subtitle)
            <p class="m-list-card-sub">{{ $subtitle }}</p>
        @endif
        @if ($meta)
            <p class="m-list-card-meta">{{ $meta }}</p>
        @endif

        <div class="m-list-card-foot">
            @if ($price)
                <span class="m-list-card-price">
                    <span>{{ $price }}</span>
                    @if ($priceUnit === 'person')
                        <span class="m-price-unit-icon" aria-label="per person">
                            <span class="m-price-unit-slash">/</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" width="12" height="12" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                    @elseif ($priceSuffix)
                        <small>{{ $priceSuffix }}</small>
                    @endif
                </span>
            @elseif ($badge)
                <span class="m-status-pill m-status-pill--{{ $badgeTone }}">{{ $badge }}</span>
            @endif

            @if ($showArrow)
                <span class="m-circle-arrow" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </span>
            @endif
        </div>
    </div>
</a>

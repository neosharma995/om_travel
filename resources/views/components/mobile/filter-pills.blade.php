@props([
    'items' => [],
])

<div {{ $attributes->merge(['class' => 'm-filter-pills']) }} role="navigation" aria-label="Quick filters">
    @foreach ($items as $item)
        <a href="{{ $item['href'] }}"
           class="m-filter-pill {{ !empty($item['active']) ? 'is-active' : '' }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</div>

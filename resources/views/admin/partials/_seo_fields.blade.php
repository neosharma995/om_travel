@php
    $seoModel = $seoModel ?? null;
    $robotsVal = old('robots', $seoModel?->robots ?? 'index, follow');
@endphp

<div class="form-group form-span-2" style="margin-top: 8px; padding-top: 16px; border-top: 1px solid var(--admin-border);">
    <h3 style="font-size: 15px; font-weight: 700; color: var(--admin-text); margin: 0 0 4px;">SEO &amp; Search Metadata</h3>
    <p style="font-size: 12.5px; color: var(--admin-muted); margin: 0;">Optional overrides for search engines and social sharing. Leave blank to auto-generate from the item title, summary, and image.</p>
</div>

<div class="form-group form-span-2">
    <label for="meta_title" class="form-label">Meta Title</label>
    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $seoModel?->meta_title) }}" class="form-control" maxlength="255" placeholder="Leave blank to use default title">
</div>

<div class="form-group form-span-2">
    <label for="meta_description" class="form-label">Meta Description</label>
    <textarea id="meta_description" name="meta_description" class="form-control" rows="2" maxlength="500" placeholder="Recommended: 140–160 characters">{{ old('meta_description', $seoModel?->meta_description) }}</textarea>
</div>

<div class="form-group">
    <label for="meta_keywords" class="form-label">Meta Keywords</label>
    <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $seoModel?->meta_keywords) }}" class="form-control" maxlength="255" placeholder="keyword1, keyword2">
</div>

<div class="form-group">
    <label for="robots" class="form-label">Robots Directive</label>
    <select id="robots" name="robots" class="form-control">
        @foreach (\App\Models\PageSeo::ROBOTS_OPTIONS as $val => $label)
            <option value="{{ $val }}" @selected($robotsVal === $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="form-group form-span-2">
    <label for="og_image" class="form-label">Social / OG Image URL or Path (optional)</label>
    <input type="text" id="og_image" name="og_image" value="{{ old('og_image', $seoModel?->og_image) }}" class="form-control" maxlength="255" placeholder="Leave blank to use the item's main image">
</div>

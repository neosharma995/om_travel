@extends('layouts.admin')

@section('title', 'Edit SEO — '.$pageSeo->page_name)
@section('page_title', 'Edit Page SEO: '.$pageSeo->page_name)

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">{{ $pageSeo->page_name }}</h2>
                <p style="font-size: 13px; color: var(--admin-muted); margin-top: 4px;">
                    Route: {{ $pageSeo->route_name ? route($pageSeo->route_name, [], false) : $pageSeo->page_key }}
                </p>
            </div>
            <a href="{{ route('admin.seo.index') }}" class="btn btn-outline">Back to Pages &amp; SEO</a>
        </div>

        <form action="{{ route('admin.seo.update', $pageSeo) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group form-span-2">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $pageSeo->meta_title) }}" class="form-control" maxlength="255" placeholder="Recommended: 50–60 characters">
                </div>

                <div class="form-group form-span-2">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" class="form-control" rows="3" maxlength="500" placeholder="Recommended: 140–160 characters">{{ old('meta_description', $pageSeo->meta_description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="meta_keywords" class="form-label">Meta Keywords (comma-separated)</label>
                    <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $pageSeo->meta_keywords) }}" class="form-control" maxlength="255">
                </div>

                <div class="form-group">
                    <label for="robots" class="form-label">Robots Directive *</label>
                    <select id="robots" name="robots" class="form-control" required>
                        @foreach ($robotsOptions as $val => $label)
                            <option value="{{ $val }}" @selected(old('robots', $pageSeo->robots ?? 'index, follow') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="og_title" class="form-label">Open Graph Title (optional override)</label>
                    <input type="text" id="og_title" name="og_title" value="{{ old('og_title', $pageSeo->og_title) }}" class="form-control" maxlength="255">
                </div>

                <div class="form-group">
                    <label for="canonical_url" class="form-label">Canonical URL (optional override)</label>
                    <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $pageSeo->canonical_url) }}" class="form-control" maxlength="255" placeholder="https://example.com/page">
                </div>

                <div class="form-group form-span-2">
                    <label for="og_description" class="form-label">Open Graph Description (optional override)</label>
                    <textarea id="og_description" name="og_description" class="form-control" rows="2" maxlength="500">{{ old('og_description', $pageSeo->og_description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="og_image" class="form-label">OG Image URL / Path (optional)</label>
                    <input type="text" id="og_image" name="og_image" value="{{ old('og_image', $pageSeo->og_image) }}" class="form-control" maxlength="255" placeholder="/images/himachal/spiti.jpg">
                </div>

                <div class="form-group">
                    <label for="og_image_file" class="form-label">Or Upload OG Image</label>
                    <input type="file" id="og_image_file" name="og_image_file" accept="image/*" class="form-control">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Page SEO</button>
                <a href="{{ route('admin.seo.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection

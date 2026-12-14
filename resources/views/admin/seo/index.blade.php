@extends('layouts.admin')

@section('title', 'Pages & SEO')
@section('page_title', 'Pages & SEO Management')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Static &amp; Listing Pages SEO</h2>
                <p style="font-size: 13px; color: var(--admin-muted); margin-top: 4px;">
                    Manage meta titles, descriptions, keywords, Open Graph tags, canonical URLs, and robots directives for all core pages. Dynamic detail pages (Tours, Cabs, Hotels, Destinations, Blog, Jobs) can be configured directly inside their respective CRUD edit forms.
                </p>
            </div>
            <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="btn btn-outline">View Sitemap XML</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Meta Title</th>
                        <th>Robots</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr>
                            <td>
                                <strong>{{ $page->page_name }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">
                                    {{ $page->route_name ? route($page->route_name, [], false) : $page->page_key }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ \Illuminate\Support\Str::limit($page->meta_title ?: '— Not set —', 56) }}</div>
                                @if ($page->meta_description)
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ \Illuminate\Support\Str::limit($page->meta_description, 78) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ str_starts_with($page->robots ?? 'index', 'index') ? 'badge-success' : 'badge-warning' }}">
                                    {{ $page->robots ?? 'index, follow' }}
                                </span>
                            </td>
                            <td>{{ $page->updated_at?->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.seo.edit', $page) }}" class="btn btn-sm btn-primary">Edit SEO</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

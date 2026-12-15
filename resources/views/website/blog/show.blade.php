@extends('layouts.website')

@section('title', $post->title.' — '.($siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_title', $post->seoTitle($post->title, $siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_description', $post->seoDescription($post->excerpt ?: $post->content))
@section('meta_keywords', $post->seoKeywords() ?? '')
@section('meta_robots', $post->seoRobots())
@section('og_image', $post->seoOgImageUrl())
@section('og_type', 'article')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post->title,
    'description' => $post->seoDescription($post->excerpt ?: $post->content),
    'image' => url($post->seoOgImageUrl()),
    'url' => route('blog.show', $post),
    'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
    'dateModified' => $post->updated_at?->toAtomString(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    {{-- Editorial Article Hero Header (Matched Detail Banner Symmetry) --}}
    <section class="page-banner detail-page-banner" style="--hero-bg: url('{{ \App\Support\MediaUrl::resolve($post->image, asset('images/himachal/spiti.jpg')) }}');">
        <div class="container">
            <div class="tour-hero-top-nav">
                <nav class="tour-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span class="crumb-sep">&rsaquo;</span>
                    <a href="{{ route('blog.index') }}">Blog</a>
                    @if ($post->category)
                        <span class="crumb-sep">&rsaquo;</span>
                        <a href="{{ route('blog.index', ['category' => $post->category]) }}">{{ $post->category }}</a>
                    @endif
                    <span class="crumb-sep">&rsaquo;</span>
                    <span class="crumb-current">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</span>
                </nav>
            </div>

            <div class="tour-hero-header-content">
                <div class="tour-hero-badges-strip">
                    @if ($post->category)
                        <a href="{{ route('blog.index', ['category' => $post->category]) }}" class="tour-badge tour-badge--category" style="text-decoration: none;">
                            {{ $post->category }}
                        </a>
                    @endif
                    <span class="tour-badge tour-badge--location">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <span>{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                    </span>
                    <span class="tour-badge tour-badge--type">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span>{{ $post->read_time }}</span>
                    </span>
                </div>

                <h1 class="tour-detail-heading">{{ $post->title }}</h1>

                @if ($post->excerpt)
                    <p class="tour-detail-summary-lead">{{ $post->excerpt }}</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Main Article Reading Experience (Matched 2-Column Detail Symmetry) --}}
    <section class="page-section article-reading-section">
        <div class="container">
            {{-- Native Mobile Article Hero & Header Sheet --}}
            <div class="m-only m-article-detail-top">
                <div class="m-detail-hero"
                     tabindex="0"
                     role="button"
                     aria-label="View {{ $post->title }} cover photo"
                     data-lightbox-src="{{ $post->imageUrl() }}"
                     data-lightbox-title="{{ $post->title }}"
                     data-lightbox-location="{{ $post->category ?? 'Field Archive' }}">
                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                    <div class="m-detail-hero-overlay"></div>
                    @if ($post->category)
                        <span class="m-detail-hero-badge">{{ $post->category }}</span>
                    @endif
                    <span class="m-detail-hero-zoom" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" width="15" height="15">
                            <polyline points="15 3 21 3 21 9"/>
                            <polyline points="9 21 3 21 3 15"/>
                            <line x1="21" y1="3" x2="14" y2="10"/>
                            <line x1="3" y1="21" x2="10" y2="14"/>
                        </svg>
                    </span>
                </div>

                <div class="m-detail-sheet m-article-sheet">
                    <h1 class="m-detail-title">{{ $post->title }}</h1>

                    <div class="m-detail-subrow" style="margin-bottom: {{ $post->excerpt ? '10px' : '0' }};">
                        <span class="m-detail-subitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                        </span>
                        <span class="m-detail-subitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $post->read_time }}</span>
                        </span>
                        <span class="m-detail-subitem">
                            <span>{{ $siteSettings['site_name'] ?? 'OmTravel' }} Editorial</span>
                        </span>
                    </div>

                    @if ($post->excerpt)
                        <p class="m-article-excerpt">{{ $post->excerpt }}</p>
                    @endif
                </div>
            </div>

            <div class="article-reading-layout">
                {{-- Primary Editorial Content Column --}}
                <main class="article-prose-column">
                    <div class="tour-hero-gallery-wrap" style="margin-top: 0; margin-bottom: 26px;">
                        <div class="tour-hero-media-card"
                             tabindex="0"
                             role="button"
                             aria-label="View {{ $post->title }} cover photo"
                             data-lightbox-src="{{ $post->imageUrl() }}"
                             data-lightbox-title="{{ $post->title }}"
                             data-lightbox-location="{{ $post->category ?? 'Field Archive' }}"
                             style="height: 380px;">
                            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="tour-hero-cover-img">
                            <div class="tour-hero-cover-overlay"></div>
                            <div class="tour-hero-overlay-top">
                                <span class="tour-hero-destination-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                    <span>{{ $post->category ?? 'Sanctuary Guide' }}</span>
                                </span>
                                <span class="tour-hero-zoom-btn" title="View Full Photo">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14">
                                        <polyline points="15 3 21 3 21 9"/>
                                        <polyline points="9 21 3 21 3 15"/>
                                        <line x1="21" y1="3" x2="14" y2="10"/>
                                        <line x1="3" y1="21" x2="10" y2="14"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    @php
                        // Split content by paragraph boundaries for elegant typography
                        $paragraphs = array_filter(array_map('trim', preg_split('/\r\n\r\n|\n\n/', $post->content)));
                    @endphp

                    <div class="article-body-prose">
                        @foreach ($paragraphs as $index => $paragraph)
                            <p class="article-paragraph {{ $index === 0 ? 'article-paragraph--lead' : '' }}">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    {{-- Photographic Vignette Quote Break --}}
                    <div class="article-editorial-quote">
                        <svg class="quote-icon" viewBox="0 0 24 24" fill="currentColor" width="28" height="28" aria-hidden="true">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                        </svg>
                        <blockquote>Travel is more than the seeing of sights; it is a profound transformation in how the ideas of living endure in the mind.</blockquote>
                        <cite>&mdash; OmTravel Expedition Dispatch Bureau</cite>
                    </div>

                    {{-- Article Footer Tags --}}
                    <div class="article-footer-tags">
                        <div class="article-tags-left">
                            <span class="article-tag-label">Filed Under:</span>
                            @if ($post->category)
                                <a href="{{ route('blog.index', ['category' => $post->category]) }}" class="article-tag-link">
                                    #{{ $post->category }}
                                </a>
                            @endif
                            <span class="article-tag-link">#GlobalExploration</span>
                            <span class="article-tag-link">#TravelNotes</span>
                        </div>
                    </div>

                    {{-- Next / Previous Editorial Navigation --}}
                    @if ($prevPost || $nextPost)
                        <nav class="article-sequence-nav {{ ($prevPost && $nextPost) ? '' : 'article-sequence-nav--single' }}" aria-label="Article sequence">
                            @if ($prevPost)
                                <a href="{{ route('blog.show', $prevPost) }}" class="article-nav-card article-nav-card--prev">
                                    <span class="article-nav-direction">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="13" height="13"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        <span>Previous Dispatch</span>
                                    </span>
                                    <strong class="article-nav-title">{{ $prevPost->title }}</strong>
                                </a>
                            @endif

                            @if ($nextPost)
                                <a href="{{ route('blog.show', $nextPost) }}" class="article-nav-card article-nav-card--next">
                                    <span class="article-nav-direction">
                                        <span>Next Dispatch</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="13" height="13"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </span>
                                    <strong class="article-nav-title">{{ $nextPost->title }}</strong>
                                </a>
                            @endif
                        </nav>
                    @endif
                </main>

                {{-- Elegant Sticky Sidebar with Quick Information & Author Vignette --}}
                <aside class="article-sidebar-column">
                    <div class="article-sidebar-sticky">
                        {{-- Dispatch Dossier Card --}}
                        <div class="article-sidebar-dossier">
                            <span class="dossier-eyebrow">Dispatch Dossier</span>
                            <h4 class="dossier-heading">Article Highlights</h4>
                            <ul class="dossier-list">
                                <li>
                                    <span class="dossier-item-label">Topic</span>
                                    <span class="dossier-item-val">{{ $post->category ?? 'Sanctuary Exploration' }}</span>
                                </li>
                                <li>
                                    <span class="dossier-item-label">Published</span>
                                    <span class="dossier-item-val">{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                                </li>
                                <li>
                                    <span class="dossier-item-label">Reading Time</span>
                                    <span class="dossier-item-val">{{ $post->read_time }}</span>
                                </li>
                                <li>
                                    <span class="dossier-item-label">Editorial Desk</span>
                                    <span class="dossier-item-val">Resident Specialists</span>
                                </li>
                            </ul>
                        </div>

                        {{-- Travel Booking Teaser Card --}}
                        <div class="article-sidebar-cta">
                            <span class="sidebar-cta-eyebrow">Plan Your Own Odyssey</span>
                            <h4 class="sidebar-cta-title">Turn This Inspiration Into Reality</h4>
                            <p class="sidebar-cta-desc">Discover our handcrafted packages and private journeys matching these serene horizons.</p>
                            <a href="{{ route('tours.index') }}" class="btn btn-cyan sidebar-cta-btn">
                                <span>Explore Tour Packages</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Related Articles Section --}}
    @if ($recentPosts->isNotEmpty())
        <section class="article-related-section">
            <div class="container">
                <div class="tour-related-packages-section" style="margin-top: 0; padding-top: 0; border-top: none;">
                    <div class="tour-related-header">
                        <div class="related-copy">
                            <span class="related-eyebrow">Further Reading</span>
                            <h2 class="related-main-heading">Related Stories &amp; Further Reading</h2>
                        </div>
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-soft related-view-link">
                            <span>All Dispatches</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                    </div>

                    <div class="tours-grid-catalog tours-grid-3">
                        @foreach ($recentPosts as $recent)
                            <article class="pkg-card discovery-tour-card tour-card">
                                <a href="{{ route('blog.show', $recent) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $recent->title }}">
                                    <img src="{{ $recent->imageUrl() }}" alt="{{ $recent->title }}" loading="lazy" class="pkg-card-img">
                                    @if ($recent->category)
                                        <span class="pkg-compact-dest brush-pill">{{ $recent->category }}</span>
                                    @endif
                                    <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                        <span>{{ $recent->read_time }}</span>
                                    </span>
                                </a>

                                <div class="pkg-card-body discovery-tour-body">
                                    <div class="pkg-card-main">
                                        <div class="pkg-card-meta">
                                            <span class="pkg-duration">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <span>{{ ($recent->published_at ?? $recent->created_at)->format('M d, Y') }}</span>
                                            </span>
                                            <span class="pkg-meta-dot" aria-hidden="true"></span>
                                            <span class="pkg-type">{{ $recent->read_time }}</span>
                                        </div>

                                        <h3 class="pkg-card-title discovery-tour-title">
                                            <a href="{{ route('blog.show', $recent) }}">{{ $recent->title }}</a>
                                        </h3>

                                        @if ($recent->excerpt)
                                            <p class="pkg-card-summary">{{ \Illuminate\Support\Str::limit($recent->excerpt, 100) }}</p>
                                        @endif
                                    </div>

                                    <div class="pkg-card-footer discovery-tour-footer">
                                        <div class="pkg-price-group">
                                            <div class="pkg-price-row">
                                                <span class="pkg-unit">Field Guide</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('blog.show', $recent) }}" class="pkg-book-link">
                                            <span>Read Story</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

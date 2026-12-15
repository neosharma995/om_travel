@extends('layouts.website')

@section('title', 'Travel Blog & Articles — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    {{-- Editorial Hero Banner --}}
    <section class="page-banner blog-hero-banner">
        <div class="page-banner-decor page-banner-decor--balloons" aria-hidden="true">
            <img src="{{ asset('images/decor/article-balloons-color.png') }}" alt="">
        </div>
        <div class="page-banner-decor page-banner-decor--plane" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-plane-trail.png') }}" alt="">
        </div>
        <div class="container">
            <div class="blog-banner-content">
                <span class="blog-banner-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    Stories &amp; Field Chronicles
                </span>
                <h1 class="page-banner-title">Travel Blog &amp; Articles</h1>
                <p class="blog-banner-desc">Curated expedition guides, seasonal travel tips, cultural chronicles, and visual stories from our resident globetrotters and expedition leaders.</p>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span>Blog</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Blog Magazine Section --}}
    <section class="page-section blog-magazine-section">
        <div class="page-section-decor page-section-decor--balloon-sketch" aria-hidden="true">
            <img src="{{ asset('images/decor/article-balloon-sketch.png') }}" alt="">
        </div>
        <div class="page-section-decor page-section-decor--balloons-color" aria-hidden="true">
            <img src="{{ asset('images/decor/article-balloons-color.png') }}" alt="">
        </div>
        <div class="container">
            {{-- Native Mobile News & Articles Screen --}}
            <div class="m-only m-articles-screen">
                @php
                    $mobileBlogPills = collect([
                        [
                            'label' => 'All',
                            'href' => route('blog.index'),
                            'active' => empty($selectedCategory) || strtolower($selectedCategory) === 'all',
                        ],
                    ])->merge(
                        collect($categories ?? [])->map(fn ($cat) => [
                            'label' => $cat,
                            'href' => route('blog.index', ['category' => $cat]),
                            'active' => strtolower((string) $selectedCategory) === strtolower($cat),
                        ])
                    )->all();
                @endphp
                <x-mobile.filter-pills :items="$mobileBlogPills" style="margin-bottom: 10px;" />

                @if ($posts->isEmpty())
                    <div class="m-pl-empty-card">
                        <h3>No articles found</h3>
                        <p>Check back soon for inspiring travel guides and seasonal tips.</p>
                        @if (! empty($selectedCategory))
                            <a href="{{ route('blog.index') }}" class="m-primary-btn">View All Articles</a>
                        @endif
                    </div>
                @else
                    <div class="m-explore-count">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('Article', $posts->total()) }}</div>

                    <div class="m-list-stack">
                        @foreach ($posts as $mPost)
                            <x-mobile.list-card
                                :href="route('blog.show', $mPost)"
                                :image="$mPost->imageUrl()"
                                :title="$mPost->title"
                                :subtitle="($mPost->published_at ?? $mPost->created_at)->format('M d, Y').' • '.$mPost->read_time"
                                :badge="$mPost->category ?: 'Field Guide'"
                                badge-tone="info"
                                :show-arrow="true"
                            />
                        @endforeach
                    </div>

                    @if ($posts->hasPages())
                        <div style="margin-top: 16px;">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @endif
            </div>

            <div class="m-hide-mobile">
            {{-- Category Filter & Editorial Navigation Toolbar --}}
            <div class="blog-nav-toolbar">
                <div class="blog-category-tabs" role="tablist" aria-label="Article categories">
                    <a href="{{ route('blog.index') }}"
                       class="blog-filter-pill {{ empty($selectedCategory) || strtolower($selectedCategory) === 'all' ? 'is-active' : '' }}"
                       role="tab"
                       aria-selected="{{ empty($selectedCategory) || strtolower($selectedCategory) === 'all' ? 'true' : 'false' }}">
                        <span>All Articles</span>
                        <span class="blog-pill-count">{{ $posts->total() }}</span>
                    </a>

                    @if (isset($categories) && count($categories) > 0)
                        @foreach ($categories as $cat)
                            @php
                                $isActiveCat = strtolower($selectedCategory) === strtolower($cat);
                            @endphp
                            <a href="{{ route('blog.index', ['category' => $cat]) }}"
                               class="blog-filter-pill {{ $isActiveCat ? 'is-active' : '' }}"
                               role="tab"
                               aria-selected="{{ $isActiveCat ? 'true' : 'false' }}">
                                <span>{{ $cat }}</span>
                            </a>
                        @endforeach
                    @endif
                </div>

                <div class="blog-nav-meta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Curated Weekly by OmTravel Editorial</span>
                </div>
            </div>

            @if ($posts->isEmpty())
                <div class="empty-state blog-empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <h3>No blog articles published yet.</h3>
                    <p>Check back soon for inspiring travel guides, destination essays, and seasonal tips.</p>
                    @if (!empty($selectedCategory))
                        <a href="{{ route('blog.index') }}" class="btn btn-cyan">
                            <span>View All Articles</span>
                        </a>
                    @endif
                </div>
            @else
                @php
                    $isFirstPage = ($posts->currentPage() === 1);
                    $leadPost = $isFirstPage ? $posts->first() : null;
                    $otherPosts = $isFirstPage ? $posts->slice(1) : $posts;
                    $twinFeatures = $otherPosts->take(2);
                    $standardPosts = $otherPosts->slice(2);
                @endphp

                {{-- 1. Grand Editorial Cover Story (Page 1 Lead Feature) --}}
                @if ($leadPost)
                    <article class="blog-lead-story">
                        <a href="{{ route('blog.show', $leadPost) }}" class="blog-lead-media" aria-label="{{ $leadPost->title }}">
                            <img src="{{ $leadPost->imageUrl() }}" alt="{{ $leadPost->title }}" loading="lazy" class="blog-lead-img">
                            <span class="pkg-compact-dest brush-pill">Cover Story</span>
                            @if ($leadPost->category)
                                <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                    <span>{{ $leadPost->category }}</span>
                                </span>
                            @endif
                        </a>

                        <div class="blog-lead-content">
                            <div class="blog-lead-header">
                                <span class="blog-edition-tag">Editorial Feature &bull; Vol. {{ date('Y') }}</span>
                                <div class="blog-meta-strip">
                                    <span class="blog-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <span>{{ ($leadPost->published_at ?? $leadPost->created_at)->format('F d, Y') }}</span>
                                    </span>
                                    <span class="blog-meta-sep"></span>
                                    <span class="blog-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span>{{ $leadPost->read_time }}</span>
                                    </span>
                                </div>
                            </div>

                            <h2 class="blog-lead-title">
                                <a href="{{ route('blog.show', $leadPost) }}">{{ $leadPost->title }}</a>
                            </h2>

                            @if ($leadPost->excerpt)
                                <p class="blog-lead-excerpt">{{ $leadPost->excerpt }}</p>
                            @endif

                            <div class="blog-lead-action">
                                <a href="{{ route('blog.show', $leadPost) }}" class="btn btn-cyan blog-lead-cta">
                                    <span>Read Cover Story</span>
                                    <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                </a>
                                <span class="blog-author-note">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    By OmTravel Specialists
                                </span>
                            </div>
                        </div>
                    </article>
                @endif

                {{-- 2. Remaining Articles: Uniform 3-Column Catalog Grid --}}
                @if ($otherPosts->isNotEmpty())
                    <div class="blog-archive-header">
                        <div class="blog-archive-label">
                            <span class="section-script">Latest Dispatches</span>
                            <h2 class="section-title">Recent Travel Stories &amp; Field Guides</h2>
                        </div>
                    </div>

                    <div class="tours-grid-catalog tours-grid-3">
                        @foreach ($otherPosts as $post)
                            <article class="pkg-card discovery-tour-card tour-card">
                                <a href="{{ route('blog.show', $post) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $post->title }}">
                                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy" class="pkg-card-img">
                                    @if ($post->category)
                                        <span class="pkg-compact-dest brush-pill">{{ $post->category }}</span>
                                    @endif
                                    <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                        <span>{{ $post->read_time }}</span>
                                    </span>
                                </a>

                                <div class="pkg-card-body discovery-tour-body">
                                    <div class="pkg-card-main">
                                        <div class="pkg-card-meta">
                                            <span class="pkg-duration">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <span>{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                                            </span>
                                            <span class="pkg-meta-dot" aria-hidden="true"></span>
                                            <span class="pkg-type">{{ $post->read_time }}</span>
                                        </div>

                                        <h3 class="pkg-card-title discovery-tour-title">
                                            <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                                        </h3>

                                        @if ($post->excerpt)
                                            <p class="pkg-card-summary">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>
                                        @endif
                                    </div>

                                    <div class="pkg-card-footer discovery-tour-footer">
                                        <div class="pkg-price-group">
                                            <div class="pkg-price-row">
                                                <span class="pkg-unit">Field Guide</span>
                                            </div>
                                        </div>

                                        <a href="{{ route('blog.show', $post) }}" class="pkg-book-link">
                                            <span>Read Story</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                {{-- Editorial Newsletter Callout Strip --}}
                <div class="blog-reader-callout">
                    <div class="blog-callout-copy">
                        <span class="blog-callout-eyebrow">The Expedition Dispatch</span>
                        <h3 class="blog-callout-heading">Receive Curated Travel Intelligence Weekly</h3>
                        <p class="blog-callout-text">Join thousands of discerning travelers receiving secret atoll itineraries, seasonal flight insights, and photography stories directly in their inbox.</p>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" class="blog-callout-form">
                        @csrf
                        <input type="hidden" name="name" value="Travel Blog Subscriber">
                        <input type="hidden" name="message" value="Subscribed to The Expedition Dispatch newsletter from the blog page">
                        <div class="blog-callout-input-wrap">
                            <input type="email" name="email" class="blog-callout-input" placeholder="Enter your email address..." required>
                            <button type="submit" class="btn btn-cyan blog-callout-submit">
                                <span>Subscribe</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Sophisticated Pagination Bar --}}
                <div class="blog-pagination-wrapper">
                    {{ $posts->links() }}
                </div>
            @endif
            </div>
        </div>
    </section>
@endsection

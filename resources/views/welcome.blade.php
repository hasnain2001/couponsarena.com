@extends('layouts.main')
@section('title')
CouponsArena | Latest Discount Codes & Shopping Guides
@endsection
@section('description')
Discover verified promo codes, exclusive deals, and expert shopping guides. Save money with our latest coupon codes and trend insights.
@endsection
@section('keywords')
coupon codes, discount codes, promo codes, deals, shopping guides, savings tips, online shopping, verified coupons
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/welcome.css') }}">
@endpush

@section('content')
@php
    // Real reading time from the article body (replaces rand())
    $readTime = fn ($b) => max(1, (int) ceil(str_word_count(strip_tags($b->content ?? $b->name ?? '')) / 200));
    $blogUrl  = fn ($b) => route('blog-details', ['slug' => Str::slug($b->slug)]);

    $sidebarCategories = [
        'Fashion'          => 'fa-tshirt',
        'Electronics'      => 'fa-laptop',
        'Travel'           => 'fa-plane',
        'Home and Garden'  => 'fa-home',
        'Food'             => 'fa-utensils',
        'Gifts and Flowers'=> 'fa-gift',
    ];
@endphp

<main class="container-fluid px-0 home-page">

    {{-- ================= HERO ================= --}}
    <section class="hero-banner">
        <div class="container">
            <div class="hero-content text-center">
                <span class="hero-pill"><i class="fas fa-bolt"></i> Verified deals &amp; expert guides</span>
                <h1>Unlock <span>Exclusive Savings</span></h1>
                <p class="lead">Smart shopping blogs, expert guides, and trending deals to help you save more every day.</p>

                <form action="{{ route('storesearch') }}" method="GET" role="search">
                    <div class="search-pill">
                        <i class="fas fa-search"></i>
                        <input type="search" name="query" id="searchInput" placeholder="Search for articles..." aria-label="Search articles">
                        <button class="btn-brand" type="submit"><span>Search</span><i class="fas fa-arrow-right d-md-none"></i></button>
                    </div>
                </form>

                @if($topblogs && count($topblogs) > 0)
                <div class="top-picks">
                    <h2 class="picks-title">Top Picks This Week</h2>
                    <p class="picks-sub">Handpicked articles and deals for maximum savings</p>

                    <div class="row g-4">
                        @foreach($topblogs->take(3) as $i => $blog)
                        <div class="col-md-4">
                            <article class="top-blog-card">
                                <span class="top-blog-rank">0{{ $i + 1 }}</span>
                                <span class="top-blog-badge"><i class="fas fa-star me-1"></i>TOP PICK</span>
                                <h3 class="top-blog-title">{{ Str::limit($blog->title, 70) }}</h3>
                                <p class="top-blog-excerpt">{{ Str::limit(strip_tags($blog->content), 110) }}</p>
                                <div class="top-blog-meta">
                                    <span><i class="far fa-clock me-1"></i>{{ $readTime($blog) }} min read</span>
                                    <a href="{{ $blogUrl($blog) }}" class="top-blog-read-more">
                                        Read More <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ================= FEATURED ================= --}}
    <section class="featured-articles">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">Editor's choice</span>
                <h2>Featured Articles</h2>
                <p>Discover our most popular shopping guides and expert tips</p>
            </div>

            <div class="row g-4">
                @foreach($featuredBlogs as $blog)
                <div class="col-md-6 col-lg-4">
                    <article class="featured-card">
                        <div class="featured-image">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->name }}" loading="lazy">
                            <span class="featured-badge">Featured</span>
                        </div>
                        <div class="featured-content">
                            <div><span class="badge-cat">{{ $blog->category->slug ?? 'General' }}</span></div>
                            <h3 class="featured-title">
                                <a href="{{ $blogUrl($blog) }}">{{ Str::limit($blog->name, 60) }}</a>
                            </h3>
                            <div class="featured-meta">
                                <span class="meta"><i class="far fa-calendar"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                                <span class="meta"><i class="far fa-clock"></i>{{ $readTime($blog) }} min read</span>
                            </div>
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= TRENDING + SIDEBAR ================= --}}
    <section class="trending-featured">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="section-head section-head--bar">
                        <span class="eyebrow">What's hot</span>
                        <h2>Trending Now</h2>
                        <p>What's hot in the world of savings</p>
                    </div>

                    <div class="row g-3">
                        @foreach($trendingBlogs as $index => $blog)
                        <div class="col-md-6">
                            <article class="trending-card">
                                <a href="{{ $blogUrl($blog) }}" class="trending-thumb" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $blog->image_url }}" alt="" loading="lazy">
                                    <span class="trending-index">{{ $index + 1 }}</span>
                                </a>
                                <div class="trending-content">
                                    <span class="badge-cat">{{ $blog->category->slug ?? 'General' }}</span>
                                    <h4><a href="{{ $blogUrl($blog) }}">{{ Str::limit($blog->name, 70) }}</a></h4>
                                    <span class="meta">
                                        <i class="far fa-calendar"></i>{{ $blog->created_at->format('M d') }}
                                        <span class="mx-1">·</span>
                                        <i class="far fa-clock"></i>{{ $readTime($blog) }} min
                                    </span>
                                </div>
                            </article>
                        </div>
                        @endforeach
                    </div>
                </div>

                <aside class="col-lg-4">
                    <div class="categories-sidebar">
                        <h3 class="sidebar-title">Explore Categories</h3>
                        <div class="header-accent"></div>

                        <nav class="category-list">
                            @foreach($sidebarCategories as $category => $icon)
                            <a href="{{ route('category.details', ['slug' => Str::slug($category)]) }}" class="category-item">
                                <span class="d-flex align-items-center">
                                    <span class="cat-icon"><i class="fas {{ $icon }}"></i></span>
                                    {{ $category }}
                                </span>
                                <i class="fas fa-chevron-right cat-arrow"></i>
                            </a>
                            @endforeach
                        </nav>

                        <div class="newsletter-card" id="newsletter">
                            <h5>Get Weekly Newsletters</h5>
                            <p>Expert shopping guides, market insights, and smart buying tips delivered to your inbox.</p>
                            <div class="newsletter-form">
                                <input type="email" placeholder="Your email" aria-label="Email address">
                                <button class="btn-brand" type="button">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ================= CATEGORY SECTIONS ================= --}}
    <section class="category-sections">
        <div class="container">
            @foreach(['Fashion' => $fashionBlogs, 'Gift Ideas' => $GiftBlogs] as $categoryName => $blogs)
            <div class="category-section">
                <div class="section-head section-head--bar">
                    <div>
                        <span class="eyebrow">Latest</span>
                        <h2>{{ $categoryName }}</h2>
                        <p>Latest in {{ strtolower($categoryName) }}</p>
                    </div>
                    <a href="{{ route('category.details', ['slug' => Str::slug($categoryName)]) }}" class="btn-outline-brand">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>

                @if($blogs && count($blogs) > 0)
                <div class="row g-4">
                    @foreach($blogs as $blog)
                    <div class="col-sm-6 col-lg-3">
                        <article class="latest-card">
                            <a href="{{ $blogUrl($blog) }}" class="latest-image d-block" tabindex="-1" aria-hidden="true">
                                <img src="{{ $blog->image_url }}" alt="" loading="lazy">
                            </a>
                            <div class="latest-content">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge-cat">{{ $blog->category->slug ?? 'General' }}</span>
                                    <span class="meta">{{ $blog->created_at->format('M d') }}</span>
                                </div>
                                <h4><a href="{{ $blogUrl($blog) }}">{{ Str::limit($blog->name, 50) }}</a></h4>
                                <div class="latest-foot">
                                    <a href="{{ $blogUrl($blog) }}" class="read-link">Read <i class="fas fa-arrow-right"></i></a>
                                    <span class="meta"><i class="far fa-clock"></i>{{ $readTime($blog) }} min</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="far fa-newspaper"></i>
                    New {{ strtolower($categoryName) }} articles are on the way.
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="container">
        <div class="cta-banner">
            <h2>Stay Updated with Expert Shopping Guides</h2>
            <p class="lead">Get the latest trends, money-saving tips, and expert advice delivered directly to your inbox.</p>

            <div class="cta-actions">
                <a href="{{ route('blog', ['lang' => app()->getLocale()]) }}" class="btn btn-brand btn-lg">
                    <i class="fas fa-book-open me-2"></i>Explore All Articles
                </a>
                <a href="#newsletter" class="btn btn-ghost btn-lg">
                    <i class="fas fa-envelope me-2"></i>Subscribe to Newsletter
                </a>
            </div>

            <div class="stats">
                <div class="stat"><strong>1,000+</strong><span>Expert Articles Published</span></div>
                <div class="stat"><strong>50K+</strong><span>Monthly Readers</span></div>
                <div class="stat"><strong>95%</strong><span>Reader Satisfaction</span></div>
            </div>
        </div>
    </section>
</main>
@endsection
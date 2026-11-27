@extends('layouts.main')
@section('title', 'The Real Deal by ' . config('app.name') . ': Daily Savings, Buying Guides & Expert Reviews')
@section('description', 'Get savings tips, smart shopping advice and deals from ' . config('app.name') . 's blog, The Real Deal. Read consumer news, product reviews and gift guides for all occasions.')
@section('keywords', 'savings tips, smart shopping advice, deals, consumer news, product reviews, gift guides, blog, The Real Deal, Coupons Arena')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/blog.css') }}">
@endpush

@section('content')
@php
    // Real reading time from the post body (falls back to a stored value if you have one)
    $readTime = function ($b) {
        if (!empty($b->read_time)) return $b->read_time;
        $words = str_word_count(strip_tags($b->content ?? $b->description ?? ''));
        return max(1, (int) ceil($words / 200)) . ' min read';
    };
@endphp

<div class="blog-listing-page">

    {{-- ================= HERO ================= --}}
    <section class="blog-hero">
        <div class="hero-background"><div class="hero-pattern"></div></div>

        <div class="container position-relative">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8 col-md-10">
                    <span class="hero-badge"><i class="fas fa-blog"></i>Insights &amp; Inspiration</span>

                    <h1>The Real Deal <span>Blog</span></h1>
                    <p class="hero-sub">Daily Savings, Buying Guides &amp; Expert Reviews</p>

                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $blogs->total() }}</div>
                            <div class="stat-label">Articles</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50K+</div>
                            <div class="stat-label">Readers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $updatedblog }}</div>
                            <div class="stat-label">Updates</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="#blog-content" class="scroll-indicator" aria-label="Scroll to content">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    {{-- ================= MAIN ================= --}}
    <section id="blog-content" class="blog-main py-5">
        <div class="container">

            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/"><i class="fas fa-home me-2"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-blog me-2"></i>Blog
                    </li>
                </ol>
            </nav>

            <div class="row g-4">

                {{-- ===== LISTING ===== --}}
                <div class="col-lg-8">

                    <div class="blog-toolbar mb-4">
                        <label class="toolbar-search" for="blogSearch">
                            <i class="fas fa-search"></i>
                            <input type="search" id="blogSearch" placeholder="Search posts on this page..." aria-label="Search blog posts" autocomplete="off">
                        </label>
                        <span class="toolbar-count">
                            <i class="fas fa-newspaper"></i>
                            <span><strong id="visibleCount">{{ $blogs->count() }}</strong> of {{ $blogs->total() }} articles</span>
                        </span>
                    </div>

                    <div class="blog-list">
                        @foreach ($blogs as $blog)
                        @php $url = route('blog-details', ['slug' => Str::slug($blog->slug)]); @endphp
                        <article class="blog-card" data-title="{{ strtolower($blog->title) }}">

                            <div class="blog-image-wrapper">
                                <a href="{{ $url }}" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $blog->image_url }}" alt="{{ $blog->name }}" class="blog-image"
                                         loading="lazy" decoding="async">
                                </a>
                                @if($blog->category)
                                    <span class="blog-category-badge">{{ $blog->category->name }}</span>
                                @endif
                            </div>

                            <div class="blog-body">
                                <div class="blog-meta">
                                    <span class="meta"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                                    <span class="meta"><i class="far fa-clock"></i>{{ $readTime($blog) }}</span>
                                    @if($blog->user)
                                        <span class="meta"><i class="far fa-user"></i>{{ $blog->user->name }}</span>
                                    @endif
                                </div>

                                <h3 class="blog-title">
                                    <a href="{{ $url }}" class="stretched-link">{{ $blog->title }}</a>
                                </h3>

                                <p class="blog-excerpt">
                                    {{ Str::limit(strip_tags($blog->content ?? $blog->description ?? 'Discover amazing insights and tips in this blog post.'), 150) }}
                                </p>

                                <div class="blog-actions">
                                    <span class="read-btn">Read More <i class="fas fa-arrow-right"></i></span>
                                    @if(isset($blog->views) || isset($blog->comments_count))
                                    <div class="blog-stats">
                                        @isset($blog->views)
                                            <span class="meta" title="Views"><i class="fas fa-eye"></i>{{ $blog->views }}</span>
                                        @endisset
                                        @isset($blog->comments_count)
                                            <span class="meta" title="Comments"><i class="fas fa-comment"></i>{{ $blog->comments_count }}</span>
                                        @endisset
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                        @endforeach

                        {{-- Shown by JS when a search matches nothing --}}
                        <div class="empty-state" id="searchEmpty" hidden>
                            <i class="fas fa-search"></i>
                            <h4>No results found</h4>
                            <p>Try adjusting your search terms.</p>
                        </div>
                    </div>

                    @if($blogs->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-blog"></i>
                        <h4>No blog posts found</h4>
                        <p>Check back later for new articles.</p>
                    </div>
                    @endif

                    <div class="mt-4">
                        {{ $blogs->links('vendor.pagination.custom') }}
                    </div>
                </div>

                {{-- ===== SIDEBAR ===== --}}
                <div class="col-lg-4">
                    <aside class="sidebar position-sticky" style="top: 100px;">

                        @if(isset($categories) && $categories->count() > 0)
                        <div class="sidebar-card">
                            <div class="sidebar-head">
                                <h5 class="sidebar-title"><i class="fas fa-tags"></i>Categories</h5>
                                <div class="header-accent"></div>
                            </div>
                            <div class="cat-list">
                                @foreach($categories->take(8) as $category)
                                <a href="{{ route('category.details', ['slug' => Str::slug($category->slug)]) }}" class="cat-item">
                                    <span class="cat-name">
                                        <span class="cat-icon"><i class="fas fa-folder-open"></i></span>
                                        <span class="text-truncate">{{ $category->name }}</span>
                                    </span>
                                    <span class="cat-count">{{ $category->blogs_count ?? $category->blogs->count() ?? 0 }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="newsletter-card">
                            <div class="newsletter-icon"><i class="fas fa-envelope-open-text"></i></div>
                            <h5>Stay Updated</h5>
                            <p>Get the latest deals and blog posts delivered to your inbox.</p>
                            <form class="newsletter-form" id="newsletterForm">
                                <div class="nl-row">
                                    <input type="email" placeholder="Your email" required aria-label="Email address">
                                    <button type="submit" aria-label="Subscribe"><i class="fas fa-paper-plane"></i></button>
                                </div>
                                <small class="newsletter-note"><i class="fas fa-lock me-1"></i>No spam, unsubscribe anytime</small>
                            </form>
                        </div>

                    </aside>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // ----- Blog search (filters the posts on the current page) -----
    const searchInput = document.getElementById('blogSearch');
    const cards = document.querySelectorAll('.blog-card');
    const emptyEl = document.getElementById('searchEmpty');
    const countEl = document.getElementById('visibleCount');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            let visible = 0;

            cards.forEach(card => {
                const title = card.dataset.title || '';
                const excerpt = (card.querySelector('.blog-excerpt')?.textContent || '').toLowerCase();
                const match = !term || title.includes(term) || excerpt.includes(term);
                card.classList.toggle('is-hidden', !match);
                if (match) visible++;
            });

            if (countEl) countEl.textContent = visible;
            if (emptyEl) emptyEl.hidden = !(term && visible === 0);
        });
    }

    // ----- Smooth scroll -----
    const indicator = document.querySelector('.scroll-indicator');
    if (indicator) {
        indicator.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById('blog-content');
            if (target) {
                window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' });
            }
        });
    }

    // ----- Toast -----
    function showToast(type, message) {
        document.querySelector('.blog-toast')?.remove();

        const toast = document.createElement('div');
        toast.className = 'blog-toast ' + type;
        toast.setAttribute('role', 'status');
        toast.innerHTML =
            '<i class="fas ' + (type === 'success' ? 'fa-check-circle' : 'fa-info-circle') + ' fs-5"></i>' +
            '<span></span>' +
            '<button type="button" class="toast-close" aria-label="Close">&times;</button>';
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);

        const close = () => { toast.classList.add('leaving'); setTimeout(() => toast.remove(), 450); };
        toast.querySelector('.toast-close').addEventListener('click', close);
        setTimeout(close, 4000);
    }

    // ----- Newsletter (front-end only, same as before) -----
    const form = document.getElementById('newsletterForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]');
            const button = this.querySelector('button');
            if (!email || !email.value) return;

            const original = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            button.classList.add('is-done');
            email.value = '';
            showToast('success', 'Thank you for subscribing!');

            setTimeout(() => { button.innerHTML = original; button.classList.remove('is-done'); }, 3000);
        });
    }
});
</script>
@endpush
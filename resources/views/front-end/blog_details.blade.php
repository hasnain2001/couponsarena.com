@extends('layouts.main')
@section('title')
    @if($blog->meta_title)
        {{ $blog->meta_title }}
    @else
        {{ $blog->title }}
    @endif
@endsection

@section('description')
    {{ $blog->meta_description }}
@endsection

@section('keywords')
    {{ $blog->meta_keyword }}
@endsection

@section('content')
<!-- Blog Detail Page -->
<div class="blog-detail-page">
    
    <!-- ============================================ -->
    <!-- HERO BANNER SECTION                          -->
    <!-- ============================================ -->
    <section class="blog-hero position-relative" 
             style="background-image: linear-gradient(135deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.3) 100%), 
                      url('{{ asset($blog->image_url ?? 'images/default-blog.jpg') }}');">
        
        <!-- Breadcrumb -->
        <div class="hero-breadcrumb">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url(app()->getLocale() . '/') }}" class="text-white text-decoration-none">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url(app()->getLocale() . '/blog') }}" class="text-white text-decoration-none">Blog</a>
                        </li>
                        @if($blog->category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('category.details', ['slug' => Str::slug($blog->category->slug)]) }}" 
                               class="text-white text-decoration-none">
                                {{ $blog->category->title }}
                            </a>
                        </li>
                        @endif
                        <li class="breadcrumb-item active text-white-50" aria-current="page">
                            {{ Str::limit($blog->title, 30) }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Hero Content -->
        <div class="hero-content d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8 col-md-10">
                        <!-- Category Badge -->
                        @if($blog->category)
                        <span class="badge bg-primary badge-lg mb-3">
                            <i class="fas fa-folder-open me-1"></i>{{ $blog->category->title }}
                        </span>
                        @endif

                        <!-- Title -->
                        <h1 class="blog-title display-4 fw-bold text-white mb-4">
                            {{ $blog->title }}
                        </h1>

                        <!-- Meta Info -->
                        <div class="blog-meta text-white-50 d-flex flex-wrap justify-content-center gap-3">
                            <span>
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $blog->created_at->format('M d, Y') }}
                            </span>
                            <span>
                                <i class="far fa-clock me-1"></i>
                                {{ $blog->read_time ?? '5 min read' }}
                            </span>
                            <span>
                                <i class="far fa-user me-1"></i>
                                {{ $blog->user->name ?? 'Admin' }}
                            </span>
                            @if($blog->store)
                            <span>
                                <i class="fas fa-store me-1"></i>
                                {{ $blog->store->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <a href="#blog-content" class="scroll-indicator" aria-label="Scroll to content">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- ============================================ -->
    <!-- MAIN CONTENT SECTION                        -->
    <!-- ============================================ -->
    <section id="blog-content" class="blog-main py-5">
        <div class="container">
            <div class="row g-4">
                
                <!-- ============================================ -->
                <!-- LEFT COLUMN - BLOG CONTENT                  -->
                <!-- ============================================ -->
                <div class="col-lg-8">
                    <article class="blog-card card border-0 shadow-sm rounded-4 overflow-hidden">
                        
                        <!-- Featured Image (Mobile) -->
                        @if($blog->category_image)
                        <div class="d-lg-none">
                            <img src="{{ asset($blog->category_image) }}" 
                                 alt="{{ $blog->title }}" 
                                 class="img-fluid w-100"
                                 loading="lazy">
                        </div>
                        @endif

                        <!-- Blog Body -->
                        <div class="card-body p-4 p-md-5">
                            <!-- Content -->
                            <div class="blog-content">
                                {!! $blog->content !!}
                            </div>

                            <!-- Tags -->
                            @if($blog->meta_keyword)
                            <div class="blog-tags mt-5 pt-4 border-top">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-tags text-primary me-2"></i>Tags
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach(explode(',', $blog->meta_keyword) as $tag)
                                        @php $tag = trim($tag); @endphp
                                        @if(!empty($tag))
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            #{{ $tag }}
                                        </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <!-- Share Buttons -->
                            <div class="share-section mt-5 pt-4 border-top">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-share-alt text-primary me-2"></i>Share This Article
                                </h6>
                                <div class="d-flex gap-2">
                                    <button class="share-btn facebook" data-share="facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </button>
                                    <button class="share-btn instagram" data-share="instagram">
                                        <i class="fab fa-instagram"></i>
                                    </button>
                                    <button class="share-btn tiktok" data-share="tiktok">
                                        <i class="fab fa-tiktok"></i>
                                    </button>
                                    <button class="share-btn twitter" data-share="twitter">
                                        <i class="fab fa-twitter"></i>
                                    </button>
                                    <button class="share-btn linkedin" data-share="linkedin">
                                        <i class="fab fa-linkedin-in"></i>
                                    </button>
                                    <button class="share-btn whatsapp" data-share="whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>
                                    <button class="share-btn copy-link" data-share="copy">
                                        <i class="fas fa-link"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>

                </div>

                <!-- ============================================ -->
                <!-- RIGHT COLUMN - SIDEBAR                     -->
                <!-- ============================================ -->
                <div class="col-lg-4">
                    <aside class="sidebar position-sticky" style="top: 20px;">
                        
                        <!-- Related Stores -->
                        @if(isset($stores) && $stores->count() > 0)
                        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                            <div class="card-header bg-primary text-white py-3 border-0">
                                <h5 class="mb-0 fw-bold">
                                    <i class="fas fa-store me-2"></i>Related Stores
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @foreach($stores->take(5) as $store)
                                    <a href="{{ route('store_details', ['slug' => $store->slug]) }}" 
                                       class="list-group-item list-group-item-action d-flex align-items-center p-3 border-0">
                                        <div class="store-icon flex-shrink-0 me-3">
                                            @if($store->store_image)
                                            <img src="{{ asset($store->store_image) }}" 
                                                 alt="{{ $store->name }}" 
                                                 width="40" 
                                                 height="40" 
                                                 class="rounded-circle object-fit-cover"
                                                 loading="lazy">
                                            @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-store text-muted"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 min-width-0">
                                            <h6 class="mb-0 text-truncate">{{ $store->name }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-tag me-1"></i>{{ $store->category->title ?? 'General' }}
                                            </small>
                                        </div>
                                        <i class="fas fa-chevron-right text-muted"></i>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Recent Posts -->
                        @if(isset($relatedblogs) && $relatedblogs->count() > 0)
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-secondary text-white py-3 border-0">
                                <h5 class="mb-0 fw-bold">
                                    <i class="fas fa-newspaper me-2"></i>Recent Posts
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @foreach($relatedblogs->take(5) as $recent)
                                    <a href="{{ route('blog-details', ['slug' => Str::slug($recent->slug)]) }}" 
                                       class="list-group-item list-group-item-action p-3 border-0">
                                        <div class="d-flex gap-3">
                                            @if($recent->category_image)
                                            <img src="{{ asset($recent->category_image) }}" 
                                                 alt="{{ $recent->title }}" 
                                                 width="60" 
                                                 height="60" 
                                                 class="rounded flex-shrink-0 object-fit-cover"
                                                 loading="lazy">
                                            @endif
                                            <div class="flex-grow-1 min-width-0">
                                                <h6 class="mb-1 text-truncate">{{ Str::limit($recent->title, 40) }}</h6>
                                                <small class="text-muted">
                                                    <i class="far fa-calendar-alt me-1"></i>
                                                    {{ $recent->created_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                    </aside>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/blog-detail.css') }}">
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        'use strict';

        // ============================================
        // SMOOTH SCROLL TO CONTENT
        // ============================================
        const scrollIndicator = document.querySelector('.scroll-indicator');
        if (scrollIndicator) {
            scrollIndicator.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.getElementById('blog-content');
                if (target) {
                    const offset = 80;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        }

        // ============================================
        // SHARE FUNCTIONALITY
        // ============================================
        const shareButtons = document.querySelectorAll('.share-btn');
        const currentUrl = encodeURIComponent(window.location.href);
        const pageTitle = encodeURIComponent(document.querySelector('.blog-title')?.textContent || '');

        shareButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const type = this.dataset.share;
                let shareUrl = '';

                switch(type) {
                    case 'facebook':
                        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
                        break;

                    case 'twitter':
                        shareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=${pageTitle}`;
                        break;
                    case 'linkedin':
                        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${currentUrl}`;
                        break;
                    case 'whatsapp':
                        shareUrl = `https://api.whatsapp.com/send?text=${pageTitle}%20${currentUrl}`;
                        break;
                    case 'instagram':
                        shareUrl = `https://www.instagram.com/share?url=${currentUrl}`;
                        break;
                        case 'tiktok':
                        shareUrl = `https://www.tiktok.com/share?url=${currentUrl}`;
                        break;
                    case 'copy':
                        copyToClipboard(window.location.href);
                        return;
                    default:
                        return;
                }

                if (shareUrl) {
                    window.open(shareUrl, '_blank', 'width=600,height=500');
                }
            });
        });

        // ============================================
        // COPY TO CLIPBOARD
        // ============================================
        function copyToClipboard(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text)
                    .then(() => showCopySuccess())
                    .catch(() => fallbackCopy(text));
            } else {
                fallbackCopy(text);
            }
        }

        function fallbackCopy(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            textarea.style.pointerEvents = 'none';
            document.body.appendChild(textarea);
            textarea.select();
            try {
                document.execCommand('copy');
                showCopySuccess();
            } catch (e) {
                alert('Unable to copy link. Please copy manually.');
            }
            document.body.removeChild(textarea);
        }

        function showCopySuccess() {
            const copyBtn = document.querySelector('.share-btn.copy-link');
            if (copyBtn) {
                const originalIcon = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="fas fa-check"></i>';
                copyBtn.classList.add('copied');
                setTimeout(() => {
                    copyBtn.innerHTML = originalIcon;
                    copyBtn.classList.remove('copied');
                }, 2000);
            }
        }

        // ============================================
        // PARALLAX EFFECT (Desktop only)
        // ============================================
        if (window.innerWidth >= 992) {
            const hero = document.querySelector('.blog-hero');
            if (hero) {
                window.addEventListener('scroll', function() {
                    const scrolled = window.pageYOffset;
                    if (scrolled < window.innerHeight) {
                        const translate = scrolled * 0.3;
                        hero.style.backgroundPositionY = `calc(50% + ${translate}px)`;
                    }
                }, { passive: true });
            }
        }

        // ============================================
        // IMAGE LAZY LOADING (Optional enhancement)
        // ============================================
        if ('IntersectionObserver' in window) {
            const images = document.querySelectorAll('.blog-content img');
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        imageObserver.unobserve(img);
                    }
                });
            });
            images.forEach(img => imageObserver.observe(img));
        }
    });
</script>
@endpush
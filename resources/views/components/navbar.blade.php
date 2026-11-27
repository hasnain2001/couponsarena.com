<!-- Full-Width Sticky Header Navbar -->
<header class="header-container text-capitalize" id="navbar">
    <nav class="navbar">

        <!-- Logo -->
        <div class="navbar-brand">
            <a href="{{ url(app()->getLocale() . '/') }}" class="brand-link" aria-label="CouponsArena home">
                <span class="brand-ring">
                    <x-application-logo class="brand-logo"/>
                </span>
                <span class="brand-text d-none d-xl-flex">
                    <strong>CouponsArena</strong>
                    <small>Smart Shopping</small>
                </span>
            </a>
        </div>

        <!-- Desktop Menu -->
        <ul class="navbar-menu d-none d-lg-flex">
            <li><a href="{{ url(app()->getLocale() . '/') }}">@lang('common.home')</a></li>

            <li class="mega-dropdown">
                <a href="javascript:void(0);" class="dropdown-toggle" id="navbarDropdown" role="button" aria-haspopup="true">
                    @lang('common.category')
                    <i class="fas fa-chevron-down ms-1" style="font-size: 10px;"></i>
                </a>

                <div class="mega-menu">
                    <div class="mega-inner">
                        <h6 class="mega-title"><i class="fas fa-layer-group"></i> @lang('common.category')</h6>
                        <div class="row g-3">
                            @foreach ($categories as $category)
                                <div class="col-md-3">
                                    <a class="mega-link" href="{{ route('category.details', ['slug' => Str::slug($category->slug)]) }}">
                                        <span>{{ $category->name }}</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </li>

            <li><a href="{{ route('contact', ['lang' => app()->getLocale()]) }}">@lang('common.contact')</a></li>
            <li><a href="{{ route('blog', ['lang' => app()->getLocale()]) }}">@lang('common.news')</a></li>
        </ul>

        <!-- Right Side Actions -->
        <div class="nav-actions d-none d-lg-flex">
            <div class="search-container">
                <form id="searchForm" action="{{ route('storesearch') }}" method="GET" role="search">
                    <input type="search" name="query" class="js-search" data-autocomplete="{{ route('search') }}"
                           placeholder="@lang('common.search')" autocomplete="off" aria-label="Search">
                    <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="nav-meta">
                <div class="social-icons">
                    <a href="https://www.facebook.com/profile.php?id=61571970471132" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/coupons.arena/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@couponsarena" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>

                <!-- Desktop Language Dropdown -->
                <div class="language-selector">
                    <a href="#"><i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }} <i class="fas fa-chevron-down ms-1" style="font-size: 9px;"></i></a>
                    <ul class="lang-dropdown">
                        @foreach ($langs as $lang)
                            <li><a href="{{ url('/' . $lang->code) }}">{{ strtoupper($lang->code) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Mobile Actions -->
        <div class="mobile-actions d-flex d-lg-none">
            <div class="language-selector-mobile" id="mobileLangBtn">
                {{ strtoupper(app()->getLocale()) }} <i class="fas fa-chevron-down ms-1" style="font-size: 10px;"></i>
                <ul class="lang-dropdown-mobile" id="mobileLangMenu">
                    @foreach ($langs as $lang)
                        <li><a href="{{ url('/' . $lang->code) }}">{{ strtoupper($lang->code) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <button class="navbar-toggler" id="mobileToggle" aria-label="Open menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
</header>

<!-- Mobile Menu (Off-Canvas) -->
<div class="mobile-menu text-capitalize" id="mobileMenu">
    <div class="mobile-header">
        <span class="brand-ring"><x-application-logo class="brand-logo"/></span>
        <span class="close-btn" id="closeMobileMenu" aria-label="Close menu">&times;</span>
    </div>

    <div class="menu-links">
        <a href="{{ url(app()->getLocale() . '/') }}"><span class="m-icon"><i class="fas fa-home"></i></span>@lang('common.home')</a>
        <a href="#" data-bs-toggle="modal" data-bs-target="#categoriesModal">
            <span class="m-icon"><i class="fas fa-th-large"></i></span>@lang('common.category')
            <i class="fas fa-chevron-right ms-auto" style="font-size: 12px;"></i>
        </a>
        <a href="{{ route('contact', ['lang' => app()->getLocale()]) }}"><span class="m-icon"><i class="fas fa-envelope"></i></span>@lang('common.contact')</a>
        <a href="{{ route('blog', ['lang' => app()->getLocale()]) }}"><span class="m-icon"><i class="fas fa-newspaper"></i></span>@lang('common.news')</a>

        <div class="search-container mt-3">
            <form action="{{ route('storesearch') }}" method="GET" role="search">
                <input type="search" name="query" class="js-search" data-autocomplete="{{ route('search') }}"
                       placeholder="@lang('common.search')" autocomplete="off" aria-label="Search">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="mobile-footer">
        <div class="mobile-lang mb-3 text-center">
            @foreach ($langs as $lang)
                <a href="{{ url('/' . $lang->code) }}" class="btn btn-sm btn-outline-light me-1">{{ strtoupper($lang->code) }}</a>
            @endforeach
        </div>
        <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=61571970471132" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/coupons.arena/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/@couponsarena" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
        </div>
    </div>
</div>

<!-- Categories Modal -->
<div class="modal fade" id="categoriesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white">@lang('common.category')</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                @foreach ($categories as $category)
                    <a href="{{ route('category.details', ['slug' => Str::slug($category->slug)]) }}">{{ $category->title ?? $category->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
</div>
{{-- resources/views/stores/index.blade.php --}}
@extends('layouts.main')

@section('title', __('store.meta_title'))
@section('description', __('store.meta_description'))
@section('keywords', __('store.meta_keywords'))

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/stores.css') }}">
@endpush

@section('content')
@php
    $stores = $stores ?? collect();

    // Total shown in the hero + toolbar
    $total = method_exists($stores, 'total') ? $stores->total() : ($totalStoresCount ?? count($stores));

    // One loop for both modes: grouped by letter, or a single flat (paginated) group
    $grouped = isset($storesByLetter) && !empty($storesByLetter);
    $groups  = $grouped ? $storesByLetter : ['' => $stores];

    $fallbackImage = asset('front/assets/img/no-image-found.webp');
    $activeLetter  = request('letter', 'all');
@endphp

<main class="stores-page">

    {{-- ================= HERO ================= --}}
    <section class="stores-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="stores-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">@lang('common.home')</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('common.stores')</li>
                </ol>
            </nav>

            <span class="hero-badge"><i class="fas fa-store"></i>@lang('store.badge')</span>
            <h1>@lang('common.stores')</h1>
            <p class="hero-sub">@lang('store.subtitle')</p>

            <div class="hero-stats">
                <span class="hero-stat"><i class="fas fa-store"></i>{{ __('store.stat_stores', ['count' => $total]) }}</span>
                <span class="hero-stat"><i class="fas fa-tags"></i>{{ __('store.stat_latest', ['year' => date('Y')]) }}</span>
                <span class="hero-stat"><i class="fas fa-check-circle"></i>@lang('store.stat_verified')</span>
            </div>
        </div>
    </section>

    {{-- ================= SEARCH + ALPHABET ================= --}}
    <section class="stores-filter">
        <div class="container">
            <div class="filter-card">

                <div class="store-search-box">
                    <i class="fas fa-search"></i>
                    <input type="search" class="store-search-input" id="storeSearch"
                           placeholder="{{ __('store.search_placeholder') }}"
                           aria-label="{{ __('store.search_label') }}" autocomplete="off">
                </div>

                <nav class="alphabet-nav" aria-label="{{ __('store.browse_by_letter') }}">
                    <a href="?letter=all"
                       class="alphabet-letter {{ $activeLetter === 'all' ? 'active' : '' }}">@lang('store.all')</a>
                    @foreach(range('A', 'Z') as $char)
                        <a href="?letter={{ $char }}"
                           class="alphabet-letter {{ $activeLetter === $char ? 'active' : '' }}">{{ $char }}</a>
                    @endforeach
                    <a href="?letter={{ urlencode('#') }}"
                       class="alphabet-letter {{ $activeLetter === '#' ? 'active' : '' }}">#</a>
                </nav>

                <div class="filter-footer">
                    <span class="found-count">
                        <i class="fas fa-store"></i>
                        <span><strong id="totalStores">{{ $total }}</strong> @lang('store.stores_found')</span>
                    </span>

                    <div class="active-filters" id="activeFilters">
                        @if($activeLetter !== 'all')
                            <span class="filter-badge">
                                <span>@lang('store.filter_letter'): {{ $activeLetter }}</span>
                                <a class="filter-remove" href="{{ request()->fullUrlWithQuery(['letter' => 'all']) }}"
                                   aria-label="{{ __('store.remove_filter') }}"><i class="fas fa-times"></i></a>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STORES ================= --}}
    <section class="stores-content">
        <div class="container" id="storesContent">

            @foreach($groups as $letterKey => $group)
                @if(count($group) > 0)
                <section class="letter-section" @if($grouped) data-letter="{{ $letterKey }}" @endif>

                    @if($grouped)
                    <div class="letter-header">
                        <h2 class="letter-title">
                            <span class="letter-char">{{ $letterKey }}</span>
                            <span class="letter-count">{{ count($group) }}</span>
                        </h2>
                    </div>
                    @endif

                    <div class="stores-grid">
                        @foreach($group as $store)
                        <a href="{{ route('store_details', ['slug' => Str::slug($store->slug)]) }}"
                           class="store-link" data-name="{{ Str::lower($store->name) }}">
                            <article class="store-card" style="animation-delay: {{ min($loop->index, 20) * 0.03 }}s">
                                <div class="store-image-container">
                                    <img src="{{ $store->image_url }}"
                                         onerror="this.onerror=null;this.src='{{ $fallbackImage }}'"
                                         class="store-image" alt="{{ $store->name }}" loading="lazy">
                                    @if($store->top_store)
                                        <span class="store-badge"><i class="fas fa-crown"></i>@lang('store.top_store')</span>
                                    @endif
                                </div>
                                <div class="store-content">
                                    <h3 class="store-name">{{ $store->name ?: __('store.store_name') }}</h3>
                                    <span class="store-meta">
                                        <i class="fas fa-tag"></i>
                                        {{ trans_choice('store.offers', (int) ($store->coupons_count ?? 0), ['count' => (int) ($store->coupons_count ?? 0)]) }}
                                    </span>
                                </div>
                            </article>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif
            @endforeach

            {{-- Empty state (server: nothing at all / client: search matched nothing) --}}
            <div class="no-results" id="noResults" @if($total > 0) hidden @endif>
                <div class="no-results-icon"><i class="fas fa-search"></i></div>
                <h4>@lang('store.no_stores_title')</h4>
                <p>@lang('store.no_stores_text')</p>
                <button type="button" class="btn-clear" id="clearSearch" hidden>@lang('store.clear_search')</button>
            </div>

            {{-- Pagination --}}
            @if(!$grouped && method_exists($stores, 'hasPages') && $stores->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $stores->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const i18n = @json([
        'search' => __('store.filter_search'),
        'remove' => __('store.remove_filter'),
    ]);

    const input    = document.getElementById('storeSearch');
    const links    = Array.from(document.querySelectorAll('.store-link'));
    const sections = Array.from(document.querySelectorAll('.letter-section'));
    const totalEl  = document.getElementById('totalStores');
    const filters  = document.getElementById('activeFilters');
    const empty    = document.getElementById('noResults');
    const clearBtn = document.getElementById('clearSearch');
    const initialTotal = totalEl ? totalEl.textContent : '0';
    let badge = null;

    function setBadge(term) {
        if (badge) { badge.remove(); badge = null; }
        if (!term) return;

        badge = document.createElement('span');
        badge.className = 'filter-badge';

        const label = document.createElement('span');
        label.textContent = i18n.search + ': ' + term;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'filter-remove';
        btn.setAttribute('aria-label', i18n.remove);
        btn.innerHTML = '<i class="fas fa-times"></i>';
        btn.addEventListener('click', reset);

        badge.append(label, btn);
        filters.prepend(badge);
    }

    function apply() {
        const raw  = input.value.trim();
        const term = raw.toLowerCase();
        let visible = 0;

        links.forEach(function (link) {
            const match = !term || (link.dataset.name || '').includes(term);
            link.hidden = !match;
            if (match) visible++;
        });

        sections.forEach(function (section) {
            const shown = section.querySelectorAll('.store-link:not([hidden])').length;
            section.hidden = shown === 0;
            const count = section.querySelector('.letter-count');
            if (count) count.textContent = shown;
        });

        if (totalEl) totalEl.textContent = term ? visible : initialTotal;
        if (empty) {
            const none = term && visible === 0;
            empty.hidden = !none && links.length > 0;
            if (clearBtn) clearBtn.hidden = !none;
        }
        setBadge(raw);
    }

    function reset() {
        input.value = '';
        apply();
        input.focus();
    }

    let timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(apply, 200);
    });
    if (clearBtn) clearBtn.addEventListener('click', reset);
});
</script>
@endpush
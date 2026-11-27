@extends('layouts.main')

@section('title', __('Privacy.meta_title'))
@section('description', __('Privacy.meta_description'))
@section('keywords', 'deals, discounts, coupons, savings, affiliate marketing')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/privacy.css') }}">
@endpush

@section('content')
@php
    // Same keys as before: Privacy.span-N (title) and Privacy.p-N (text), N = 2..16
    $sections = [
        2  => 'fa-user-circle',
        3  => 'fa-shield-alt',
        4  => 'fa-link',
        5  => 'fa-cog',
        6  => 'fa-user-friends',
        7  => 'fa-lock',
        8  => 'fa-balance-scale',
        9  => 'fa-sign-out-alt',
        10 => 'fa-user-edit',
        11 => 'fa-cookie-bite',
        12 => 'fa-ban',
        13 => 'fa-map-marker-alt',
        14 => 'fa-sync-alt',
        15 => 'fa-envelope',
        16 => 'fa-file-alt',
    ];
@endphp

<div class="privacy-page" id="top">

    {{-- ================= HERO ================= --}}
    <section class="privacy-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="privacy-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">@lang('common.home')</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('common.privacy_policy')</li>
                </ol>
            </nav>

            <div class="hero-icon"><i class="fas fa-user-shield"></i></div>
            <h1>@lang('Privacy.heading-1')</h1>
        </div>
    </section>

    {{-- ================= INTRO ================= --}}
    <section class="privacy-intro">
        <div class="container">
            <div class="intro-card">
                <p>@lang('Privacy.p-1')</p>
                <div class="intro-note">
                    <i class="fas fa-info-circle"></i>
                    <span>@lang('Privacy.span-1')</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= POLICY ================= --}}
    <section class="privacy-body">
        <div class="container">
            <div class="row g-4">

                {{-- Table of contents (desktop) --}}
                <aside class="col-lg-3">
                    <nav class="toc" aria-label="Privacy policy sections">
                        <h2 class="toc-title"><i class="fas fa-list-ul"></i>@lang('Privacy.heading-2')</h2>
                        @foreach($sections as $n => $icon)
                            <a href="#section-{{ $n }}">
                                <span class="n">{{ $n - 1 }}</span>
                                <span>@lang('Privacy.span-' . $n)</span>
                            </a>
                        @endforeach
                    </nav>
                </aside>

                {{-- Sections --}}
                <div class="col-lg-9">
                    <h2 class="body-title">@lang('Privacy.heading-2')</h2>
                    <div class="title-accent"></div>

                    @foreach($sections as $n => $icon)
                    <article class="policy-card" id="section-{{ $n }}">
                        <div class="policy-icon"><i class="fas {{ $icon }}"></i></div>
                        <div class="policy-content">
                            <h3><span class="num">{{ str_pad($n - 1, 2, '0', STR_PAD_LEFT) }}</span>@lang('Privacy.span-' . $n)</h3>
                            <p>
                                @lang('Privacy.p-' . $n)
                                @if($n === 15)
                                    <a href="mailto:contact@CouponsArena.com">contact@CouponsArena.com</a>.
                                @endif
                            </p>
                        </div>
                    </article>
                    @endforeach

                    <a href="#top" class="to-top"><i class="fas fa-arrow-up"></i></a>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection
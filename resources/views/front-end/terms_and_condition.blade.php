@extends('layouts.main')

@section('title', __('terms.meta_title'))
@section('description', __('terms.meta_description'))
@section('keywords', 'terms and conditions, terms of use, coupons, deals, Coupons Arena')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/terms.css') }}">
@endpush

@section('content')
@php
    // Same translation keys as before: terms.{key}_title / terms.{key}_text
    // "welcome" is shown in the intro card, the rest are numbered sections.
    $sections = [
        'user_agreement'                => 'fa-handshake',
        'use_of_website'                => 'fa-globe',
        'account_registration'          => 'fa-user-plus',
        'content'                       => 'fa-file-alt',
        'user_submitted_content'        => 'fa-pen-square',
        'links_to_third_party_websites' => 'fa-link',
        'termination'                   => 'fa-user-slash',
        'limitation_of_liability'       => 'fa-balance-scale',
        'indemnification'               => 'fa-shield-alt',
        'governing_law'                 => 'fa-gavel',
        'changes_to_terms'              => 'fa-sync-alt',
        'contact_us'                    => 'fa-envelope',
    ];
@endphp

<main class="terms-page" id="top">

    {{-- ================= HERO ================= --}}
    <section class="terms-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="terms-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">@lang('common.home')</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('terms.title')</li>
                </ol>
            </nav>

            <div class="hero-icon"><i class="fas fa-file-contract"></i></div>
            <h1>@lang('terms.title')</h1>
        </div>
    </section>

    {{-- ================= WELCOME ================= --}}
    <section class="terms-intro">
        <div class="container">
            <div class="intro-card">
                <h2>@lang('terms.welcome_title')</h2>
                <p>@lang('terms.welcome_text')</p>
            </div>
        </div>
    </section>

    {{-- ================= TERMS ================= --}}
    <section class="terms-body">
        <div class="container">
            <div class="row g-4">

                {{-- Table of contents (desktop) --}}
                <aside class="col-lg-3">
                    <nav class="toc" aria-label="Terms sections">
                        <h2 class="toc-title"><i class="fas fa-list-ul"></i>@lang('terms.title')</h2>
                        @foreach($sections as $key => $icon)
                            <a href="#section-{{ $key }}">
                                <span class="n">{{ $loop->iteration }}</span>
                                <span>@lang('terms.' . $key . '_title')</span>
                            </a>
                        @endforeach
                    </nav>
                </aside>

                <div class="col-lg-9">
                    @foreach($sections as $key => $icon)
                    <article class="policy-card" id="section-{{ $key }}">
                        <div class="policy-icon"><i class="fas {{ $icon }}"></i></div>
                        <div class="policy-content">
                            <h2>
                                <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                @lang('terms.' . $key . '_title')
                            </h2>
                            <p>@lang('terms.' . $key . '_text')</p>

                            @if($key === 'contact_us')
                                <span class="contact-chip">
                                    <i class="fas fa-envelope"></i>@lang('terms.email')
                                </span>
                            @endif
                        </div>
                    </article>
                    @endforeach

                    <a href="#top" class="to-top"><i class="fas fa-arrow-up"></i></a>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection
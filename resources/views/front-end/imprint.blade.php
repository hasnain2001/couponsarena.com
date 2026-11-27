@extends('layouts.main')

@section('title')
@lang('imprint.meta_title')
@endsection
@section('description')
@lang('imprint.meta_description')
@endsection
@section('keywords')
@lang('imprint.keywords')
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/imprint.css') }}">
@endpush

@section('content')
@php
    $company = 'Coupons Arena Inc';
    $phone   = '+17473651163';
    $address = '3000 Hoffman Dr, Plano, TX, USA';
    $email   = __('imprint.contact_email');
    $mapSrc  = 'https://www.google.com/maps?q=' . urlencode($address) . '&output=embed';
    $mapLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address);
@endphp

<main class="imprint-page">

    {{-- ================= HERO ================= --}}
    <section class="imprint-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="imprint-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">{{ __('imprint.home') }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('imprint.imprint') }}</li>
                </ol>
            </nav>

            <div class="hero-icon"><i class="fas fa-building"></i></div>
            <h1>{{ __('imprint.imprint') }}</h1>
        </div>
    </section>

    {{-- ================= CONTACT ================= --}}
    <section class="imprint-main">
        <div class="container">
            <div class="imprint-card">
                <h2 class="card-heading">{{ __('imprint.contact_information') }}</h2>
                <div class="heading-accent"></div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="info-tile">
                                    <span class="info-icon"><i class="fas fa-building"></i></span>
                                    <span class="info-value">{{ $company }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <a class="info-tile" href="tel:{{ $phone }}">
                                    <span class="info-icon"><i class="fas fa-phone-alt"></i></span>
                                    <span class="info-value">{{ $phone }}</span>
                                </a>
                            </div>
                            <div class="col-12">
                                <a class="info-tile" href="{{ $mapLink }}" target="_blank" rel="noopener">
                                    <span class="info-icon"><i class="fas fa-map-marker-alt"></i></span>
                                    <span class="info-value">{{ $address }}</span>
                                </a>
                            </div>
                            <div class="col-12">
                                <a class="info-tile" href="mailto:{{ $email }}">
                                    <span class="info-icon"><i class="fas fa-envelope"></i></span>
                                    <span class="info-value">{{ $email }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="map-wrap">
                            <iframe src="{{ $mapSrc }}"
                                    title="{{ $company }}"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
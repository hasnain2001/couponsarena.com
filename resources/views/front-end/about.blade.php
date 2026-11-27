@extends('layouts.main')

@section('title', __('about.meta_title',['app' => config('app.name')]))
@section('description', __('about.meta_description'))
@section('keywords', 'deals, discounts, coupons, savings, affiliate marketing')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/about.css') }}">
@endpush

@section('content')
@php
    // A line is "present" only if it is translated and not empty (handles the blank heading-6/15/17 and the missing 18–22)
    $has  = fn ($key) => ($t = trans($key)) !== $key && trim($t) !== '';
    // Strip leading "2. " / "3." numbering from titles – the cards show their own number
    $clean = fn ($key) => trim(preg_replace('/^\s*\d+\s*\.\s*/', '', trans($key)));

    $savings = [
        ['icon' => 'fa-tags',        'title' => $clean('about.heading-7'),  'text' => 'about.heading-8'],
        ['icon' => 'fa-fire',        'title' => $clean('about.heading-9'),  'text' => 'about.heading-10'],
        ['icon' => 'fa-box-open',    'title' => $clean('about.heading-11'), 'text' => 'about.heading-12'],
        ['icon' => 'fa-balance-scale','title' => $clean('about.heading-13'), 'text' => 'about.heading-14'],
    ];

    // Keys are kept exactly as they are in your lang file (so other locales keep working)
    $why = [
        ['icon' => 'fa-shield-alt', 'title' => 'about.Access promotions you wont find anywhere else',          'text' => null],
        ['icon' => 'fa-th-large',   'title' => 'about.Personalized Recommendations:',                         'text' => 'about.Tailored deals based on your preferences.'],
        ['icon' => 'fa-bolt',       'title' => 'about.Real-Time Savings:',                                    'text' => 'about.Stay ahead with the latest and most up-to-date coupons.'],
        ['icon' => 'fa-users',      'title' => 'about.Community Engagement:',                                 'text' => 'about. Connect with fellow savers, share tips, and celebrate your successes.'],
    ];
@endphp

<div class="about-page">

    {{-- ================= HERO ================= --}}
    <section class="about-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="about-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">@lang('common.home')</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('common.about')</li>
                </ol>
            </nav>

            <div class="hero-icon"><i class="fas fa-store"></i></div>
            <h1>@lang('about.heading-1')</h1>
        </div>
    </section>

    {{-- ================= INTRO ================= --}}
    <section class="about-intro">
        <div class="container">
            <div class="intro-card">
                <p>{{ trim(trans('about.heading-2')) }}</p>
            </div>
        </div>
    </section>

    {{-- ================= VISION ================= --}}
    <section class="about-section">
        <div class="container">
            <div class="vision-card">
                <div class="v-icon"><i class="fas fa-bullseye"></i></div>
                <h2>@lang('about.heading-3')</h2>
                <p>@lang('about.heading-4')</p>
            </div>
        </div>
    </section>

    {{-- ================= SAVINGS POTENTIAL ================= --}}
    <section class="about-section">
        <div class="container">
            <div class="section-head">
                <h2>@lang('about.heading-5')</h2>
                @if($has('about.heading-6'))<p>@lang('about.heading-6')</p>@endif
            </div>

            <div class="row g-4">
                @foreach($savings as $i => $item)
                <div class="col-md-6 col-lg-3">
                    <article class="feature-card">
                        <span class="f-num">0{{ $i + 1 }}</span>
                        <div class="f-icon"><i class="fas {{ $item['icon'] }}"></i></div>
                        <h3>{{ $item['title'] }}</h3>
                        <p>@lang($item['text'])</p>
                    </article>
                </div>
                @endforeach
            </div>

            @if($has('about.heading-15'))
                <p class="text-center mt-4 mb-0">@lang('about.heading-15')</p>
            @endif
        </div>
    </section>

    {{-- ================= WHY COUPONS ARENA ================= --}}
    <section class="about-section">
        <div class="container">
            <div class="section-head">
                <h2>@lang('about.heading-16')</h2>
                @if($has('about.heading-17'))<p>@lang('about.heading-17')</p>@endif
            </div>

            <div class="row g-4">
                @foreach($why as $item)
                <div class="col-md-6">
                    <article class="why-card">
                        <div class="w-icon"><i class="fas {{ $item['icon'] }}"></i></div>
                        <div>
                            <h3>@lang($item['title'])</h3>
                            @if($item['text'] && $has($item['text']))<p>@lang($item['text'])</p>@endif
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= EXTRA BLOCKS (only shown once translated) ================= --}}
    @if($has('about.heading-18'))
    <section class="about-section">
        <div class="container">
            <div class="text-block">
                <h2>@lang('about.heading-18')</h2>
                @if($has('about.heading-19'))<p>@lang('about.heading-19')</p>@endif
            </div>
        </div>
    </section>
    @endif

    @if($has('about.heading-20'))
    <section class="about-section about-end">
        <div class="container">
            <div class="text-block">
                <h2>@lang('about.heading-20')</h2>
                @if($has('about.heading-21'))<p>@lang('about.heading-21')</p>@endif
                @if($has('about.heading-22'))<p>@lang('about.heading-22')</p>@endif
            </div>
        </div>
    </section>
    @else
    <div class="about-end"></div>
    @endif

</div>
@endsection
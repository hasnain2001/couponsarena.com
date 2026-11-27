@extends('layouts.main')

@section('title', __('contact.meta_title',['app' => config('app.name')]))
@section('description', __('contact.meta_description'))
@section('keywords', __('contact.meta_keywords'))

@push('styles')
<link rel="stylesheet" href="{{ asset('front/assets/css/contact.css') }}">
@endpush

@section('content')
<div class="contact-page">

    {{-- ================= HERO ================= --}}
    <section class="contact-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="contact-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url(app()->getLocale() . '/') }}">{{ __('common.home') }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ __('contact.breadcrumb') }}
                    </li>
                </ol>
            </nav>

            <div class="hero-icon"><i class="fas fa-paper-plane"></i></div>
            <h1>{{ __('contact.heading') }}</h1>
            <p>{{ __('contact.meta_description') }}</p>
        </div>
    </section>

    {{-- ================= FORM CARD ================= --}}
    <section class="contact-us">
        <div class="container">
            <div class="contact-card">

                <!-- Contact Image -->
                <div class="contact-visual">
                    <img src="{{ asset('front/assets/img/contact.png') }}"
                         alt="{{ __('contact.image_alt') }}"
                         loading="lazy">
                    <span class="visual-badge"><i class="fas fa-envelope-open-text"></i>{{ __('contact.breadcrumb') }}</span>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-wrap">
                    <h2 class="form-title">{{ __('contact.heading') }}</h2>
                    <div class="form-accent"></div>

                    @if(session('success'))
                        <div class="contact-alert" role="status"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
                    @endif

                    <form action="#" method="POST" class="contact-form row g-3" novalidate>
                        @csrf

                        <div class="col-md-6">
                            <label for="firstName" class="form-label">{{ __('contact.first_name') }}</label>
                            <div class="field">
                                <i class="far fa-user"></i>
                                <input type="text"
                                       class="form-control @error('firstName') is-invalid @enderror"
                                       id="firstName" name="firstName"
                                       value="{{ old('firstName') }}"
                                       placeholder="{{ __('contact.first_name_placeholder') }}"
                                       autocomplete="given-name" required>
                            </div>
                            @error('firstName')<span class="invalid-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="lastName" class="form-label">{{ __('contact.last_name') }}</label>
                            <div class="field">
                                <i class="far fa-user"></i>
                                <input type="text"
                                       class="form-control @error('lastName') is-invalid @enderror"
                                       id="lastName" name="lastName"
                                       value="{{ old('lastName') }}"
                                       placeholder="{{ __('contact.last_name_placeholder') }}"
                                       autocomplete="family-name" required>
                            </div>
                            @error('lastName')<span class="invalid-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">{{ __('contact.email_address') }}</label>
                            <div class="field">
                                <i class="far fa-envelope"></i>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email"
                                       value="{{ old('email') }}"
                                       placeholder="{{ __('contact.email_placeholder') }}"
                                       autocomplete="email" required>
                            </div>
                            @error('email')<span class="invalid-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="website" class="form-label">{{ __('contact.website_name') }}</label>
                            <div class="field">
                                <i class="fas fa-globe"></i>
                                <input type="text"
                                       class="form-control @error('website') is-invalid @enderror"
                                       id="website" name="website"
                                       value="{{ old('website') }}"
                                       placeholder="{{ __('contact.website_placeholder') }}" required>
                            </div>
                            @error('website')<span class="invalid-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label">{{ __('contact.message_label') }}</label>
                            <div class="field field--area">
                                <i class="far fa-comment-dots"></i>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="6"
                                          placeholder="{{ __('contact.message_placeholder') }}" required>{{ old('message') }}</textarea>
                            </div>
                            @error('message')<span class="invalid-text">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-12 pt-1">
                            <button type="submit" class="btn-send">
                                {{ __('contact.submit') }} <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection
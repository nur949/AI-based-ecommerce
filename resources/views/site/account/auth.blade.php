{{-- Shared frame for sign in, sign up and password pages: photo panel beside the form. --}}
@extends('layouts.site')
@section('body_class', 'page-auth')
@section('robots', 'noindex, follow')

@php $authBg = media(setting('auth_image')); @endphp

@section('content')
<section class="auth-stage">
    <div class="wrap auth-grid">
        <div class="auth-panel">
            @if ($authBg)<img class="auth-bg" src="{{ $authBg }}" alt="" width="700" height="900">@endif
            <div class="auth-copy">
                @hasSection('panel')
                    @yield('panel')
                @else
                    <p class="hero-kicker">{{ setting('site_name', 'Shohojkena') }} account</p>
                    <h2>Your routine, your orders, in one place.</h2>
                    <ul>
                        <li>{!! icon('receipt') !!} Every order and its delivery status</li>
                        <li>{!! icon('zap') !!} Faster checkout with saved details</li>
                        <li>{!! icon('gift') !!} Members-first offers and restock alerts</li>
                    </ul>
                @endif
            </div>
        </div>
        <div class="auth-card">
            @yield('form')
        </div>
    </div>
</section>
@endsection

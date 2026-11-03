@extends('site.account.auth')
@section('title', 'Wholesale account')
@section('robots', 'index, follow')
@section('description', 'Wholesale Korean skincare for salons, pharmacies and shops in Bangladesh. Open a business account at '.setting('site_name', 'Shohojkena').' for trade prices on authentic K-beauty.')

@section('panel')
    <p class="hero-kicker">Wholesale</p>
    <h2>Trade prices for salons, pharmacies and shops.</h2>
    <ul>
        <li>{!! icon('percent') !!} Wholesale price on every product that offers it</li>
        <li>{!! icon('building') !!} One account for your business orders and history</li>
        <li>{!! icon('check-circle') !!} Authentic stock, invoiced and delivered across Bangladesh</li>
    </ul>
@endsection

@section('form')
    @if ($customer?->isWholesale())
        <h1 class="auth-title">Your wholesale account is active</h1>
        <p class="auth-sub">{{ $customer->business_name }}: every product with a wholesale rate now shows it, from its minimum quantity up.</p>
        <a href="{{ route('shop') }}" class="btn btn-block btn-lg">Shop at wholesale prices {!! icon('arrow-right', 'icon icon-end') !!}</a>
    @elseif ($customer?->wholesale_status === 'pending')
        <h1 class="auth-title">We are reviewing your application</h1>
        <p class="auth-sub">{{ $customer->business_name }}, sent {{ $customer->wholesale_requested_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}. We usually reply within one working day. Until then you can shop at the normal price.</p>
        <a href="{{ route('shop') }}" class="btn btn-block btn-lg">Continue shopping</a>
    @else
        <h1 class="auth-title">Open a wholesale account</h1>
        <p class="auth-sub">{{ setting('wholesale_intro') }}</p>
        @if ($customer?->wholesale_status === 'rejected')
            <div class="note note-warn">Your last application was not approved{{ $customer->wholesale_note ? ': '.$customer->wholesale_note : '.' }} You can update the details and apply again.</div>
        @endif

        <form method="POST" action="{{ route('wholesale.apply') }}" class="auth-form" enctype="multipart/form-data" x-data="ajaxSubmitGuard" x-on:submit="lock">
            @csrf
            @include('site.partials.float-field', ['name' => 'business_name', 'label' => 'Business name', 'icon' => 'building', 'required' => true, 'value' => $customer?->business_name, 'autocomplete' => 'organization'])
            @include('site.partials.float-field', ['name' => 'business_address', 'label' => 'Business address', 'icon' => 'map-pin', 'type' => 'textarea', 'rows' => 2, 'required' => true, 'value' => $customer?->business_address])

            @guest('customer')
                @include('site.partials.float-field', ['name' => 'name', 'label' => 'Your name', 'icon' => 'user', 'required' => true, 'autocomplete' => 'name'])
                @include('site.partials.float-field', ['name' => 'phone', 'label' => 'Mobile number (01XXXXXXXXX)', 'icon' => 'phone', 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel'])
                @include('site.partials.float-field', ['name' => 'email', 'label' => 'Email (optional)', 'icon' => 'mail', 'type' => 'email', 'autocomplete' => 'email'])
                @include('site.partials.float-field', ['name' => 'password', 'label' => 'Create password', 'icon' => 'lock', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password'])
                @include('site.partials.float-field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'icon' => 'check-circle', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password'])
            @endguest

            <label class="file-field" for="trade_license">
                <span>Trade licence {{ setting('wholesale_require_license', '0') === '1' ? '' : '(optional)' }}</span>
                <input id="trade_license" name="trade_license" type="file" accept=".pdf,.jpg,.jpeg,.png" @if (setting('wholesale_require_license', '0') === '1') required @endif>
                <small>PDF, JPG or PNG, up to 4 MB. Only our team can see it.</small>
            </label>
            @error('trade_license')<div class="error ff-error">{{ $message }}</div>@enderror

            <button class="btn btn-block btn-lg" x-bind:class="btnClass">Send application {!! icon('arrow-right', 'icon icon-end') !!}</button>
        </form>
        @guest('customer')
            <p class="auth-switch">Already have an account? <a href="{{ route('account.login') }}" class="link-strong">Sign in</a>, then come back to apply.</p>
        @endguest
    @endif
@endsection

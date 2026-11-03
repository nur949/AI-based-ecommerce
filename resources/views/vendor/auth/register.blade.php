@extends('vendor.layout')
@section('title', 'Sell on '.setting('site_name', 'Shohojkena'))

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-12 col-lg-10 col-xl-9">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <h1 class="h1 mb-2">Sell on {{ setting('site_name', 'Shohojkena') }}</h1>
                <p class="text-secondary">{{ setting('vendor_intro') }}</p>
                <ol class="vendor-steps">
                    <li>Apply with your shop details</li>
                    <li>We review and approve your shop</li>
                    <li>List products; we check each one before it goes live</li>
                    <li>Earnings arrive after delivery; request a payout any time</li>
                </ol>
                <p class="small text-secondary">Commission: {{ rtrim(rtrim(number_format((float) setting('vendor_commission', 10), 2), '0'), '.') }}% of each product sold.</p>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <form class="card-body p-4" method="POST" action="{{ route('vendor.register.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3"><label class="form-label required" for="shop_name">Shop name</label><input class="form-control" id="shop_name" name="shop_name" value="{{ old('shop_name') }}" required maxlength="120"></div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6"><label class="form-label required" for="owner_name">Owner name</label><input class="form-control" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" required autocomplete="name"></div>
                            <div class="col-sm-6"><label class="form-label required" for="phone">Mobile number</label><input class="form-control" id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required autocomplete="tel"></div>
                        </div>
                        <div class="mb-3"><label class="form-label required" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
                        <div class="mb-3"><label class="form-label required" for="address">Shop or warehouse address</label><textarea class="form-control" id="address" name="address" rows="2" required maxlength="500">{{ old('address') }}</textarea></div>
                        <div class="mb-3"><label class="form-label" for="about">What do you sell?</label><textarea class="form-control" id="about" name="about" rows="3" maxlength="2000" placeholder="Brands, product types, where you source them">{{ old('about') }}</textarea></div>
                        <div class="mb-3"><label class="form-label" for="trade_license">Trade licence (optional)</label><input class="form-control" id="trade_license" name="trade_license" type="file" accept=".pdf,.jpg,.jpeg,.png"><small class="form-hint">PDF, JPG or PNG, up to 4 MB. Helps us approve you faster.</small></div>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6"><label class="form-label required" for="password">Password</label><input class="form-control" id="password" name="password" type="password" required autocomplete="new-password"><small class="form-hint">8+ characters with upper and lower case letters and a number.</small></div>
                            <div class="col-sm-6"><label class="form-label required" for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
                        </div>
                        <button class="btn btn-primary btn-lg w-100">Send application</button>
                        <p class="text-secondary small mt-3 mb-0">Already selling with us? <a href="{{ route('vendor.login') }}">Sign in</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

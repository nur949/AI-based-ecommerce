@extends('vendor.layout')
@section('title', 'Seller sign in')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h2 mb-1">Seller sign in</h1>
                <p class="text-secondary mb-4">Manage your products, orders and payouts on {{ setting('site_name', 'Shohojkena') }}.</p>
                <form method="POST" action="{{ route('vendor.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control form-control-lg" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="current-password">
                    </div>
                    <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1"><span class="form-check-label">Keep me signed in</span></label>
                    <button class="btn btn-primary btn-lg w-100">Sign in</button>
                </form>
            </div>
        </div>
        @if (setting('vendors_enabled', '0') === '1')
            <p class="text-center text-secondary mt-3">New seller? <a href="{{ route('vendor.register') }}">Apply to sell</a></p>
        @endif
        <p class="text-center text-secondary small">Forgot your password? Call {{ setting('hotline', '') }} and we will reset it.</p>
    </div>
</div>
@endsection

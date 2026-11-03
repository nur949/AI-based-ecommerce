@extends('layouts.site')
@section('title', 'Wholesale checkout')
@section('robots', 'noindex, nofollow')

@php
    $pm = old('payment_method', array_key_first($methods));
    $mobile = array_diff_key($methods, ['cod' => true]);
@endphp

@section('content')
<section class="ws">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('wholesale.dashboard') }}">Wholesale</a><span aria-current="page">Checkout</span></nav>
        <h1 class="ws-title">Wholesale checkout</h1>

        <form method="POST" action="{{ route('wholesale.place') }}" class="ws-grid" x-data="ajaxSubmitGuard" x-on:submit="lock">
            @csrf
            <div class="ws-list">
                @error('cart')<div class="note note-warn">{{ $message }}</div>@enderror

                <div class="co-card">
                    <div class="step-title"><b>1</b> Delivery</div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="customer_name">Receiver name</label>
                            <input class="input @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $customer->name) }}" required autocomplete="name">
                            @error('customer_name')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label>Phone</label>
                            <input class="input" value="{{ $customer->phone }}" disabled>
                        </div>
                    </div>
                    <div class="field">
                        <label for="address">Delivery address</label>
                        <textarea class="input @error('address') is-invalid @enderror" id="address" name="address" rows="2" required>{{ old('address', $customer->business_address) }}</textarea>
                        @error('address')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="choice-grid">
                        @foreach (['inside' => ['Inside Dhaka', (float) setting('shipping_inside_dhaka', 70)], 'outside' => ['Outside Dhaka', (float) setting('shipping_outside_dhaka', 130)]] as $key => [$label, $fee])
                            <label class="choice">
                                <input type="radio" name="area" value="{{ $key }}" @checked(old('area', 'inside') === $key)>
                                <div><div class="t">{{ $label }}</div><div class="d">Delivery {{ money($fee) }}</div></div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="co-card">
                    <div class="step-title"><b>2</b> Payment</div>
                    <div class="choice-grid">
                        @foreach ($methods as $key => $label)
                            <label class="choice">
                                <input type="radio" name="payment_method" value="{{ $key }}" @checked($pm === $key)>
                                <div><div class="t">{{ $label }}</div><div class="d">{{ $key === 'cod' ? 'Pay in cash when the order arrives' : 'Send money, then enter the transaction ID' }}</div></div>
                            </label>
                        @endforeach
                    </div>
                    @if ($mobile)
                        <p class="ws-muted">For {{ implode(' or ', $mobile) }}: send the total to
                            @foreach ($mobile as $key => $label)<strong>{{ $label }} {{ setting($key.'_number', '') }}</strong>@if (! $loop->last), @endif @endforeach,
                            then fill in the two fields below.</p>
                        <div class="form-grid">
                            <div class="field">
                                <label for="sender_number">Paid from number</label>
                                <input class="input @error('sender_number') is-invalid @enderror" id="sender_number" name="sender_number" type="tel" inputmode="numeric" value="{{ old('sender_number') }}" placeholder="01XXXXXXXXX">
                                @error('sender_number')<div class="error">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label for="transaction_id">Transaction ID</label>
                                <input class="input @error('transaction_id') is-invalid @enderror" id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}">
                                @error('transaction_id')<div class="error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    @endif
                    <div class="field">
                        <label for="note">Order note (optional)</label>
                        <textarea class="input" id="note" name="note" rows="2" maxlength="1000">{{ old('note') }}</textarea>
                    </div>
                </div>
            </div>

            <aside class="ws-side">
                <section class="ws-box">
                    <h2 class="ws-box-title">Order summary</h2>
                    @foreach ($cart['lines'] as $line)
                        <div class="ws-line">
                            <span class="ws-line-name">{{ $line->qty }} x {{ $line->product->name }}</span>
                            <b>{{ money($line->total) }}</b>
                        </div>
                    @endforeach
                    <div class="ws-total"><span>Subtotal</span><b>{{ money($cart['subtotal']) }}</b></div>
                    <p class="ws-muted">Delivery is added for the area you pick.</p>
                    @if ($cart['wholesale_error'])<p class="ws-warn">{{ $cart['wholesale_error'] }}</p>@endif
                    <button class="btn btn-block btn-lg" x-bind:class="btnClass" @disabled($cart['wholesale_error'])>Place wholesale order</button>
                    <a href="{{ route('wholesale.dashboard') }}" class="ws-link">Back to wholesale products</a>
                </section>
            </aside>
        </form>
    </div>
</section>
@endsection

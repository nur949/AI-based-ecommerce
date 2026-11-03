@extends('layouts.site')
@section('title', 'Wholesale dashboard')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="ws">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('account') }}">My account</a><span aria-current="page">Wholesale</span></nav>

        <header class="ws-head">
            <div>
                <h1 class="ws-title">{{ $customer->business_name }}</h1>
                <p class="ws-sub">Wholesale prices apply from each product's minimum quantity.@if ((float) setting('wholesale_min_order', 0) > 0) Orders start from {{ money((float) setting('wholesale_min_order')) }}.@endif</p>
            </div>
            <form class="ws-search" method="GET" action="{{ route('wholesale.dashboard') }}" role="search">
                <label for="ws-q" class="sr-only">Search wholesale products</label>
                <input id="ws-q" class="input" type="search" name="q" value="{{ $q }}" placeholder="Search by name or brand">
                @if ($categories->isNotEmpty())
                    <label for="ws-cat" class="sr-only">Category</label>
                    <select id="ws-cat" name="category" class="input select">
                        <option value="">All categories</option>
                        @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected($category?->id === $c->id)>{{ $c->name }}</option>@endforeach
                    </select>
                @endif
                <button class="btn btn-sm" type="submit">Search</button>
            </form>
        </header>

        <div class="ws-grid">
            <div class="ws-list">
                @forelse ($products as $p)
                    <article class="ws-row">
                        <a href="{{ route('product', $p->slug) }}" class="ws-img">
                            <img src="{{ media($p->image) }}" alt="{{ $p->name }}" width="96" height="96" loading="lazy">
                        </a>
                        <div class="ws-info">
                            @if ($p->brand)<span class="ws-brand">{{ $p->brand }}</span>@endif
                            <a href="{{ route('product', $p->slug) }}" class="ws-name">{{ $p->name }}</a>
                            <span class="ws-meta">Min {{ $p->wholesale_min_qty }} pcs @if ($p->variant_options) / {{ $p->variant_options[0]['label'] }} @endif / {{ $p->stock > 0 ? $p->stock.' in stock' : 'Out of stock' }}</span>
                        </div>
                        <div class="ws-price">
                            <strong>{{ money($p->wholesale_price) }}</strong>
                            <del>{{ money($p->final_price) }}</del>
                            <span>{{ (int) round(100 - $p->wholesale_price / max($p->final_price, 1) * 100) }}% below retail</span>
                        </div>
                        <form class="ws-add" method="POST" action="{{ route('wholesale.cart.add') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                            <label for="qty-{{ $p->id }}" class="sr-only">Quantity for {{ $p->name }}</label>
                            <input id="qty-{{ $p->id }}" class="input" type="number" name="qty" min="{{ $p->wholesale_min_qty }}" max="{{ max($p->stock, $p->wholesale_min_qty) }}" step="1" value="{{ $p->wholesale_min_qty }}" inputmode="numeric" @disabled($p->stock < $p->wholesale_min_qty)>
                            <button class="btn btn-sm" type="submit" @disabled($p->stock < $p->wholesale_min_qty)>{{ $p->stock < $p->wholesale_min_qty ? 'Not enough stock' : 'Add' }}</button>
                        </form>
                    </article>
                @empty
                    <div class="ws-empty">
                        {!! icon('search') !!}
                        <p>{{ $q !== '' || $category ? 'No wholesale products match that search.' : 'No products have a wholesale price yet.' }}</p>
                        @if ($q !== '' || $category)<a href="{{ route('wholesale.dashboard') }}" class="link-strong">Show all wholesale products</a>@endif
                    </div>
                @endforelse
                {{ $products->links('site.partials.pagination') }}
            </div>

            <aside class="ws-side">
                <section class="ws-box" aria-labelledby="ws-order-title">
                    <h2 id="ws-order-title" class="ws-box-title">Your wholesale order</h2>
                    @forelse ($cart['lines'] as $line)
                        <div class="ws-line">
                            <span class="ws-line-name">{{ $line->product->name }}</span>
                            <form method="POST" action="{{ route('wholesale.cart.update', $line->product->id) }}" class="ws-line-qty">
                                @csrf @method('PATCH')
                                <label for="line-{{ $line->product->id }}" class="sr-only">Quantity</label>
                                <input id="line-{{ $line->product->id }}" class="input" type="number" name="qty" min="0" step="1" value="{{ $line->qty }}" inputmode="numeric">
                                <button type="submit" class="ws-link">Update</button>
                            </form>
                            <b>{{ money($line->total) }}</b>
                        </div>
                    @empty
                        <p class="ws-muted">Add products from the list. Set a quantity of 0 to remove a line.</p>
                    @endforelse
                    @if ($cart['lines']->isNotEmpty())
                        <div class="ws-total"><span>Subtotal</span><b>{{ money($cart['subtotal']) }}</b></div>
                        @if ($cart['wholesale_error'])<p class="ws-warn">{{ $cart['wholesale_error'] }}</p>@endif
                        <a href="{{ route('wholesale.checkout') }}" class="btn btn-block @if ($cart['wholesale_error']) is-disabled @endif" @if ($cart['wholesale_error']) aria-disabled="true" @endif>Checkout</a>
                    @endif
                </section>

                @if ($orders->isNotEmpty())
                    <section class="ws-box" aria-labelledby="ws-orders-title">
                        <h2 id="ws-orders-title" class="ws-box-title">Recent wholesale orders</h2>
                        @foreach ($orders as $o)
                            <a href="{{ route('account.order', $o->order_number) }}" class="ws-order">
                                <span>{{ $o->order_number }}<small>{{ $o->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</small></span>
                                <span><b>{{ money($o->total) }}</b><small>{{ $o->status_label }}</small></span>
                            </a>
                        @endforeach
                    </section>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection

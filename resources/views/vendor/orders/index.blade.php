@extends('vendor.layout')
@section('title', 'Orders')
@section('heading', 'Orders')

@section('content')
<div class="card">
    <div class="card-body border-bottom py-3">
        <div class="filter-chips">
            <a href="{{ route('vendor.orders.index') }}" class="btn {{ $filter ? '' : 'active' }}">All</a>
            @foreach (\App\Models\VendorOrder::FULFILLMENT as $key => $label)
                <a href="{{ route('vendor.orders.index', ['show' => $key]) }}" class="btn {{ $filter === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <p class="small text-secondary mt-2 mb-0">Pack each order and hand it to {{ setting('site_name', 'Shohojkena') }}. We deliver it; your earning is added when the shopper receives it.</p>
    </div>
    <div class="list-group list-group-flush">
        @forelse ($orders as $vo)
            @php $closed = in_array($vo->order->status, ['cancelled', 'returned', 'delivered'], true); @endphp
            <div class="list-group-item">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    <strong>{{ $vo->order->order_number }}</strong>
                    <span class="badge bg-{{ \App\Models\Order::STATUS_COLORS[$vo->order->status] ?? 'secondary' }}-lt">{{ $vo->order->status_label }}</span>
                    <span class="small text-secondary">{{ dhaka_time($vo->order->created_at) }} / {{ $vo->order->area === 'outside' ? 'Outside Dhaka' : 'Inside Dhaka' }}</span>
                    <span class="ms-auto text-end small">Items {{ money($vo->items_total) }} / commission {{ money($vo->commission) }} / <b>you earn {{ money($vo->earning) }}</b></span>
                </div>
                <ul class="list-unstyled small mb-2">
                    @foreach ($vo->lines() as $item)
                        <li>{{ $item->qty }} x {{ $item->name }}@if ($item->variant || $item->color) ({{ trim($item->variant.' '.$item->color) }})@endif <span class="text-secondary">{{ money($item->total) }}</span></li>
                    @endforeach
                </ul>
                @if ($closed)
                    <span class="small text-secondary">{{ \App\Models\VendorOrder::FULFILLMENT[$vo->fulfillment] ?? '' }}{{ $vo->settled_at ? ', paid into your balance' : '' }}</span>
                @else
                    <form method="POST" action="{{ route('vendor.orders.update', $vo) }}" class="d-flex flex-wrap gap-2">
                        @csrf @method('PATCH')
                        @foreach (\App\Models\VendorOrder::FULFILLMENT as $key => $label)
                            <button name="fulfillment" value="{{ $key }}" class="btn btn-sm {{ $vo->fulfillment === $key ? 'btn-primary' : 'btn-outline-secondary' }}" @disabled($vo->fulfillment === $key)>{{ $label }}</button>
                        @endforeach
                    </form>
                @endif
            </div>
        @empty
            <div class="list-group-item text-center text-secondary py-5">No orders here yet.</div>
        @endforelse
    </div>
    @if ($orders->hasPages())<div class="card-footer">{{ $orders->links() }}</div>@endif
</div>
@endsection

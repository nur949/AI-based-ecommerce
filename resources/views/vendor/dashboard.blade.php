@extends('vendor.layout')
@section('title', 'Dashboard')
@section('heading', $vendor->shop_name)
@section('actions')<a href="{{ route('vendor.products.create') }}" class="btn btn-primary">Add product</a>@endsection

@section('content')
<div class="row row-cards mb-3">
    @foreach ([['Available to withdraw', money($available), route('vendor.earnings')], ['Waiting for delivery', money($pending), route('vendor.orders.index')], ['Sales this month', money($monthSales), route('vendor.orders.index')], ['Orders to pack', number_format($toPack), route('vendor.orders.index', ['show' => 'new'])]] as [$label, $value, $link])
        <div class="col-sm-6 col-xl-3">
            <a href="{{ $link }}" class="card card-sm card-link"><div class="card-body">
                <div class="text-secondary small">{{ $label }}</div>
                <div class="h2 m-0">{{ $value }}</div>
            </div></a>
        </div>
    @endforeach
</div>

<div class="row row-cards">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Latest orders</h2><a href="{{ route('vendor.orders.index') }}" class="ms-auto small">All orders</a></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Order</th><th>Status</th><th>Packing</th><th class="text-end">Your earning</th></tr></thead>
                    <tbody>
                    @forelse ($recent as $vo)
                        <tr>
                            <td>{{ $vo->order->order_number }}<div class="small text-secondary">{{ dhaka_time($vo->order->created_at) }}</div></td>
                            <td><span class="badge bg-{{ \App\Models\Order::STATUS_COLORS[$vo->order->status] ?? 'secondary' }}-lt">{{ $vo->order->status_label }}</span></td>
                            <td class="small">{{ \App\Models\VendorOrder::FULFILLMENT[$vo->fulfillment] ?? $vo->fulfillment }}</td>
                            <td class="text-end">{{ money($vo->earning) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-5">No orders yet. Orders appear here as soon as a shopper buys one of your products.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Products</h2></div>
            <div class="list-group list-group-flush">
                <a href="{{ route('vendor.products.index') }}" class="list-group-item d-flex justify-content-between"><span>Live in the shop</span><b>{{ $productCounts['live'] }}</b></a>
                <a href="{{ route('vendor.products.index') }}" class="list-group-item d-flex justify-content-between"><span>Waiting for review</span><b>{{ $productCounts['review'] }}</b></a>
                <a href="{{ route('vendor.products.index') }}" class="list-group-item d-flex justify-content-between"><span>5 or fewer in stock</span><b class="{{ $productCounts['low'] ? 'text-danger' : '' }}">{{ $productCounts['low'] }}</b></a>
            </div>
            <div class="card-body small text-secondary">Commission on your sales: {{ rtrim(rtrim(number_format($vendor->commissionRate(), 2), '0'), '.') }}%.</div>
        </div>
    </div>
</div>
@endsection

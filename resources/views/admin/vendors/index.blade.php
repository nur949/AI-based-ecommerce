@extends('admin.layout')
@section('title', 'Vendors')
@section('pretitle', 'Marketplace')
@section('actions')<a href="{{ route('admin.vendor-payouts.index') }}" class="btn btn-outline-secondary">Payout requests</a>@endsection

@section('content')
@if (setting('vendors_enabled', '0') !== '1')
    <div class="alert alert-warning">Seller sign-up is off. Turn it on in <a href="{{ route('admin.settings', 'marketplace') }}">Settings &gt; Wholesale &amp; vendors</a>. Approved vendors keep selling either way.</div>
@endif
@if ($reviewTotal)
    <div class="alert alert-info">{{ $reviewTotal }} vendor {{ \Illuminate\Support\Str::plural('product', $reviewTotal) }} waiting for review. Open a vendor to approve them.</div>
@endif
<div class="card">
    <div class="card-body border-bottom py-3">
        <form class="d-flex flex-wrap gap-2 align-items-center" method="GET">
            <div class="filter-chips">
                <a href="{{ route('admin.vendors.index') }}" class="btn {{ $status ? '' : 'active' }}">All</a>
                @foreach (\App\Models\Vendor::STATUSES as $key => $label)
                    <a href="{{ route('admin.vendors.index', ['status' => $key]) }}" class="btn {{ $status === $key ? 'active' : '' }}">{{ $label }} <span class="badge ms-1">{{ $counts[$key] ?? 0 }}</span></a>
                @endforeach
            </div>
            @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <div class="input-icon ms-auto" style="min-width:240px">
                <span class="input-icon-addon">{!! icon('search') !!}</span>
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Shop, email or phone">
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Shop</th><th>Status</th><th class="text-end">Products</th><th class="text-end">Commission</th><th class="text-end">Balance</th><th></th></tr></thead>
            <tbody>
            @forelse ($vendors as $v)
                <tr>
                    <td><a href="{{ route('admin.vendors.show', $v) }}" class="fw-semibold">{{ $v->shop_name }}</a><div class="small text-secondary">{{ $v->owner_name }} / {{ $v->phone }}</div></td>
                    <td><span class="badge {{ ['approved' => 'bg-green-lt', 'pending' => 'bg-yellow-lt', 'suspended' => 'bg-orange-lt', 'rejected' => 'bg-red-lt'][$v->status] ?? 'bg-secondary-lt' }}">{{ $v->status_label }}</span></td>
                    <td class="text-end">{{ $v->products_count }}@if ($v->review_count)<div class="small text-warning">{{ $v->review_count }} in review</div>@endif</td>
                    <td class="text-end">{{ rtrim(rtrim(number_format($v->commissionRate(), 2), '0'), '.') }}%</td>
                    <td class="text-end">{{ money((float) $v->balance) }}</td>
                    <td class="text-end"><a href="{{ route('admin.vendors.show', $v) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">No vendors yet. Sellers apply at {{ route('vendor.register') }}.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($vendors->hasPages())<div class="card-footer">{{ $vendors->links() }}</div>@endif
</div>
@endsection

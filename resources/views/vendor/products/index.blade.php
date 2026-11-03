@extends('vendor.layout')
@section('title', 'Products')
@section('heading', 'Products')
@section('actions')<a href="{{ route('vendor.products.create') }}" class="btn btn-primary">Add product</a>@endsection

@section('content')
<div class="card">
    <div class="card-body border-bottom py-3">
        <form method="GET" class="d-flex gap-2" role="search">
            <label for="q" class="visually-hidden">Search products</label>
            <input id="q" type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search your products" style="max-width:320px">
            <button class="btn btn-outline-secondary">Search</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Product</th><th class="text-end">Price</th><th class="text-end">Wholesale</th><th class="text-end">Stock</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><img src="{{ media($p->image) }}" alt="" class="table-img" loading="lazy"><div><div class="fw-semibold">{{ $p->name }}</div><div class="small text-secondary">{{ $p->category?->name }}</div></div></div></td>
                    <td class="text-end text-nowrap">{{ money($p->final_price) }}@if ($p->on_sale)<div class="small text-secondary"><del>{{ money($p->price) }}</del></div>@endif</td>
                    <td class="text-end text-nowrap">@if ($p->is_wholesale){{ money($p->wholesale_price) }}<div class="small text-secondary">min {{ $p->wholesale_min }}</div>@else<span class="text-secondary">-</span>@endif</td>
                    <td class="text-end {{ $p->stock <= 5 ? 'text-danger fw-semibold' : '' }}">{{ $p->stock }}</td>
                    <td>
                        @if (! $p->is_approved)<span class="badge bg-yellow-lt">In review</span>
                        @elseif (! $p->is_active)<span class="badge bg-secondary-lt">Hidden</span>
                        @else<span class="badge bg-green-lt">Live</span>@endif
                    </td>
                    <td class="text-end"><a href="{{ route('vendor.products.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">No products yet. <a href="{{ route('vendor.products.create') }}">Add your first product</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())<div class="card-footer">{{ $products->links() }}</div>@endif
</div>
@endsection

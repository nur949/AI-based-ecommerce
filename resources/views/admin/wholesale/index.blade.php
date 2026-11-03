@extends('admin.layout')
@section('title', 'Wholesale accounts')
@section('pretitle', 'Customers')

@section('content')
@if (setting('wholesale_enabled', '0') !== '1')
    <div class="alert alert-warning">Wholesale is switched off, so nobody can apply or see wholesale prices. Turn it on in <a href="{{ route('admin.settings', 'marketplace') }}">Settings &gt; Wholesale &amp; vendors</a>.</div>
@endif
<div class="card">
    <div class="card-body border-bottom py-3">
        <form class="d-flex flex-wrap gap-2 align-items-center" method="GET">
            <div class="filter-chips">
                @foreach (\App\Models\Customer::WHOLESALE_STATUSES as $key => $label)
                    <a href="{{ route('admin.wholesale.index', ['status' => $key]) }}" class="btn {{ $status === $key ? 'active' : '' }}">{{ $label }} <span class="badge ms-1">{{ $counts[$key] ?? 0 }}</span></a>
                @endforeach
            </div>
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="input-icon ms-auto" style="min-width:240px">
                <span class="input-icon-addon">{!! icon('search') !!}</span>
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Business, name or phone">
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Business</th><th>Contact</th><th>Applied</th><th>Licence</th><th></th></tr></thead>
            <tbody>
            @forelse ($accounts as $c)
                <tr>
                    <td><a href="{{ route('admin.wholesale.show', $c) }}" class="fw-semibold">{{ $c->business_name }}</a><div class="small text-secondary text-truncate" style="max-width:320px">{{ $c->business_address }}</div></td>
                    <td class="small">{{ $c->name }}<div class="text-secondary">{{ $c->phone }}</div></td>
                    <td class="small text-secondary text-nowrap">{{ $c->wholesale_requested_at ? dhaka_time($c->wholesale_requested_at) : '' }}</td>
                    <td>@if ($c->trade_license)<a href="{{ route('admin.wholesale.license', $c) }}" target="_blank" rel="noopener">View</a>@else<span class="text-secondary small">None</span>@endif</td>
                    <td class="text-end"><a href="{{ route('admin.wholesale.show', $c) }}" class="btn btn-sm btn-outline-secondary">Review</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">No {{ strtolower(\App\Models\Customer::WHOLESALE_STATUSES[$status]) }} wholesale accounts.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($accounts->hasPages())<div class="card-footer">{{ $accounts->links() }}</div>@endif
</div>
@endsection

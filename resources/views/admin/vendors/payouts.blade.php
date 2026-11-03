@extends('admin.layout')
@section('title', 'Vendor payouts')
@section('pretitle', 'Marketplace')

@section('content')
<div class="card">
    <div class="card-body border-bottom py-3">
        <div class="filter-chips">
            @foreach (\App\Models\VendorPayout::STATUSES as $key => $label)
                <a href="{{ route('admin.vendor-payouts.index', ['status' => $key]) }}" class="btn {{ $status === $key ? 'active' : '' }}">{{ $label }} <span class="badge ms-1">{{ $counts[$key] ?? 0 }}</span></a>
            @endforeach
        </div>
        <p class="small text-secondary mt-2 mb-0">Send the money from your bKash, Nagad or bank first, then mark it paid with the transaction reference.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Vendor</th><th class="text-end">Amount</th><th>Send to</th><th>Requested</th><th></th></tr></thead>
            <tbody>
            @forelse ($payouts as $p)
                <tr>
                    <td><a href="{{ route('admin.vendors.show', $p->vendor_id) }}">{{ $p->vendor?->shop_name }}</a><div class="small text-secondary">{{ $p->vendor?->phone }}</div></td>
                    <td class="text-end fw-semibold text-nowrap">{{ money($p->amount) }}</td>
                    <td class="small" style="overflow-wrap:anywhere;max-width:260px">{{ \App\Models\Vendor::PAYOUT_METHODS[$p->method] ?? $p->method }}: {{ $p->account }}</td>
                    <td class="small text-secondary text-nowrap">{{ dhaka_time($p->created_at) }}@if ($p->processed_at)<div>Done {{ dhaka_time($p->processed_at) }}</div>@endif</td>
                    <td>
                        @if ($p->status === 'requested')
                            <form method="POST" action="{{ route('admin.vendor-payouts.pay', $p) }}" class="d-flex gap-2 mb-2">@csrf<input type="text" name="reference" class="form-control form-control-sm" placeholder="Transaction ref" required maxlength="100" aria-label="Transaction reference"><button class="btn btn-sm btn-primary">Mark paid</button></form>
                            <form method="POST" action="{{ route('admin.vendor-payouts.reject', $p) }}" class="d-flex gap-2">@csrf<input type="text" name="note" class="form-control form-control-sm" placeholder="Reason" required maxlength="500" aria-label="Reason"><button class="btn btn-sm btn-outline-danger">Reject</button></form>
                        @else
                            <span class="small text-secondary">{{ $p->reference ?: $p->note }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">No {{ strtolower(\App\Models\VendorPayout::STATUSES[$status]) }} payouts.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($payouts->hasPages())<div class="card-footer">{{ $payouts->links() }}</div>@endif
</div>
@endsection

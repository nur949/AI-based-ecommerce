@extends('vendor.layout')
@section('title', 'Earnings')
@section('heading', 'Earnings')

@section('content')
<div class="row row-cards mb-3">
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Balance</div><div class="h2 m-0">{{ money($balance) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Available to withdraw</div><div class="h2 m-0">{{ money($available) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Waiting for delivery</div><div class="h2 m-0">{{ money($pending) }}</div></div></div></div>
</div>

<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Request a payout</h2></div>
            <form class="card-body" method="POST" action="{{ route('vendor.payout') }}">
                @csrf
                @if ($vendor->payout_method)
                    <p class="small text-secondary">Paid to your {{ \App\Models\Vendor::PAYOUT_METHODS[$vendor->payout_method] ?? $vendor->payout_method }} account ending {{ substr(preg_replace('/\D/', '', (string) $vendor->payout_account), -4) }}. <a href="{{ route('vendor.profile') }}">Change</a></p>
                    <label class="form-label" for="amount">Amount</label>
                    <input class="form-control mb-2" id="amount" name="amount" type="number" step="1" min="{{ (float) setting('vendor_min_payout', 500) }}" max="{{ floor($available) }}" value="{{ old('amount', floor($available)) }}" required>
                    <small class="form-hint mb-3">Smallest payout {{ money((float) setting('vendor_min_payout', 500)) }}.</small>
                    <button class="btn btn-primary w-100" @disabled($available < (float) setting('vendor_min_payout', 500))>Request payout</button>
                @else
                    <p class="text-secondary mb-2">Add your bKash, Nagad or bank account first.</p>
                    <a href="{{ route('vendor.profile') }}" class="btn btn-outline-primary w-100">Add payout account</a>
                @endif
            </form>
        </div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">Payouts</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($payouts as $p)
                    <div class="list-group-item d-flex justify-content-between">
                        <span>{{ money($p->amount) }}<div class="small text-secondary">{{ dhaka_time($p->created_at) }}</div>@if ($p->status === 'rejected' && $p->note)<div class="small text-danger">{{ $p->note }}</div>@endif</span>
                        <span class="badge {{ $p->status === 'paid' ? 'bg-green-lt' : ($p->status === 'rejected' ? 'bg-red-lt' : 'bg-yellow-lt') }} align-self-start">{{ \App\Models\VendorPayout::STATUSES[$p->status] }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-secondary">No payouts yet.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Ledger</h2></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Date</th><th>Entry</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                    @forelse ($ledger as $l)
                        <tr>
                            <td class="small text-secondary text-nowrap">{{ dhaka_time($l->created_at) }}</td>
                            <td class="small">{{ \App\Models\VendorLedger::TYPES[$l->type] ?? $l->type }}<div class="text-secondary" style="overflow-wrap:anywhere">{{ $l->note }}</div></td>
                            <td class="text-end text-nowrap {{ $l->amount < 0 ? 'text-danger' : 'text-success' }}">{{ $l->amount < 0 ? '-' : '+' }}{{ money(abs((float) $l->amount)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-5">Earnings appear here when your orders are delivered.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($ledger->hasPages())<div class="card-footer">{{ $ledger->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection

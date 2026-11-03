@extends('admin.layout')
@section('title', $vendor->shop_name)
@section('pretitle', 'Vendor')

@section('content')
<div class="row row-cards mb-3">
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Balance</div><div class="h2 m-0">{{ money($balance) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Available after open requests</div><div class="h2 m-0">{{ money($available) }}</div></div></div></div>
    <div class="col-sm-4"><div class="card card-sm"><div class="card-body"><div class="text-secondary small">Waiting for delivery</div><div class="h2 m-0">{{ money($pending) }}</div></div></div></div>
</div>

<div class="row row-cards">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Shop</h3><span class="ms-auto badge {{ $vendor->isApproved() ? 'bg-green-lt' : 'bg-yellow-lt' }}">{{ $vendor->status_label }}</span></div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-4">Owner</dt><dd class="col-8">{{ $vendor->owner_name }}</dd>
                    <dt class="col-4">Contact</dt><dd class="col-8">{{ $vendor->phone }}<br>{{ $vendor->email }}</dd>
                    <dt class="col-4">Address</dt><dd class="col-8" style="overflow-wrap:anywhere">{{ $vendor->address }}</dd>
                    @if ($vendor->about)<dt class="col-4">Sells</dt><dd class="col-8" style="overflow-wrap:anywhere">{{ $vendor->about }}</dd>@endif
                    <dt class="col-4">Licence</dt><dd class="col-8">@if ($vendor->trade_license)<a href="{{ route('admin.vendors.license', $vendor) }}" target="_blank" rel="noopener">Open document</a>@else Not uploaded @endif</dd>
                    <dt class="col-4">Payout</dt><dd class="col-8">{{ $vendor->payout_method ? (\App\Models\Vendor::PAYOUT_METHODS[$vendor->payout_method] ?? '').': '.$vendor->payout_account : 'Not set' }}</dd>
                    <dt class="col-4">Joined</dt><dd class="col-8">{{ dhaka_time($vendor->created_at) }}</dd>
                </dl>
            </div>
            <form class="card-footer" method="POST" action="{{ route('admin.vendors.status', $vendor) }}">
                @csrf
                <div class="d-flex flex-wrap gap-2">
                    <select name="status" class="form-select w-auto" aria-label="Status">
                        @foreach (\App\Models\Vendor::STATUSES as $key => $label)<option value="{{ $key }}" @selected($vendor->status === $key)>{{ $label }}</option>@endforeach
                    </select>
                    <input type="text" name="admin_note" class="form-control" style="flex:1;min-width:160px" maxlength="500" value="{{ $vendor->admin_note }}" placeholder="Note shown to the vendor">
                    <button class="btn btn-primary">Save status</button>
                </div>
            </form>
        </div>

        <form class="card mb-3" method="POST" action="{{ route('admin.vendors.commission', $vendor) }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Commission</h3></div>
            <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                <div class="input-group" style="max-width:200px"><input type="number" name="commission_rate" class="form-control" min="0" max="90" step="0.01" value="{{ $vendor->commission_rate }}" placeholder="{{ (float) setting('vendor_commission', 10) }}"><span class="input-group-text">%</span></div>
                <button class="btn btn-outline-primary">Save</button>
                <small class="text-secondary w-100">Empty uses the default ({{ (float) setting('vendor_commission', 10) }}%). Applies to new orders only.</small>
            </div>
        </form>

        <form class="card" method="POST" action="{{ route('admin.vendors.adjust', $vendor) }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Manual ledger entry</h3></div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-sm-4"><input type="number" name="amount" step="0.01" class="form-control" placeholder="-250 or 500" required aria-label="Amount"></div>
                    <div class="col-sm-8"><input type="text" name="note" class="form-control" maxlength="255" placeholder="Reason, for example damaged stock" required aria-label="Reason"></div>
                </div>
                <small class="text-secondary">Positive adds to the vendor balance, negative takes from it.</small>
            </div>
            <div class="card-footer text-end"><button class="btn btn-outline-secondary">Add entry</button></div>
        </form>
    </div>

    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Waiting for review</h3></div>
            <div class="list-group list-group-flush">
                @forelse ($review as $p)
                    <div class="list-group-item d-flex align-items-center gap-3">
                        <img src="{{ media($p->image) }}" alt="" class="table-img" loading="lazy">
                        <div class="flex-grow-1 min-w-0"><div class="fw-semibold text-truncate">{{ $p->name }}</div><div class="small text-secondary">{{ money($p->price) }} / stock {{ $p->stock }} / updated {{ dhaka_time($p->updated_at) }}</div></div>
                        <a href="{{ route('admin.resource.edit', ['products', $p->id]) }}" class="btn btn-sm btn-outline-secondary">Check</a>
                        <form method="POST" action="{{ route('admin.vendors.products.approve', [$vendor, $p]) }}">@csrf<button class="btn btn-sm btn-primary">Approve</button></form>
                    </div>
                @empty
                    <div class="list-group-item text-secondary">Nothing to review.</div>
                @endforelse
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Live products</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <tbody>
                    @forelse ($products as $p)
                        <tr><td>{{ $p->name }}</td><td class="text-end text-nowrap">{{ money($p->final_price) }}</td><td class="text-end">{{ $p->stock }}</td><td>@unless ($p->is_active)<span class="badge bg-secondary-lt">Hidden</span>@endunless</td></tr>
                    @empty
                        <tr><td class="text-secondary">No live products.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Ledger</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <tbody>
                    @forelse ($ledger as $l)
                        <tr>
                            <td class="small text-secondary text-nowrap">{{ dhaka_time($l->created_at) }}</td>
                            <td class="small">{{ \App\Models\VendorLedger::TYPES[$l->type] ?? $l->type }}<div class="text-secondary">{{ $l->note }}</div></td>
                            <td class="text-end text-nowrap {{ $l->amount < 0 ? 'text-danger' : 'text-success' }}">{{ $l->amount < 0 ? '-' : '+' }}{{ money(abs((float) $l->amount)) }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary">No entries yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layout')
@section('title', $customer->business_name)
@section('pretitle', 'Wholesale account')

@section('content')
<div class="row row-cards">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Application</h3><span class="ms-auto badge {{ $customer->wholesale_status === 'approved' ? 'bg-green-lt' : ($customer->wholesale_status === 'rejected' ? 'bg-red-lt' : 'bg-yellow-lt') }}">{{ $customer->wholesale_status_label }}</span></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Business</dt><dd class="col-sm-8">{{ $customer->business_name }}</dd>
                    <dt class="col-sm-4">Address</dt><dd class="col-sm-8" style="overflow-wrap:anywhere">{{ $customer->business_address }}</dd>
                    <dt class="col-sm-4">Contact</dt><dd class="col-sm-8">{{ $customer->name }}, {{ $customer->phone }}@if ($customer->email)<br>{{ $customer->email }}@endif</dd>
                    <dt class="col-sm-4">Applied</dt><dd class="col-sm-8">{{ $customer->wholesale_requested_at ? dhaka_time($customer->wholesale_requested_at) : '' }}</dd>
                    @if ($customer->wholesale_approved_at)<dt class="col-sm-4">Approved</dt><dd class="col-sm-8">{{ dhaka_time($customer->wholesale_approved_at) }}</dd>@endif
                    <dt class="col-sm-4">Trade licence</dt><dd class="col-sm-8">@if ($customer->trade_license)<a href="{{ route('admin.wholesale.license', $customer) }}" target="_blank" rel="noopener">Open document</a>@else Not uploaded @endif</dd>
                    @if ($customer->wholesale_note)<dt class="col-sm-4">Reason given</dt><dd class="col-sm-8">{{ $customer->wholesale_note }}</dd>@endif
                </dl>
            </div>
            <div class="card-footer d-flex flex-wrap gap-2">
                @if ($customer->wholesale_status !== 'approved')
                    <form method="POST" action="{{ route('admin.wholesale.approve', $customer) }}">@csrf<button class="btn btn-primary">Approve wholesale access</button></form>
                @endif
                <form method="POST" action="{{ route('admin.wholesale.reject', $customer) }}" class="d-flex flex-wrap gap-2 flex-grow-1">
                    @csrf
                    <input type="text" name="note" class="form-control" style="min-width:200px;flex:1" maxlength="500" placeholder="Reason shown to the customer (optional)">
                    <button class="btn btn-outline-danger">{{ $customer->wholesale_status === 'approved' ? 'Revoke access' : 'Reject' }}</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Wholesale orders</h3></div>
            <div class="list-group list-group-flush">
                @forelse ($orders as $o)
                    <a href="{{ route('admin.orders.show', $o) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>{{ $o->order_number }}<div class="small text-secondary">{{ dhaka_time($o->created_at) }}</div></span>
                        <span class="text-end">{{ money($o->total) }}<div class="small text-secondary">{{ $o->status_label }}</div></span>
                    </a>
                @empty
                    <div class="list-group-item text-secondary">No wholesale orders yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

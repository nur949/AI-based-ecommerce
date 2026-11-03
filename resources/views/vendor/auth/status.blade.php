@extends('vendor.layout')
@section('title', 'Application status')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card"><div class="card-body p-4">
            <span class="badge {{ $vendor->status === 'pending' ? 'bg-yellow-lt' : 'bg-red-lt' }} mb-3">{{ $vendor->status_label }}</span>
            @if ($vendor->status === 'pending')
                <h1 class="h2">Thanks, {{ $vendor->owner_name }}. We are reviewing {{ $vendor->shop_name }}.</h1>
                <p class="text-secondary mb-0">We usually reply within two working days by SMS or a call to {{ $vendor->phone }}. Once approved, this page opens your seller dashboard.</p>
            @elseif ($vendor->status === 'suspended')
                <h1 class="h2">{{ $vendor->shop_name }} is paused</h1>
                <p class="text-secondary">Your products are hidden from the shop for now.@if ($vendor->admin_note) Reason: {{ $vendor->admin_note }}@endif</p>
                <p class="text-secondary mb-0">Call {{ setting('hotline', '') }} to sort it out.</p>
            @else
                <h1 class="h2">We could not approve {{ $vendor->shop_name }}</h1>
                <p class="text-secondary mb-0">@if ($vendor->admin_note){{ $vendor->admin_note }} @endif Call {{ setting('hotline', '') }} if you have questions.</p>
            @endif
        </div></div>
    </div>
</div>
@endsection

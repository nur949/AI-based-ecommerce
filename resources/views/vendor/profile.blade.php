@extends('vendor.layout')
@section('title', 'Shop profile')
@section('heading', 'Shop profile')

@section('content')
<div class="row row-cards">
    <div class="col-lg-7">
        <form class="card" method="POST" action="{{ route('vendor.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="card-header"><h2 class="card-title">Shop details</h2></div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6"><label class="form-label required" for="shop_name">Shop name</label><input class="form-control" id="shop_name" name="shop_name" value="{{ old('shop_name', $vendor->shop_name) }}" required></div>
                    <div class="col-sm-6"><label class="form-label required" for="owner_name">Owner name</label><input class="form-control" id="owner_name" name="owner_name" value="{{ old('owner_name', $vendor->owner_name) }}" required></div>
                </div>
                <div class="mb-3"><label class="form-label">Email and mobile</label><input class="form-control" value="{{ $vendor->email }} / {{ $vendor->phone }}" disabled><small class="form-hint">To change these, call {{ setting('hotline', '') }}.</small></div>
                <div class="mb-3"><label class="form-label required" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="2" required>{{ old('address', $vendor->address) }}</textarea></div>
                <div class="mb-3"><label class="form-label" for="about">About the shop</label><textarea class="form-control" id="about" name="about" rows="3">{{ old('about', $vendor->about) }}</textarea></div>
                <div class="mb-3"><label class="form-label" for="logo">Logo</label>
                    <div class="d-flex align-items-center gap-3">
                        @if ($vendor->logo)<img src="{{ media($vendor->logo) }}" alt="" width="56" height="56" style="object-fit:cover">@endif
                        <input class="form-control" id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>
                <hr>
                <h3 class="h4">Payout account</h3>
                <div class="row g-3">
                    <div class="col-sm-5">
                        <label class="form-label" for="payout_method">Method</label>
                        <select class="form-select" id="payout_method" name="payout_method">
                            <option value="">Not set</option>
                            @foreach (\App\Models\Vendor::PAYOUT_METHODS as $key => $label)<option value="{{ $key }}" @selected(old('payout_method', $vendor->payout_method) === $key)>{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-sm-7">
                        <label class="form-label" for="payout_account">Account</label>
                        <input class="form-control" id="payout_account" name="payout_account" value="" maxlength="300" placeholder="{{ $vendor->payout_account ? 'Saved, ending '.substr(preg_replace('/\D/', '', (string) $vendor->payout_account), -4).'. Type to replace.' : 'bKash/Nagad number, or bank, branch, account name and number' }}">
                    </div>
                </div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Save shop details</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <form class="card" method="POST" action="{{ route('vendor.profile.password') }}">
            @csrf @method('PUT')
            <div class="card-header"><h2 class="card-title">Password</h2></div>
            <div class="card-body">
                <div class="mb-3"><label class="form-label" for="current_password">Current password</label><input class="form-control" id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
                <div class="mb-3"><label class="form-label" for="new_password">New password</label><input class="form-control" id="new_password" name="password" type="password" required autocomplete="new-password"></div>
                <div class="mb-0"><label class="form-label" for="password_confirmation">Confirm new password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-outline-primary">Change password</button></div>
        </form>
    </div>
</div>
@endsection

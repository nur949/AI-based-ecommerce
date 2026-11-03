<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Seller panel') | {{ setting('site_name', 'CareMi') }} Sellers</title>
@if ($favicon = brand_favicon())<link rel="icon" type="image/png" href="{{ $favicon }}">@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
<link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ filemtime(public_path('assets/admin/admin.css')) }}">
<style nonce="{{ $cspNonce ?? '' }}">{!! \App\Http\Controllers\Admin\AppearanceController::adminCss() !!}</style>
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
  var pref = 'system';
  try { pref = localStorage.getItem('caremi-admin-theme') || 'system'; } catch (e) {}
  var dark = pref === 'dark' || (pref === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
  document.documentElement.setAttribute('data-theme-pref', pref);
  document.documentElement.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
})();
</script>
</head>
<body>
@php $seller = auth('vendor')->user(); @endphp
<div class="page">
  <header class="navbar navbar-expand-md d-print-none vendor-bar">
    <div class="container-xl">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#vendor-menu" aria-controls="vendor-menu" aria-expanded="false" aria-label="Open menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a href="{{ $seller?->isApproved() ? route('vendor.dashboard') : route('home') }}" class="navbar-brand me-3">
        @if ($logo = brand_logo())<img src="{{ $logo }}" alt="{{ setting('site_name', 'CareMi') }}" height="32">@else{{ setting('site_name', 'CareMi') }}@endif
        <span class="vendor-bar-tag">Sellers</span>
      </a>
      @if ($seller)
        <div class="navbar-nav flex-row order-md-last ms-auto align-items-center gap-2">
          <span class="d-none d-sm-inline text-secondary small text-truncate" style="max-width:180px">{{ $seller->shop_name }}</span>
          <form method="POST" action="{{ route('vendor.logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Sign out</button></form>
        </div>
        @if ($seller->isApproved())
          <div class="collapse navbar-collapse" id="vendor-menu">
            <ul class="navbar-nav">
              @foreach ([['vendor.dashboard', 'Dashboard', 'vendor.dashboard'], ['vendor.products.index', 'Products', 'vendor.products.*'], ['vendor.orders.index', 'Orders', 'vendor.orders.*'], ['vendor.earnings', 'Earnings', 'vendor.earnings'], ['vendor.profile', 'Shop profile', 'vendor.profile']] as [$route, $label, $match])
                <li class="nav-item {{ request()->routeIs($match) ? 'active' : '' }}"><a class="nav-link" href="{{ route($route) }}">{{ $label }}</a></li>
              @endforeach
            </ul>
          </div>
        @endif
      @endif
    </div>
  </header>

  <div class="page-wrapper">
    <div class="page-body">
      <div class="container-xl">
        @hasSection('heading')
          <div class="page-header mb-3 mt-0">
            <div class="row align-items-center g-2">
              <div class="col"><h1 class="page-title">@yield('heading')</h1></div>
              @hasSection('actions')<div class="col-auto">@yield('actions')</div>@endif
            </div>
          </div>
        @endif
        @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0 ps-3">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>@endif
        @yield('content')
      </div>
    </div>
    <footer class="footer footer-transparent d-print-none"><div class="container-xl small text-secondary">Developed by Fara IT Fusion Ltd.</div></footer>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
</body>
</html>

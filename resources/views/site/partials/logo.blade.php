@php $light = $light ?? false; $logoSrc = brand_logo($light); @endphp
@if ($logoSrc)
    <img src="{{ $logoSrc }}" alt="{{ setting('site_name', 'Shohojkena') }}" class="logo-img" width="150" height="48">
@else
    {{-- Typeset wordmark until the client uploads logo artwork in Settings > Branding. --}}
    <span class="wordmark">
        <span class="wm-name">Shohoj<span class="wm-mi">kena<svg class="wm-leaf" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20c0-9 6-15 16-16-1 10-7 16-16 16z" fill="currentColor"/><path d="M5 19c3-4 6-7 10-9" stroke="var(--wm-vein, #FAF8F3)" stroke-width="1.4" fill="none" stroke-linecap="round"/></svg></span></span>
        <span class="wm-tag">{{ setting('site_tagline', 'Korean Skincare Destination') }}</span>
    </span>
@endif

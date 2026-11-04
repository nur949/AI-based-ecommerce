{{-- Sections built in Admin > Storefront > Home sections (and Home tiles), for one spot on the home page.
     Each section has a layout: product rows, tabbed rows, image cards, round pictures, coupon
     tickets or brand offers. Empty sections are skipped. --}}
@foreach ($homeSections->get($position, collect()) as $hs)
    @php
        $layout = $hs->layout ?: 'products';
        $tiles = in_array($layout, ['tiles', 'wide', 'circles'], true) ? $hs->tiles : collect();
        $coupons = $layout === 'coupons' ? \App\Models\Coupon::where('is_active', true)->where('show_on_home', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('min_order')->take(6)->get() : collect();
        $brandOffers = $layout === 'brands' ? $hs->brandOffers() : collect();
        $tabs = $layout === 'tabs' ? $hs->tabs() : collect();
        $products = $layout === 'products' ? $hs->items : collect();
        $empty = match ($layout) {
            'tiles', 'wide', 'circles' => $tiles->isEmpty(),
            'coupons' => $coupons->isEmpty(),
            'brands' => $brandOffers->isEmpty(),
            'tabs' => $tabs->isEmpty(),
            default => $products->isEmpty(),
        };
        $viewAll = in_array($layout, ['products', 'tabs'], true) ? $hs->viewAllUrl() : null;
    @endphp
    @continue($empty)
    <section class="section home-custom hs-{{ $layout }} {{ $hs->tint ? 'tint-'.$hs->tint : '' }}">
        <div class="wrap">
            <div class="sec-head">
                <div class="sec-head-main">
                    <h2 class="sec-title">{{ $hs->title }}</h2>
                    @if ($hs->subtitle)<p class="sec-aside">{{ $hs->subtitle }}</p>@endif
                </div>
                @if ($viewAll)
                    <a href="{{ $viewAll }}" class="link-arrow">{{ $hs->button_text ?: 'View All' }} {!! icon('arrow-right') !!}</a>
                @endif
            </div>

            @switch($layout)
                @case('tiles')
                    {{-- Square promo artwork, three across; a swipe row on phones. --}}
                    <div class="pslider" x-data="slider">
                        <div class="ps-track hst-track" data-track>
                            @foreach ($tiles as $t)
                                <a href="{{ $t->link() }}" class="hst">
                                    @if ($t->image)<img src="{{ media($t->image) }}" alt="{{ $t->title }}" loading="lazy" width="800" height="800">@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('wide')
                    <div class="pslider" x-data="slider">
                        <div class="ps-track hsw-track" data-track>
                            @foreach ($tiles as $t)
                                <a href="{{ $t->link() }}" class="hsw">
                                    @if ($t->image)<img src="{{ media($t->image) }}" alt="" loading="lazy" width="960" height="600">@endif
                                    <span class="hsw-copy">
                                        <strong>{{ $t->title }}</strong>
                                        @if ($t->badge)<span class="hsw-badge">{{ $t->badge }}</span>@endif
                                        @if ($t->subtitle)<span class="hsw-sub">{{ $t->subtitle }}</span>@endif
                                        <span class="hsw-btn">Shop now {!! icon('arrow-right') !!}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('circles')
                    <div class="hsc-panel">
                        <div class="hsc-row">
                            @foreach ($tiles as $t)
                                <a href="{{ $t->link() }}" class="hsc">
                                    <span class="hsc-ring">@if ($t->image)<img src="{{ media($t->image) }}" alt="" loading="lazy" width="320" height="320">@endif</span>
                                    <span class="hsc-name">{{ $t->title }}</span>
                                    @if ($t->subtitle)<span class="hsc-sub">{{ $t->subtitle }}</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('coupons')
                    <div class="pslider" x-data="slider">
                        <div class="ps-track hsk-track" data-track>
                            @foreach ($coupons as $c)
                                @php $value = $c->type === 'percent' ? rtrim(rtrim(number_format((float) $c->value, 2), '0'), '.').'% off' : money((float) $c->value).' off'; @endphp
                                <div class="ticket">
                                    <div class="ticket-main">
                                        <strong class="ticket-title">{{ $c->title ?: $value }}</strong>
                                        <p class="ticket-text">{{ $c->description ?: 'On orders'.((float) $c->min_order > 0 ? ' over '.money((float) $c->min_order) : '').'.' }}</p>
                                        <button type="button" class="ticket-code" data-copy="{{ $c->code }}" aria-label="Copy coupon code {{ $c->code }}">{{ $c->code }} {!! icon('copy') !!}</button>
                                    </div>
                                    <div class="ticket-side">
                                        @if ((float) $c->min_order > 0)<span class="ticket-spend">Spend {{ money((float) $c->min_order) }}</span>@endif
                                        <span class="ticket-value">{{ $c->type === 'percent' ? rtrim(rtrim(number_format((float) $c->value, 2), '0'), '.').'%' : money((float) $c->value) }}</span>
                                        <span class="ticket-off">{{ $c->type === 'percent' ? 'off' : 'saved' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('brands')
                    <div class="pslider" x-data="slider">
                        <div class="ps-track hsb-track" data-track>
                            @foreach ($brandOffers as $b)
                                <a href="{{ route('brand', $b->brand->slug) }}" class="hsb">
                                    <span class="hsb-stage">
                                        @if ($b->image)
                                            <img class="hsb-cover" src="{{ media($b->image) }}" alt="" loading="lazy" width="600" height="600">
                                        @else
                                            <span class="hsb-name-top">{{ $b->brand->name }}</span>
                                            <span class="hsb-stack hsb-n{{ $b->images->count() }}">
                                                @foreach ($b->images as $img)<img src="{{ media($img) }}" alt="" loading="lazy" width="300" height="300">@endforeach
                                            </span>
                                        @endif
                                    </span>
                                    <span class="hsb-brand">{{ $b->brand->name }}</span>
                                    @if ($b->badge)<span class="hsb-badge">{{ $b->badge }}</span>@endif
                                    @if ($b->line)<span class="hsb-line">{{ $b->line }}</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @break

                @case('tabs')
                    <div class="hs-tabs" x-data="tabRow">
                        <div class="hs-tablist" role="tablist">
                            @foreach ($tabs as [$label, $items])
                                <button type="button" role="tab" class="hs-tab {{ $loop->first ? 'is-active' : '' }}" data-tab="{{ $loop->index }}" x-on:click="pick" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                        @foreach ($tabs as [$label, $items])
                            <div class="hs-pane {{ $loop->first ? 'is-active' : '' }}" data-pane="{{ $loop->index }}" role="tabpanel" aria-label="{{ $label }}" @unless ($loop->first) hidden @endunless>
                                <div class="pslider" x-data="slider">
                                    <div class="ps-track" data-track>
                                        @foreach ($items as $product)
                                            @include('site.partials.product-card')
                                        @endforeach
                                    </div>
                                    <button type="button" class="ps-arrow prev" x-on:click="prev" aria-label="Previous products">{!! icon('chevron-left') !!}</button>
                                    <button type="button" class="ps-arrow next" x-on:click="next" aria-label="More products">{!! icon('chevron-right') !!}</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @break

                @default
                    <div class="pslider" x-data="slider" data-autoplay="{{ 4700 + $loop->index * 300 }}">
                        <div class="ps-track" data-track>
                            @foreach ($products as $product)
                                @include('site.partials.product-card')
                            @endforeach
                        </div>
                        <button type="button" class="ps-arrow prev" x-on:click="prev" aria-label="Previous products">{!! icon('chevron-left') !!}</button>
                        <button type="button" class="ps-arrow next" x-on:click="next" aria-label="More products">{!! icon('chevron-right') !!}</button>
                    </div>
            @endswitch
        </div>
    </section>
@endforeach

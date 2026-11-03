<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/** A product row on the home page whose title and products are set in the admin. */
class HomeSection extends Model
{
    public const SOURCES = [
        'brand' => 'One brand',
        'category' => 'One category',
        'concern' => 'One skin concern',
        'products' => 'Products I pick',
        'bestsellers' => 'Bestsellers',
        'new' => 'New arrivals',
        'offers' => 'Products on offer',
    ];

    public const SORTS = [
        'featured' => 'Recommended',
        'popular' => 'Best selling',
        'newest' => 'Newest',
        'price-asc' => 'Price: low to high',
        'price-desc' => 'Price: high to low',
        'discount' => 'Biggest discount',
    ];

    /** Where the row sits on the home page. */
    public const POSITIONS = [
        'after_cats' => 'After Shop by Category',
        'after_concerns' => 'After Shop by Concern',
        'after_best' => 'After Bestsellers of the Week',
        'after_look' => 'After Shop the Look',
        'after_brands' => 'After Search by Brand',
        'after_new' => 'After New Arrivals (end of page)',
    ];

    protected $fillable = [
        'title', 'subtitle', 'source', 'brand_id', 'category_id', 'concern_id', 'sort', 'limit',
        'position', 'button_text', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function concern(): BelongsTo
    {
        return $this->belongsTo(Concern::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** The active products this row shows, in the chosen order. */
    public function items(): Collection
    {
        $q = Product::active()->with('category:id,name');
        $limit = max(1, min(24, (int) $this->limit ?: 10));

        match ($this->source) {
            'brand' => $q->where('brand_id', $this->brand_id ?: 0),
            'category' => $this->category ? $q->inCategory($this->category) : $q->whereRaw('0 = 1'),
            'concern' => $q->whereHas('concerns', fn ($c) => $c->whereKey($this->concern_id ?: 0)),
            'products' => $q->whereIn('id', $this->products()->pluck('products.id')),
            'bestsellers' => $q->where(fn ($w) => $w->where('is_bestseller', true)->orWhere('sold', '>', 0)),
            'new' => $q->where('is_new', true),
            'offers' => $q->whereNotNull('sale_price')->where('sale_price', '>', 0)->whereColumn('sale_price', '<', 'price'),
            default => $q->whereRaw('0 = 1'),
        };

        match ($this->sort) {
            'newest' => $q->latest('id'),
            'popular' => $q->orderByDesc('is_bestseller')->orderByDesc('sold')->orderByDesc('views'),
            'price-asc' => $q->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) asc'),
            'price-desc' => $q->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) desc'),
            'discount' => $q->orderByRaw('CASE WHEN sale_price > 0 AND sale_price < price THEN (price - sale_price) / price ELSE 0 END desc'),
            default => $q->orderByDesc('is_bestseller')->orderByDesc('is_featured')->orderBy('sort_order')->latest('id'),
        };

        return $q->take($limit)->get();
    }

    /** "View all" link for the row, or null when the products have no listing page of their own. */
    public function viewAllUrl(): ?string
    {
        return match ($this->source) {
            'brand' => $this->brand ? route('brand', $this->brand->slug) : null,
            'category' => $this->category ? route('collection', $this->category->slug) : null,
            'concern' => $this->concern ? route('concern', $this->concern->slug) : null,
            'bestsellers' => route('shop', ['sort' => 'popular']),
            'new' => route('shop', ['sort' => 'newest']),
            'offers' => route('offers'),
            default => null,
        };
    }
}

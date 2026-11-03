<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reel extends Model
{
    public const TAGS = [
        'routine' => 'Routine',
        'demo' => 'Product demo',
        'ingredient' => 'Ingredient',
        'texture' => 'Texture check',
        'unboxing' => 'Unboxing',
        'campaign' => 'Campaign',
    ];

    protected $fillable = ['title', 'caption', 'tag', 'video', 'poster', 'product_id', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->whereNotNull('video')->orderBy('sort_order')->latest('id');
    }

    public function getTagLabelAttribute(): string
    {
        return self::TAGS[$this->tag] ?? ucfirst((string) $this->tag);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'category',
        'category_slug',
        'badge',
        'rating',
        'reviews_count',
        'image_tag',
        'image_lock',
        'embedding',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'rating' => 'decimal:1',
            'embedding' => 'array',
        ];
    }

    public function scopeSimilarTo(Builder $query, string|array $embedding, float $minSimilarity = 0.5): Builder
    {
        return $query->whereVectorSimilarTo('embedding', $embedding, minSimilarity: $minSimilarity);
    }
}

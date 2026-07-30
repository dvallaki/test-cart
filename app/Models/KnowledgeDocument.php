<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KnowledgeDocument extends Model
{
    protected $fillable = [
        'type',
        'title',
        'content',
        'embedding',
    ];

    protected function casts(): array
    {
        return [
            'embedding' => 'array',
        ];
    }

    public function scopeSimilarTo(Builder $query, array $embedding, float $minSimilarity = 0.3): Builder
    {
        return $query->whereVectorSimilarTo('embedding', $embedding, minSimilarity: $minSimilarity);
    }
}

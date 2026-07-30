<?php

namespace App\Support;

use App\Ai\Agents\RecommendationAgent;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class ProductRecommender
{
    /**
     * Ask the RecommendationAgent to pick complementary products from the candidates.
     *
     * @param  Collection<int, Product>  $viewed
     * @param  Collection<int, Product>  $candidates
     * @return Collection<int, array{product: Product, reason: string}>
     */
    public static function recommend(Collection $viewed, Collection $candidates, int $limit = 4): Collection
    {
        $describe = fn (Product $product) => "- {$product->name} (slug: {$product->slug}, category: {$product->category}, \${$product->price})";

        $prompt = "Customer recently viewed:\n".$viewed->map($describe)->implode("\n")
            ."\n\nCandidate products available to recommend:\n".$candidates->map($describe)->implode("\n");

        $response = (new RecommendationAgent)->prompt($prompt, timeout: 180);

        $reasonsBySlug = static::parseRecommendations($response->text);

        return $candidates
            ->filter(fn (Product $product) => $reasonsBySlug->has($product->slug))
            ->map(fn (Product $product) => [
                'product' => $product,
                'reason' => $reasonsBySlug->get($product->slug),
            ])
            ->take($limit)
            ->values();
    }

    /**
     * Parse the agent's "slug :: reason" lines into a slug => reason map.
     *
     * @return Collection<string, string>
     */
    protected static function parseRecommendations(string $text): Collection
    {
        return collect(explode("\n", $text))
            ->map(fn (string $line) => Str::of($line)->trim())
            ->filter(fn (Stringable $line) => $line->contains('::'))
            ->mapWithKeys(function (Stringable $line) {
                [$slug, $reason] = explode('::', $line, 2);

                return [trim($slug) => trim($reason)];
            });
    }
}

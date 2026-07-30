<?php

namespace App\Ai\Tools;

use App\Models\Product;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchProducts implements Tool
{
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Search the store catalog by keyword and/or category to help answer customer questions about available products, pricing, and stock.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $products = Product::query()
            ->when($request['query'] ?? null, fn ($builder, $query) => $builder->where(function ($builder) use ($query) {
                $builder->where('name', 'ilike', "%{$query}%")
                    ->orWhere('description', 'ilike', "%{$query}%");
            }))
            ->when($request['category'] ?? null, fn ($builder, $category) => $builder->where('category_slug', $category))
            ->limit(5)
            ->get(['name', 'price', 'old_price', 'category', 'rating', 'reviews_count']);

        if ($products->isEmpty()) {
            return 'No matching products were found.';
        }

        return $products
            ->map(fn (Product $product) => sprintf(
                '%s — $%s (%s), rated %s from %d reviews',
                $product->name,
                $product->price,
                $product->category,
                $product->rating,
                $product->reviews_count,
            ))
            ->implode("\n");
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Keyword to search for in the product name or description.'),
            'category' => $schema->string()->description('Category slug to filter by, e.g. electronics, apparel, home-living, accessories, beauty, outdoor-garden.'),
        ];
    }
}

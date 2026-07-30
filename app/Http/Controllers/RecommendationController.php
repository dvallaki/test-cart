<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\OllamaWarmup;
use App\Support\ProductRecommender;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    /**
     * Get AI recommendations complementing a single product, for the product detail page.
     *
     * Called via fetch after the page has already rendered — the product page itself must stay
     * fast, so this is never on the page's critical path.
     */
    public function forProduct(Product $product): JsonResponse
    {
        $candidates = Product::query()->where('id', '!=', $product->id)->get();

        $recommendations = ProductRecommender::recommend(collect([$product]), $candidates);

        return response()->json([
            'recommendations' => $recommendations->map(fn (array $item) => [
                'slug' => $item['product']->slug,
                'name' => $item['product']->name,
                'category' => $item['product']->category,
                'price' => $item['product']->price,
                'image_tag' => $item['product']->image_tag,
                'image_lock' => $item['product']->image_lock,
                'url' => route('products.show', $item['product']->slug),
                'reason' => $item['reason'],
            ])->values(),
        ]);
    }

    public function show(): View
    {
        // Warm the model as soon as the page loads — picking products and clicking through
        // usually takes a few seconds, which gives the cold load a head start before it's needed.
        OllamaWarmup::dispatch();

        return view('pages.recommendations', [
            'products' => Product::query()->orderBy('name')->get(),
            'viewed' => null,
            'recommendations' => null,
        ]);
    }

    public function recommend(Request $request): View
    {
        $validated = $request->validate([
            'viewed' => ['required', 'array', 'min:1', 'max:5'],
            'viewed.*' => ['integer', 'exists:products,id'],
        ]);

        $allProducts = Product::query()->orderBy('name')->get();

        $viewed = $allProducts->whereIn('id', $validated['viewed']);
        $candidates = $allProducts->whereNotIn('id', $validated['viewed']);

        $recommendations = ProductRecommender::recommend($viewed, $candidates);

        return view('pages.recommendations', [
            'products' => $allProducts,
            'viewed' => $viewed,
            'recommendations' => $recommendations,
        ]);
    }
}

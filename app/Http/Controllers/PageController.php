<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Catalog;
use App\Support\OllamaWarmup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'categories' => Catalog::categories(),
            'products' => Catalog::products(),
            'topPicks' => Catalog::topPicks(),
            'saleProducts' => Catalog::saleProducts(),
        ]);
    }

    public function products(Request $request): View
    {
        $all = Catalog::products();
        $products = $all;

        $activeCategory = $request->query('category');
        if ($activeCategory) {
            $products = array_values(array_filter(
                $products,
                fn (array $product) => $product['categorySlug'] === $activeCategory
            ));
        }

        $activeAvailability = $request->query('availability');
        if ($activeAvailability === 'new') {
            $products = array_values(array_filter($products, fn (array $product) => $product['badge'] === 'New'));
        } elseif ($activeAvailability === 'sale') {
            $products = array_values(array_filter($products, fn (array $product) => $product['badge'] === 'Sale'));
        }

        $activePrice = $request->query('price');
        $priceRanges = [
            'under-30' => [null, 30],
            '30-60' => [30, 60],
            '60-100' => [60, 100],
            'over-100' => [100, null],
        ];
        if ($activePrice && isset($priceRanges[$activePrice])) {
            [$min, $max] = $priceRanges[$activePrice];
            $products = array_values(array_filter($products, function (array $product) use ($min, $max) {
                return ($min === null || $product['price'] >= $min)
                    && ($max === null || $product['price'] <= $max);
            }));
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price-asc' => usort($products, fn (array $a, array $b) => $a['price'] <=> $b['price']),
            'price-desc' => usort($products, fn (array $a, array $b) => $b['price'] <=> $a['price']),
            'rating' => usort($products, fn (array $a, array $b) => $b['rating'] <=> $a['rating']),
            default => null,
        };

        $categoryCounts = collect($all)->countBy('categorySlug');

        return view('products.index', [
            'categories' => Catalog::categories(),
            'categoryCounts' => $categoryCounts,
            'products' => $products,
            'totalCount' => count($all),
            'activeCategory' => $activeCategory,
            'activeAvailability' => $activeAvailability,
            'activePrice' => $activePrice,
            'sort' => $sort,
        ]);
    }

    public function product(Product $product): View
    {
        $related = Product::query()
            ->where('category_slug', $product->category_slug)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        // Warm the model as soon as the page loads — the AI recommendations panel fetches in the
        // background after render, so this gives the cold load a head start before it's needed.
        OllamaWarmup::dispatch();

        return view('products.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function categories(): View
    {
        return view('categories.index', [
            'categories' => Catalog::categories(),
        ]);
    }

    public function category(string $category): View
    {
        $category = Catalog::category($category) ?? abort(404);

        return view('categories.show', [
            'category' => $category,
            'categories' => Catalog::categories(),
            'products' => Catalog::productsByCategory($category['slug']),
        ]);
    }

    public function cart(): View
    {
        return view('cart.index');
    }

    public function account(): View
    {
        return view('account.index');
    }

    public function shipping(): View
    {
        return view('pages.static', [
            'title' => 'Shipping and Returns',
            'lead' => 'Free shipping on every order over $50, plus easy 30-day returns.',
            'body' => 'Orders ship within 1–2 business days. Standard delivery takes 3–5 business days; expedited options are available at checkout. You will receive a tracking number by email as soon as your order ships. Not the right fit? Items in original condition can be returned within 30 days of delivery for a full refund from your account page.',
        ]);
    }

    public function returns(): View
    {
        return view('pages.static', [
            'title' => 'Returns',
            'lead' => 'Easy returns within a 30-day window.',
            'body' => 'Not the right fit? Items in original condition can be returned within 30 days of delivery for a full refund. Start a return from your account page and we\'ll email you a prepaid shipping label.',
        ]);
    }

    public function trackOrder(): View
    {
        return view('pages.static', [
            'title' => 'Track Order',
            'lead' => 'Check the status of a recent order.',
            'body' => 'Enter your order number and email address from your confirmation email to see the latest delivery status. Tracking details are also available anytime from your account page.',
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sellWithUs(): View
    {
        return view('pages.sell-with-us', [
            'categories' => Catalog::categories(),
        ]);
    }

    public function careers(): View
    {
        return view('pages.static', [
            'title' => 'Careers',
            'lead' => 'Help us build thoughtful products.',
            'body' => 'We\'re a small, distributed team that cares about craft and customer experience. Check back soon for open roles, or reach out at careers@example.com.',
        ]);
    }

    public function press(): View
    {
        return view('pages.static', [
            'title' => 'Press',
            'lead' => 'Media resources and inquiries.',
            'body' => 'For press inquiries, brand assets, or interview requests, contact press@example.com and our team will follow up shortly.',
        ]);
    }

    public function privacy(): View
    {
        return view('pages.static', [
            'title' => 'Privacy Policy',
            'lead' => 'How we handle your information.',
            'body' => 'We collect only the information needed to process orders and improve your shopping experience, and we never sell your personal data to third parties.',
        ]);
    }

    public function terms(): View
    {
        return view('pages.static', [
            'title' => 'Terms of Service',
            'lead' => 'The rules for using our store.',
            'body' => 'By placing an order or using this site, you agree to our standard terms of sale, including pricing, availability, and return policies described throughout the site.',
        ]);
    }

    public function sustainability(): View
    {
        return view('pages.static', [
            'title' => 'Sustainability',
            'lead' => 'Made to last, sourced responsibly.',
            'body' => 'We favor durable materials, low-impact packaging, and manufacturing partners who share our standards. It\'s an ongoing effort, and we publish updates on our progress as we go.',
        ]);
    }
}

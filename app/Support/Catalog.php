<?php

namespace App\Support;

class Catalog
{
    public static function categories(): array
    {
        return [
            ['name' => 'Electronics', 'slug' => 'electronics', 'color' => 'from-slate-500 to-slate-700', 'imageTag' => 'smartphone,technology', 'imageLock' => 211],
            ['name' => 'Home & Living', 'slug' => 'home-living', 'color' => 'from-emerald-400 to-teal-300', 'imageTag' => 'cozy,homedecor', 'imageLock' => 348],
            ['name' => 'Apparel', 'slug' => 'apparel', 'color' => 'from-fuchsia-400 to-pink-300', 'imageTag' => 'denim,shirt', 'imageLock' => 215],
            ['name' => 'Accessories', 'slug' => 'accessories', 'color' => 'from-amber-400 to-orange-300', 'imageTag' => 'handbag,purse', 'imageLock' => 216],
            ['name' => 'Beauty', 'slug' => 'beauty', 'color' => 'from-rose-300 to-amber-200', 'imageTag' => 'skincare,cosmetics', 'imageLock' => 218],
            ['name' => 'Outdoor & Garden', 'slug' => 'outdoor-garden', 'color' => 'from-lime-500 to-emerald-400', 'imageTag' => 'garden,outdoor', 'imageLock' => 208],
        ];
    }

    public static function category(string $slug): ?array
    {
        return collect(self::categories())->firstWhere('slug', $slug);
    }

    public static function products(): array
    {
        return [
            ['name' => 'Aria Wireless Headphones', 'price' => 89.00, 'oldPrice' => null, 'rating' => 4.8, 'reviews' => 214, 'badge' => 'New', 'color' => 'from-rose-400 to-orange-300', 'category' => 'Electronics', 'categorySlug' => 'electronics', 'imageTag' => 'headphones', 'imageLock' => 101],
            ['name' => 'Nomad Canvas Backpack', 'price' => 64.50, 'oldPrice' => null, 'rating' => 4.6, 'reviews' => 132, 'badge' => null, 'color' => 'from-sky-400 to-indigo-400', 'category' => 'Accessories', 'categorySlug' => 'accessories', 'imageTag' => 'backpack,bag', 'imageLock' => 346],
            ['name' => 'Lumen Desk Lamp', 'price' => 33.60, 'oldPrice' => 42.00, 'rating' => 4.4, 'reviews' => 58, 'badge' => 'Sale', 'color' => 'from-amber-300 to-yellow-400', 'category' => 'Home & Living', 'categorySlug' => 'home-living', 'imageTag' => 'lamp,lighting', 'imageLock' => 222],
            ['name' => 'Drift Ceramic Mug Set', 'price' => 28.00, 'oldPrice' => null, 'rating' => 4.9, 'reviews' => 301, 'badge' => null, 'color' => 'from-emerald-400 to-teal-300', 'category' => 'Home & Living', 'categorySlug' => 'home-living', 'imageTag' => 'ceramic,mug', 'imageLock' => 104],
            ['name' => 'Pulse Running Shoes', 'price' => 110.00, 'oldPrice' => null, 'rating' => 4.7, 'reviews' => 176, 'badge' => 'New', 'color' => 'from-fuchsia-400 to-pink-300', 'category' => 'Apparel', 'categorySlug' => 'apparel', 'imageTag' => 'sneakers,shoe', 'imageLock' => 225],
            ['name' => 'Haven Throw Blanket', 'price' => 36.00, 'oldPrice' => null, 'rating' => 4.5, 'reviews' => 89, 'badge' => null, 'color' => 'from-slate-400 to-slate-600', 'category' => 'Home & Living', 'categorySlug' => 'home-living', 'imageTag' => 'blanket,throw', 'imageLock' => 106],
            ['name' => 'Sol Sunglasses', 'price' => 40.50, 'oldPrice' => 54.00, 'rating' => 4.3, 'reviews' => 47, 'badge' => 'Sale', 'color' => 'from-orange-400 to-red-400', 'category' => 'Accessories', 'categorySlug' => 'accessories', 'imageTag' => 'sunglasses,eyewear', 'imageLock' => 226],
            ['name' => 'Grove Table Planter', 'price' => 22.00, 'oldPrice' => null, 'rating' => 4.6, 'reviews' => 63, 'badge' => null, 'color' => 'from-lime-400 to-green-500', 'category' => 'Outdoor & Garden', 'categorySlug' => 'outdoor-garden', 'imageTag' => 'houseplant,pot', 'imageLock' => 108],
        ];
    }

    public static function photo(array $item, int $width, int $height): string
    {
        return sprintf('https://loremflickr.com/%d/%d/%s?lock=%d', $width, $height, $item['imageTag'], $item['imageLock']);
    }

    public static function productsByCategory(string $slug): array
    {
        return array_values(array_filter(self::products(), fn (array $product) => $product['categorySlug'] === $slug));
    }

    public static function saleProducts(): array
    {
        return array_values(array_filter(self::products(), fn (array $product) => $product['badge'] === 'Sale'));
    }

    public static function topPicks(int $limit = 4): array
    {
        $products = self::products();
        usort($products, fn (array $a, array $b) => $b['rating'] <=> $a['rating']);

        return array_slice($products, 0, $limit);
    }
}

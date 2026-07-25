@extends('layouts.app')

@section('title', 'Shop — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-1.5 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="transition hover:text-stone-900">Home</a>
            <span>/</span>
            @if ($activeCategory && ($current = collect($categories)->firstWhere('slug', $activeCategory)))
                <a href="{{ route('products.index') }}" class="transition hover:text-stone-900">Shop</a>
                <span>/</span>
                <span class="font-medium text-stone-900">{{ $current['name'] }}</span>
            @else
                <span class="font-medium text-stone-900">Shop</span>
            @endif
        </nav>

        <div class="mt-3 flex flex-wrap items-end justify-between gap-4 border-b border-stone-200 pb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                    {{ $activeCategory && isset($current) ? $current['name'] : 'Shop All' }}
                </h1>
                <p class="mt-1 text-sm text-stone-500">Showing {{ count($products) }} of {{ $totalCount }} products</p>
            </div>

            <form method="GET" class="flex items-center gap-2 text-sm">
                @foreach (request()->except('sort') as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <label for="sort" class="font-medium text-stone-600">Sort by</label>
                <select
                    id="sort"
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-full border border-stone-300 bg-white py-2 pl-3 pr-8 text-sm text-stone-700 focus:border-stone-400 focus:outline-none"
                >
                    <option value="latest" @selected($sort === 'latest')>Latest</option>
                    <option value="price-asc" @selected($sort === 'price-asc')>Price: Low to High</option>
                    <option value="price-desc" @selected($sort === 'price-desc')>Price: High to Low</option>
                    <option value="rating" @selected($sort === 'rating')>Top Rated</option>
                </select>
            </form>
        </div>

        <details class="group mt-6 rounded-xl border border-stone-200 lg:hidden">
            <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-stone-900">
                Filters
                <svg class="h-4 w-4 text-stone-400 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <div class="border-t border-stone-200 px-4 py-5">
                @include('partials.shop-filters')
            </div>
        </details>

        <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-[16rem_1fr]">
            <aside class="hidden lg:block">
                @include('partials.shop-filters')
            </aside>

            <div>
                @if (count($products))
                    <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 sm:gap-x-6 xl:grid-cols-4">
                        @foreach ($products as $product)
                            @include('partials.shop-product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 py-20 text-center">
                        <p class="text-sm font-medium text-stone-900">No products match these filters.</p>
                        <p class="mt-1 text-sm text-stone-500">Try adjusting or clearing your filters.</p>
                        <a href="{{ route('products.index') }}" class="mt-5 inline-flex rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                            Clear filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection

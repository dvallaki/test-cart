@extends('layouts.app')

@section('title', config('app.name', 'Laravel'))

@section('content')
    <section data-hero-carousel class="relative overflow-hidden border-b border-stone-200">
        <div class="relative h-[420px] sm:h-[480px] lg:h-[560px]">
            <div data-slide class="absolute inset-0 bg-stone-200 transition-opacity duration-700">
                <img src="https://loremflickr.com/1600/900/clothing,store,rack?lock=340" alt="" loading="eager" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/40 to-transparent"></div>
                <div class="relative mx-auto flex h-full max-w-7xl items-center px-4 sm:px-6 lg:px-8">
                    <div class="max-w-lg">
                        <p class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                            Summer Collection
                        </p>
                        <h1 class="mt-5 text-4xl font-bold leading-[1.05] tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">
                            Everyday goods,<br>thoughtfully made.
                        </h1>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-stone-600">
                            Quality essentials for your home and life, at prices that make sense.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-8 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>

            <div data-slide class="absolute inset-0 bg-stone-200 opacity-0 pointer-events-none transition-opacity duration-700">
                <img src="https://loremflickr.com/1600/900/shopping,fashion?lock=302" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/40 to-transparent"></div>
                <div class="relative mx-auto flex h-full max-w-7xl items-center px-4 sm:px-6 lg:px-8">
                    <div class="max-w-lg">
                        <p class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                            Just Landed
                        </p>
                        <h1 class="mt-5 text-4xl font-bold leading-[1.05] tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">
                            New Arrivals,<br>restocked weekly.
                        </h1>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-stone-600">
                            Fresh drops across every category, hand-picked by our team.
                        </p>
                        <a href="{{ route('products.index', ['availability' => 'new']) }}" class="mt-8 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>

            <div data-slide class="absolute inset-0 bg-stone-200 opacity-0 pointer-events-none transition-opacity duration-700">
                <img src="https://loremflickr.com/1600/900/sale,shopping?lock=303" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/40 to-transparent"></div>
                <div class="relative mx-auto flex h-full max-w-7xl items-center px-4 sm:px-6 lg:px-8">
                    <div class="max-w-lg">
                        <p class="inline-flex items-center gap-2 rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                            Limited Time
                        </p>
                        <h1 class="mt-5 text-4xl font-bold leading-[1.05] tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">
                            Up to 30% off,<br>while it lasts.
                        </h1>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-stone-600">
                            Seasonal favorites at their lowest prices of the year.
                        </p>
                        <a href="{{ route('products.index', ['availability' => 'sale']) }}" class="mt-8 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-6 left-1/2 flex -translate-x-1/2 gap-2">
            <button type="button" data-dot class="h-2 w-2 rounded-full bg-stone-900 transition" aria-label="Show slide 1"></button>
            <button type="button" data-dot class="h-2 w-2 rounded-full bg-stone-300 transition" aria-label="Show slide 2"></button>
            <button type="button" data-dot class="h-2 w-2 rounded-full bg-stone-300 transition" aria-label="Show slide 3"></button>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Trending Categories</h2>
                <p class="mt-1 text-sm text-stone-500">Shop by department.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="hidden text-sm font-semibold text-stone-600 transition hover:text-stone-900 sm:inline-flex sm:items-center sm:gap-1">
                All categories <span>&rarr;</span>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('category.show', $category['slug']) }}" class="group relative flex h-40 items-end overflow-hidden rounded-2xl bg-gradient-to-br {{ $category['color'] }} p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg sm:h-48">
                    <img
                        src="{{ \App\Support\Catalog::photo($category, 640, 480) }}"
                        alt=""
                        loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        onerror="this.style.display='none'"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent transition group-hover:from-black/70"></div>
                    <div class="relative">
                        <p class="text-lg font-semibold text-white">{{ $category['name'] }}</p>
                        <span class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-white/90">
                            Shop the Category <span class="transition-transform group-hover:translate-x-0.5">&rarr;</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="border-y border-stone-200 bg-stone-50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Top Picks</h2>
                    <p class="mt-1 text-sm text-stone-500">Our highest-rated products right now.</p>
                </div>
            </div>

            <div class="mt-8 flex gap-4 overflow-x-auto pb-2 sm:gap-6">
                @foreach ($topPicks as $product)
                    <div class="w-56 shrink-0 sm:w-64">
                        <div class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-gradient-to-br {{ $product['color'] }} shadow-sm">
                            <img
                                src="{{ \App\Support\Catalog::photo($product, 480, 600) }}"
                                alt="{{ $product['name'] }}"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                onerror="this.style.display='none'"
                            >
                            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/50 via-black/0 to-black/0 p-4">
                                <div>
                                    <p class="text-sm font-semibold text-white">{{ $product['name'] }}</p>
                                    <p class="text-xs text-white/80">${{ number_format($product['price'], 2) }}</p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('category.show', $product['categorySlug']) }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-stone-700 transition hover:text-stone-900">
                            Shop now <span>&rarr;</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Latest Collection {{ date('Y') }}</h2>
                <p class="mt-1 text-sm text-stone-500">This season's markdowns, while supplies last.</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden text-sm font-semibold text-stone-600 transition hover:text-stone-900 sm:inline-flex sm:items-center sm:gap-1">
                Go Shopping <span>&rarr;</span>
            </a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            @foreach ($saleProducts as $product)
                <div class="group relative overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br {{ $product['color'] }}">
                        <img
                            src="{{ \App\Support\Catalog::photo($product, 800, 500) }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                            class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            onerror="this.style.display='none'"
                        >
                        <span class="absolute left-4 top-4 rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white shadow-sm">
                            SALE
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-5">
                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wide text-stone-400">{{ $product['category'] }}</p>
                            <h3 class="mt-0.5 text-base font-semibold text-stone-900">{{ $product['name'] }}</h3>
                            <div class="mt-1.5 flex items-baseline gap-1.5">
                                <p class="text-sm font-semibold text-stone-900">${{ number_format($product['price'], 2) }}</p>
                                <p class="text-xs text-stone-400 line-through">${{ number_format($product['oldPrice'], 2) }}</p>
                            </div>
                        </div>
                        <a href="{{ route('category.show', $product['categorySlug']) }}" class="rounded-full bg-stone-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-700">
                            View
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Latest Products</h2>
                <p class="mt-1 text-sm text-stone-500">Hand-picked favorites, restocked weekly.</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden text-sm font-semibold text-stone-600 transition hover:text-stone-900 sm:inline-flex sm:items-center sm:gap-1">
                View all <span>&rarr;</span>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </main>

    <section class="mx-auto max-w-5xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-between gap-6 rounded-3xl border border-stone-200 bg-stone-50 px-6 py-12 text-center lg:flex-row lg:px-14 lg:text-left">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-stone-900">Let's stay in touch</h2>
                <p class="mt-1.5 text-sm text-stone-500">Join our community for new drops, restocks, and exclusive offers.</p>
            </div>
            <form class="flex w-full max-w-sm gap-2 lg:w-auto">
                <label class="sr-only" for="newsletter-email">Email address</label>
                <input
                    id="newsletter-email"
                    type="email"
                    placeholder="you@example.com"
                    class="w-full rounded-full border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                >
                <button type="submit" class="shrink-0 rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">Subscribe</button>
            </form>
        </div>
    </section>
@endsection

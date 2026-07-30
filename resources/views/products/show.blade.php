@extends('layouts.app')

@section('title', $product->name . ' — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="transition hover:text-stone-900">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="transition hover:text-stone-900">Shop</a>
            <span>/</span>
            <a href="{{ route('category.show', $product->category_slug) }}" class="transition hover:text-stone-900">{{ $product->category }}</a>
            <span>/</span>
            <span class="font-medium text-stone-900">{{ $product->name }}</span>
        </nav>

        <div class="mt-6 grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="relative aspect-square overflow-hidden rounded-2xl border border-stone-200 bg-white">
                <img
                    src="https://loremflickr.com/800/800/{{ $product->image_tag }}?lock={{ $product->image_lock }}"
                    alt="{{ $product->name }}"
                    class="h-full w-full object-cover"
                    onerror="this.style.display='none'"
                >

                @if ($product->badge)
                    <span @class([
                        'absolute left-4 top-4 rounded-full px-3 py-1 text-xs font-semibold text-white shadow-sm',
                        'bg-emerald-600' => $product->badge === 'New',
                        'bg-rose-600' => $product->badge === 'Sale',
                    ])>
                        {{ $product->badge }}
                    </span>
                @endif
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-stone-400">{{ $product->category }}</p>
                <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">{{ $product->name }}</h1>

                <div class="mt-3 flex items-center gap-2">
                    <div class="flex items-center gap-1 text-amber-500">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= round($product->rating) ? 'fill-current' : 'fill-stone-200' }}" viewBox="0 0 20 20">
                                <path d="M10 15.27L16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm font-medium text-stone-700">{{ $product->rating }}</span>
                    <span class="text-sm text-stone-400">({{ $product->reviews_count }} reviews)</span>
                </div>

                <div class="mt-5 flex items-baseline gap-2.5">
                    <p class="text-3xl font-bold text-stone-900">${{ number_format($product->price, 2) }}</p>
                    @if ($product->old_price)
                        <p class="text-lg text-stone-400 line-through">${{ number_format($product->old_price, 2) }}</p>
                    @endif
                </div>

                <p class="mt-5 leading-relaxed text-stone-600">{{ $product->description }}</p>

                <form class="mt-8 flex flex-wrap items-center gap-3">
                    <div class="flex items-center rounded-full border border-stone-300">
                        <button type="button" class="flex h-11 w-11 items-center justify-center text-stone-500 transition hover:text-stone-900" aria-label="Decrease quantity">&minus;</button>
                        <input type="number" value="1" min="1" class="h-11 w-12 border-x border-stone-300 text-center text-sm font-medium text-stone-900 focus:outline-none" aria-label="Quantity">
                        <button type="button" class="flex h-11 w-11 items-center justify-center text-stone-500 transition hover:text-stone-900" aria-label="Increase quantity">&plus;</button>
                    </div>

                    <button type="submit" class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-full bg-stone-900 px-8 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md sm:flex-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.694 2.598-7.152.075-.302-.155-.598-.466-.598H5.106M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                        Add to Cart
                    </button>

                    <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-stone-300 text-stone-600 transition hover:border-rose-300 hover:text-rose-600" aria-label="Add to wishlist">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </button>
                </form>

                <dl class="mt-8 grid grid-cols-1 gap-3 border-t border-stone-200 pt-6 text-sm sm:grid-cols-2">
                    <div class="flex items-center gap-2 text-stone-600">
                        <svg class="h-4 w-4 flex-none text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-12v12m0-12h-2.625" />
                        </svg>
                        Free shipping over $50
                    </div>
                    <div class="flex items-center gap-2 text-stone-600">
                        <svg class="h-4 w-4 flex-none text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        30-day returns
                    </div>
                </dl>
            </div>
        </div>

        <div
            data-ai-recommendations
            data-ai-recommendations-url="{{ route('products.recommendations', $product->slug) }}"
            class="mt-16 border-t border-stone-200 pt-10"
        >
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold tracking-tight text-stone-900">You might also like</h2>
                <span data-ai-recommendations-status class="hidden text-xs font-medium text-stone-400">Finding AI picks&hellip;</span>
            </div>

            <div data-ai-recommendations-grid class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">
                @foreach ($related as $item)
                    <a href="{{ route('products.show', $item->slug) }}" class="group">
                        <div class="relative aspect-square overflow-hidden rounded-lg border border-stone-200 bg-white">
                            <img
                                src="https://loremflickr.com/480/480/{{ $item->image_tag }}?lock={{ $item->image_lock }}"
                                alt="{{ $item->name }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                onerror="this.style.display='none'"
                            >
                        </div>
                        <div class="mt-3">
                            <p class="text-[11px] font-medium uppercase tracking-wide text-stone-400">{{ $item->category }}</p>
                            <p class="mt-1 truncate text-sm font-medium text-stone-900 transition group-hover:text-stone-600">{{ $item->name }}</p>
                            <p class="mt-1 text-sm font-semibold text-stone-900">${{ number_format($item->price, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </main>
@endsection

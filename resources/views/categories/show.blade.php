@extends('layouts.app')

@section('title', $category['name'] . ' — ' . config('app.name', 'Laravel'))

@section('content')
    <section class="relative overflow-hidden bg-stone-900">
        <img
            src="{{ \App\Support\Catalog::photo($category, 1600, 400) }}"
            alt=""
            loading="eager"
            class="absolute inset-0 h-full w-full object-cover opacity-50"
            onerror="this.style.display='none'"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/60 to-stone-900/30"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $category['name'] }}</h1>
            <p class="mt-1.5 text-sm text-stone-200">Shop the {{ strtolower($category['name']) }} collection.</p>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex items-end justify-end">
            <a href="{{ route('categories.index') }}" class="hidden text-sm font-semibold text-stone-600 transition hover:text-stone-900 sm:inline-flex sm:items-center sm:gap-1">
                All categories <span>&rarr;</span>
            </a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($categories as $item)
                <a
                    href="{{ route('category.show', $item['slug']) }}"
                    @class([
                        'shrink-0 rounded-full px-4 py-2 text-sm font-medium transition',
                        'bg-stone-900 text-white' => $item['slug'] === $category['slug'],
                        'border border-stone-300 text-stone-700 hover:border-stone-900 hover:text-stone-900' => $item['slug'] !== $category['slug'],
                    ])
                >
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>

        @if (count($products))
            <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="mt-16 text-center">
                <p class="text-sm text-stone-500">No products in this category yet &mdash; check back soon.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                    Browse all products
                </a>
            </div>
        @endif
    </main>
@endsection

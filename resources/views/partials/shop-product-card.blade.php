<div class="group">
    <div class="relative aspect-square overflow-hidden rounded-lg border border-stone-200 bg-white">
        <a href="{{ route('products.show', \Illuminate\Support\Str::slug($product['name'])) }}">
            <img
                src="{{ \App\Support\Catalog::photo($product, 480, 480) }}"
                alt="{{ $product['name'] }}"
                loading="lazy"
                class="h-full w-full object-contain p-6 transition duration-300 group-hover:scale-105"
                onerror="this.style.display='none'"
            >
        </a>

        @if ($product['badge'])
            <span @class([
                'absolute left-3 top-3 rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white',
                'bg-emerald-600' => $product['badge'] === 'New',
                'bg-rose-600' => $product['badge'] === 'Sale',
            ])>
                {{ $product['badge'] }}
            </span>
        @endif

        <button
            type="button"
            class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-white text-stone-600 opacity-100 shadow-sm transition hover:text-rose-600 sm:opacity-0 sm:group-hover:opacity-100"
            aria-label="Add to wishlist"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
            </svg>
        </button>

        <div class="absolute inset-x-0 bottom-0 translate-y-full opacity-0 transition duration-200 group-hover:translate-y-0 group-hover:opacity-100">
            <button
                type="button"
                class="flex w-full items-center justify-center gap-1.5 border-t border-stone-200 bg-white py-2.5 text-xs font-semibold text-stone-900 transition hover:bg-stone-900 hover:text-white"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.694 2.598-7.152.075-.302-.155-.598-.466-.598H5.106M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                Add to Cart
            </button>
        </div>
    </div>

    <div class="mt-3 text-center">
        @if (!empty($product['category']))
            <p class="text-[11px] font-medium uppercase tracking-wide text-stone-400">{{ $product['category'] }}</p>
        @endif

        <a href="{{ route('products.show', \Illuminate\Support\Str::slug($product['name'])) }}" class="mt-1 block truncate text-sm font-medium text-stone-900 transition hover:text-stone-600">
            {{ $product['name'] }}
        </a>

        <div class="mt-1 flex items-center justify-center gap-1.5">
            <p class="text-sm font-semibold text-stone-900">${{ number_format($product['price'], 2) }}</p>
            @if ($product['oldPrice'])
                <p class="text-xs text-stone-400 line-through">${{ number_format($product['oldPrice'], 2) }}</p>
            @endif
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold uppercase tracking-wide text-stone-900">Category</h3>
    <ul class="mt-4 space-y-2.5 text-sm">
        <li>
            <a
                href="{{ request()->fullUrlWithQuery(['category' => null]) }}"
                @class([
                    'flex items-center justify-between transition hover:text-stone-900',
                    'font-semibold text-stone-900' => !$activeCategory,
                    'text-stone-500' => $activeCategory,
                ])
            >
                All Products
                <span class="text-xs text-stone-400">{{ $totalCount }}</span>
            </a>
        </li>
        @foreach ($categories as $category)
            <li>
                <a
                    href="{{ request()->fullUrlWithQuery(['category' => $category['slug']]) }}"
                    @class([
                        'flex items-center justify-between transition hover:text-stone-900',
                        'font-semibold text-stone-900' => $activeCategory === $category['slug'],
                        'text-stone-500' => $activeCategory !== $category['slug'],
                    ])
                >
                    {{ $category['name'] }}
                    <span class="text-xs text-stone-400">{{ $categoryCounts->get($category['slug'], 0) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>

<div class="mt-8 border-t border-stone-200 pt-8">
    <h3 class="text-sm font-semibold uppercase tracking-wide text-stone-900">Availability</h3>
    <ul class="mt-4 space-y-2.5 text-sm">
        @foreach ([null => 'All', 'new' => 'New Arrivals', 'sale' => 'On Sale'] as $value => $label)
            <li>
                <a
                    href="{{ request()->fullUrlWithQuery(['availability' => $value]) }}"
                    @class([
                        'transition hover:text-stone-900',
                        'font-semibold text-stone-900' => $activeAvailability === $value,
                        'text-stone-500' => $activeAvailability !== $value,
                    ])
                >
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

<div class="mt-8 border-t border-stone-200 pt-8">
    <h3 class="text-sm font-semibold uppercase tracking-wide text-stone-900">Price</h3>
    <ul class="mt-4 space-y-2.5 text-sm">
        @foreach ([null => 'All Prices', 'under-30' => 'Under $30', '30-60' => '$30 – $60', '60-100' => '$60 – $100', 'over-100' => '$100 & Above'] as $value => $label)
            <li>
                <a
                    href="{{ request()->fullUrlWithQuery(['price' => $value]) }}"
                    @class([
                        'transition hover:text-stone-900',
                        'font-semibold text-stone-900' => $activePrice === $value,
                        'text-stone-500' => $activePrice !== $value,
                    ])
                >
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

@if ($activeCategory || $activeAvailability || $activePrice)
    <a
        href="{{ route('products.index', array_filter(['sort' => $sort !== 'latest' ? $sort : null])) }}"
        class="mt-8 inline-flex items-center gap-1.5 text-sm font-semibold text-rose-600 transition hover:text-rose-700"
    >
        Clear filters
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </a>
@endif

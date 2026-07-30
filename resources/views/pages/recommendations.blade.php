@extends('layouts.app')

@section('title', 'AI Recommendations — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">AI Product Recommendations</h1>
        <p class="mt-2 text-base font-medium text-stone-600">Pick a few products the customer "viewed" and let Ollama suggest what to show them next.</p>

        @error('viewed')
            <div class="mt-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</div>
        @enderror

        <form data-recommendations-form method="POST" action="{{ route('recommendations.recommend') }}" class="mt-8">
            @csrf

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-stone-200 bg-white p-3 transition hover:border-stone-400">
                        <input
                            type="checkbox"
                            name="viewed[]"
                            value="{{ $product->id }}"
                            {{ $viewed && $viewed->contains('id', $product->id) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-500"
                        >
                        <img
                            src="https://loremflickr.com/64/64/{{ $product->image_tag }}?lock={{ $product->image_lock }}"
                            alt=""
                            class="h-10 w-10 flex-none rounded-md object-cover"
                            onerror="this.style.display='none'"
                        >
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-medium text-stone-900">{{ $product->name }}</span>
                            <span class="block text-xs text-stone-500">{{ $product->category }} &middot; ${{ number_format($product->price, 2) }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            <button data-recommendations-submit type="submit" class="mt-6 inline-flex items-center gap-2 rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800 disabled:opacity-60">
                Get Recommendations
            </button>
            <p data-recommendations-status class="mt-3 hidden text-sm text-stone-500">
                Generating recommendations with a local model — this can take up to a minute on this machine…
            </p>
        </form>

        @if ($recommendations !== null)
            <div class="mt-12">
                <h2 class="text-lg font-semibold text-stone-900">You might also like</h2>

                @if ($recommendations->isEmpty())
                    <p class="mt-3 text-sm text-stone-500">The model didn't return any matching recommendations. Try selecting different products.</p>
                @else
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($recommendations as $item)
                            <div class="rounded-2xl border border-stone-200 bg-white p-4">
                                <img
                                    src="https://loremflickr.com/240/240/{{ $item['product']->image_tag }}?lock={{ $item['product']->image_lock }}"
                                    alt=""
                                    class="aspect-square w-full rounded-lg object-cover"
                                    onerror="this.style.display='none'"
                                >
                                <h3 class="mt-3 text-sm font-medium text-stone-900">{{ $item['product']->name }}</h3>
                                <p class="text-sm font-semibold text-stone-900">${{ number_format($item['product']->price, 2) }}</p>
                                <p class="mt-2 text-xs leading-relaxed text-stone-500">{{ $item['reason'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </main>
@endsection

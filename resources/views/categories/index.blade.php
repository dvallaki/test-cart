@extends('layouts.app')

@section('title', 'Categories — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Browse Categories</h1>
            <p class="mt-1 text-sm text-stone-500">Find what you're looking for, faster.</p>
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
    </main>
@endsection

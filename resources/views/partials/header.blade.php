<div class="hidden border-b border-stone-200 bg-stone-50 sm:block">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-1.5 text-xs text-stone-500 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <a href="#" class="transition hover:text-stone-900" aria-label="Facebook">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7.5h2.5l.5-3H13.5V8.5c0-.9.3-1.5 1.6-1.5H16.5V4.3c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2V10.5H7.5v3H10V21h3.5z"/></svg>
            </a>
            <a href="#" class="transition hover:text-stone-900" aria-label="Twitter / X">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 3H22l-7.1 8.1L23 21h-6.6l-5.2-6.5L5.3 21H2.2l7.6-8.7L2 3h6.7l4.7 5.9L18.9 3zm-1.2 16.2h1.8L7.4 4.7H5.5l12.2 14.5z"/></svg>
            </a>
            <a href="#" class="transition hover:text-stone-900" aria-label="Instagram">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5h.008v.008H16.5V7.5zM6.75 3h10.5a3.75 3.75 0 013.75 3.75v10.5a3.75 3.75 0 01-3.75 3.75H6.75A3.75 3.75 0 013 17.25V6.75A3.75 3.75 0 016.75 3zm8.25 9a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </a>
            <a href="#" class="transition hover:text-stone-900" aria-label="TikTok">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M16.6 3h-3.1v12.6a2.9 2.9 0 11-2.9-2.9c.3 0 .5 0 .8.1V9.7a5.9 5.9 0 106.1 5.9V9.3a7.6 7.6 0 004.5 1.5V7.7a4.5 4.5 0 01-5.4-4.7z"/></svg>
            </a>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('account.index') }}" class="transition hover:text-stone-900">Sign In</a>
            <a href="{{ route('account.index') }}" class="transition hover:text-stone-900">Create Account</a>
        </div>
    </div>
</div>

<div class="bg-stone-900 px-4 py-2 text-center text-xs font-medium text-stone-300 sm:text-sm">
    Free shipping on every order over $50 &mdash; no code needed
</div>

<header class="sticky top-0 z-30 border-b border-stone-200 bg-white/80 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight">{{ config('app.name', 'Shop') }}</a>

        <nav class="hidden items-center gap-8 text-sm font-medium text-stone-600 md:flex">
            <a href="{{ route('home') }}" class="transition-colors hover:text-stone-900">Home</a>

            <div class="group relative">
                <button type="button" class="inline-flex items-center gap-1 transition-colors hover:text-stone-900">
                    Categories
                    <svg class="h-3.5 w-3.5 text-stone-400 transition group-hover:text-stone-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div class="invisible absolute left-1/2 top-full z-40 w-56 -translate-x-1/2 pt-3 opacity-0 transition duration-150 group-hover:visible group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white py-2 shadow-xl">
                        @foreach ($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category['slug']]) }}" class="block px-4 py-2 text-sm text-stone-600 transition hover:bg-stone-50 hover:text-stone-900">
                                {{ $category['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('products.index') }}" class="transition-colors hover:text-stone-900">Shop</a>
            <a href="{{ route('pages.contact') }}" class="transition-colors hover:text-stone-900">Contact Us</a>
            <a href="{{ route('pages.sell-with-us') }}" class="transition-colors hover:text-stone-900">Sell With Us</a>
            <a href="{{ route('recommendations.show') }}" class="transition-colors hover:text-stone-900">Recommendations</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-4">
            <label class="relative hidden sm:block">
                <span class="sr-only">Search products</span>
                <input
                    type="search"
                    placeholder="Search products&hellip;"
                    class="w-48 rounded-full border border-stone-300 bg-stone-50 py-2 pl-9 pr-4 text-sm placeholder:text-stone-400 transition focus:w-64 focus:border-stone-400 focus:bg-white focus:outline-none"
                >
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </label>

            <button type="button" class="rounded-full p-2 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900 sm:hidden" aria-label="Search products">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>

            <a href="{{ route('account.index') }}" class="rounded-full p-2 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900" aria-label="Account">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </a>

            <a href="{{ route('cart.index') }}" class="relative rounded-full p-2 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900" aria-label="View cart">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.694 2.598-7.152.075-.302-.155-.598-.466-.598H5.106M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <span class="absolute -right-0.5 -top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[10px] font-semibold text-white ring-2 ring-white">0</span>
            </a>
        </div>
    </div>
</header>

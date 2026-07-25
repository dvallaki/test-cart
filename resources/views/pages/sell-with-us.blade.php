@extends('layouts.app')

@section('title', 'Sell With Us — ' . config('app.name', 'Laravel'))

@section('content')
    <section class="relative overflow-hidden bg-stone-900">
        <img
            src="https://loremflickr.com/1600/700/small,business,owner?lock=401"
            alt=""
            loading="eager"
            class="absolute inset-0 h-full w-full object-cover opacity-40"
            onerror="this.style.display='none'"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/70 to-stone-900/40"></div>

        <div class="relative mx-auto max-w-4xl px-4 py-24 text-center sm:px-6 lg:px-8 lg:py-32">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white ring-1 ring-white/20">
                For Makers &amp; Brands
            </p>
            <h1 class="mt-5 text-4xl font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-6xl">
                Sell With Us
            </h1>
            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-stone-300">
                Join our growing marketplace for thoughtfully made goods and put your products in front of thousands of ready-to-buy customers.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="#apply" class="rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-stone-900 shadow-sm transition hover:bg-stone-100">
                    Open Your Shop
                </a>
                <a href="{{ route('pages.contact') }}" class="text-sm font-semibold text-white transition hover:text-stone-200">
                    Talk to our team &rarr;
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Why sell with us?</h2>
            <p class="mt-2 text-sm text-stone-500">Everything you need to launch and grow, built into one platform.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['title' => 'Built-in marketing', 'body' => 'Featured placements, email campaigns, and seasonal promotions that put your products in front of new buyers.', 'icon' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z'],
                ['title' => 'Ready-made storefront', 'body' => 'Your own branded shop page with product galleries, reviews, and search &mdash; no setup or code required.', 'icon' => 'M3 9.75l1.5-6h15l1.5 6m-18 0v9a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-9m-18 0h18M8.25 21V13.5h7.5V21'],
                ['title' => 'Secure payments', 'body' => 'Accept cards, PayPal, and more with fraud protection built in. Payouts arrive on a reliable weekly schedule.', 'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
                ['title' => 'Vetted community', 'body' => 'Every seller is reviewed before launch, keeping quality and trust high for both sellers and shoppers.', 'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
                ['title' => '24/7 seller support', 'body' => 'Real humans on chat and email around the clock to help with listings, orders, and payouts.', 'icon' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'],
                ['title' => 'Seller dashboard', 'body' => 'Track sales, inventory, and performance in real time, all from a single, easy-to-read dashboard.', 'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3.75m8.5-3.75l1 3.75m-9.5 0h10.5'],
            ] as $benefit)
                <div class="rounded-2xl border border-stone-200 bg-white p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-stone-100 text-stone-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $benefit['icon'] }}" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-stone-900">{{ $benefit['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-stone-500">{!! $benefit['body'] !!}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-y border-stone-200 bg-stone-50">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">How it works</h2>
                <p class="mt-2 text-sm text-stone-500">From application to first sale in three steps.</p>
            </div>

            <div class="mt-12 grid gap-10 sm:grid-cols-3">
                @foreach ([
                    ['step' => '01', 'title' => 'Register your shop', 'body' => 'Tell us about your business and submit the application below. Most sellers hear back within 2 business days.'],
                    ['step' => '02', 'title' => 'Add your products', 'body' => 'Upload photos, set pricing, and write descriptions. Your storefront goes live as soon as your first items are approved.'],
                    ['step' => '03', 'title' => 'Get paid to sell', 'body' => 'Connect payouts, set shipping options, and start selling to our community of shoppers.'],
                ] as $item)
                    <div class="relative">
                        <span class="text-4xl font-bold text-stone-200">{{ $item['step'] }}</span>
                        <h3 class="mt-2 text-base font-semibold text-stone-900">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-500">{{ $item['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-stone-200 bg-stone-50">
        <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Simple, transparent pricing</h2>
                <p class="mt-2 text-sm text-stone-500">No setup fees. No monthly minimums.</p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2">
                <div class="rounded-2xl border border-stone-200 bg-white p-8">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Signing up</h3>
                    <p class="mt-2 text-3xl font-bold text-stone-900">Free</p>
                    <p class="mt-2 text-sm text-stone-500">Create your shop and list products at no cost. No subscription required to get started.</p>
                </div>
                <div class="rounded-2xl border border-stone-200 bg-white p-8">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Per sale</h3>
                    <p class="mt-2 text-3xl font-bold text-stone-900">Commission&nbsp;only</p>
                    <p class="mt-2 text-sm text-stone-500">We take a small commission when you make a sale &mdash; you only pay when you earn.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="apply" class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Become a seller</h2>
            <p class="mt-2 text-sm text-stone-500">Tell us about your shop and we'll be in touch within 2 business days.</p>
        </div>

        <form class="mt-10 space-y-5 rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="shop-name" class="block text-sm font-medium text-stone-700">Shop / business name</label>
                    <input
                        id="shop-name"
                        type="text"
                        placeholder="e.g. Grove & Co."
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    >
                </div>
                <div>
                    <label for="contact-name" class="block text-sm font-medium text-stone-700">Contact name</label>
                    <input
                        id="contact-name"
                        type="text"
                        placeholder="Your full name"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        placeholder="you@example.com"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    >
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-stone-700">Phone</label>
                    <input
                        id="phone"
                        type="tel"
                        placeholder="+1 (555) 010-2938"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="country" class="block text-sm font-medium text-stone-700">Country</label>
                    <select
                        id="country"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-700 focus:border-stone-500 focus:outline-none"
                    >
                        <option value="">Select a country</option>
                        @foreach (['United States', 'Canada', 'United Kingdom', 'Ireland', 'Australia', 'New Zealand', 'Germany', 'France', 'Netherlands', 'South Africa', 'Nigeria', 'Kenya', 'India', 'Other'] as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="category" class="block text-sm font-medium text-stone-700">Primary product category</label>
                    <select
                        id="category"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-700 focus:border-stone-500 focus:outline-none"
                    >
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['slug'] }}">{{ $category['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="website" class="block text-sm font-medium text-stone-700">Website or social profile <span class="font-normal text-stone-400">(optional)</span></label>
                <input
                    id="website"
                    type="text"
                    placeholder="https://"
                    class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="about" class="block text-sm font-medium text-stone-700">Tell us about your products</label>
                <textarea
                    id="about"
                    rows="5"
                    placeholder="What do you make or sell, and what makes it stand out?"
                    class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                ></textarea>
            </div>

            <div>
                <label for="banner" class="block text-sm font-medium text-stone-700">Shop banner or logo <span class="font-normal text-stone-400">(optional)</span></label>
                <label
                    for="banner"
                    class="mt-1.5 flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed border-stone-300 bg-stone-50 px-4 py-8 text-center transition hover:border-stone-400 hover:bg-stone-100"
                >
                    <svg class="h-6 w-6 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3.75 3.75M12 9.75l3.75 3.75M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                    </svg>
                    <span class="text-sm font-medium text-stone-700">Click to upload an image</span>
                    <span class="text-xs text-stone-400">PNG or JPG, up to 5MB</span>
                    <input id="banner" type="file" accept="image/png,image/jpeg" class="sr-only">
                </label>
            </div>

            <label class="flex items-start gap-3 text-sm text-stone-600">
                <input type="checkbox" class="mt-0.5 h-4 w-4 shrink-0 rounded border-stone-300 text-stone-900 focus:ring-stone-500">
                <span>
                    I agree to the
                    <a href="{{ route('pages.terms') }}" class="font-medium text-stone-900 underline underline-offset-2">Terms and Conditions</a>
                    and Seller Agreement.
                </span>
            </label>

            <button type="submit" class="w-full rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md sm:w-auto">
                Submit Application
            </button>
        </form>
    </section>

    <section class="bg-stone-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-10 text-center sm:px-6 lg:flex-row lg:text-left lg:px-8">
            <div>
                <h2 class="text-xl font-semibold text-white">Still have questions?</h2>
                <p class="mt-1 text-sm text-stone-300">Reach out and our seller support team will get back to you.</p>
            </div>
            <a href="{{ route('pages.contact') }}" class="shrink-0 rounded-full bg-white px-6 py-3 text-sm font-semibold text-stone-900 transition hover:bg-stone-100">
                Contact Us
            </a>
        </div>
    </section>
@endsection

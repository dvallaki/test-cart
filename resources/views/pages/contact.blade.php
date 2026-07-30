@extends('layouts.app')

@section('title', 'Contact — ' . config('app.name', 'Laravel'))

@section('content')
    <section class="bg-stone-900">
        <div class="mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Contact Us</h1>
            <p class="mt-2 max-w-md text-sm text-stone-300">We'd love to hear from you. Send us a message and we'll respond within one business day.</p>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-3">
            <form class="space-y-5 lg:col-span-2">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-stone-700">Name</label>
                        <input
                            id="name"
                            type="text"
                            placeholder="Your full name"
                            class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            placeholder="you@example.com"
                            class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-stone-700">Subject</label>
                    <input
                        id="subject"
                        type="text"
                        placeholder="How can we help?"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-stone-700">Message</label>
                    <textarea
                        id="message"
                        rows="6"
                        placeholder="Tell us more..."
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                    ></textarea>
                </div>

                <button type="submit" class="inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md">
                    Send Message
                </button>
            </form>

            <div class="space-y-8">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Location</h2>
                    <p class="mt-2 text-sm text-stone-700">San Francisco, CA</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Email</h2>
                    <a href="mailto:support@example.com" class="mt-2 block text-sm text-stone-700 transition hover:text-stone-900">support@example.com</a>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Phone</h2>
                    <a href="tel:+15550102938" class="mt-2 block text-sm text-stone-700 transition hover:text-stone-900">+1 (555) 010-2938</a>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Hours</h2>
                    <p class="mt-2 text-sm text-stone-700">Mon&ndash;Fri, 9am&ndash;6pm PT</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-400">Need a quick answer?</h2>
                    <button type="button" data-support-chat-open class="mt-2 inline-flex items-center text-sm font-medium text-stone-900 underline underline-offset-2 hover:text-stone-600">
                        Chat with support &rarr;
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection

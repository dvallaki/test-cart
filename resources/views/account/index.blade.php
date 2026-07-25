@extends('layouts.app')

@section('title', 'Account — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-md px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold tracking-tight text-stone-900">Sign in</h1>
        <p class="mt-1 text-sm text-stone-500">Access your orders, addresses, and saved items.</p>

        <form class="mt-8 space-y-4">
            <div>
                <label for="email" class="block text-sm font-medium text-stone-700">Email address</label>
                <input
                    id="email"
                    type="email"
                    placeholder="you@example.com"
                    class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                >
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                <input
                    id="password"
                    type="password"
                    placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                    class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-stone-500 focus:outline-none"
                >
            </div>
            <button type="submit" class="w-full rounded-full bg-stone-900 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700">
                Sign In
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            Don't have an account?
            <a href="#" class="font-semibold text-stone-900 hover:underline">Create one</a>
        </p>
    </main>
@endsection

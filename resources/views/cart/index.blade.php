@extends('layouts.app')

@section('title', 'Your Cart — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-stone-100 text-stone-500">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.694 2.598-7.152.075-.302-.155-.598-.466-.598H5.106M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
            </svg>
        </div>
        <h1 class="mt-6 text-2xl font-bold tracking-tight text-stone-900">Your cart is empty</h1>
        <p class="mt-2 text-sm text-stone-500">Looks like you haven't added anything yet. Start browsing to fill it up.</p>
        <a href="{{ route('products.index') }}" class="mt-8 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-700 hover:shadow-md">
            Continue Shopping
        </a>
    </main>
@endsection

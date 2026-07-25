@extends('layouts.app')

@section('title', $title . ' — ' . config('app.name', 'Laravel'))

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">{{ $title }}</h1>
        <p class="mt-2 text-base font-medium text-stone-600">{{ $lead }}</p>
        <p class="mt-6 max-w-2xl text-sm leading-relaxed text-stone-600">{{ $body }}</p>
    </main>
@endsection

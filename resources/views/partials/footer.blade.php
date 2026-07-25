<footer class="border-t border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-10 sm:flex-row sm:justify-between">
            <div>
                <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-stone-900">{{ config('app.name', 'Shop') }}</a>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-stone-500">
                    Everyday goods, thoughtfully made. Quality essentials for your home and life.
                </p>
                <div class="mt-5 flex items-center gap-3 text-stone-500">
                    <a href="#" class="rounded-full p-2 transition hover:bg-stone-100 hover:text-stone-900" aria-label="Facebook">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7.5h2.5l.5-3H13.5V8.5c0-.9.3-1.5 1.6-1.5H16.5V4.3c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2V10.5H7.5v3H10V21h3.5z"/></svg>
                    </a>
                    <a href="#" class="rounded-full p-2 transition hover:bg-stone-100 hover:text-stone-900" aria-label="Twitter / X">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 3H22l-7.1 8.1L23 21h-6.6l-5.2-6.5L5.3 21H2.2l7.6-8.7L2 3h6.7l4.7 5.9L18.9 3zm-1.2 16.2h1.8L7.4 4.7H5.5l12.2 14.5z"/></svg>
                    </a>
                    <a href="#" class="rounded-full p-2 transition hover:bg-stone-100 hover:text-stone-900" aria-label="Instagram">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5h.008v.008H16.5V7.5zM6.75 3h10.5a3.75 3.75 0 013.75 3.75v10.5a3.75 3.75 0 01-3.75 3.75H6.75A3.75 3.75 0 013 17.25V6.75A3.75 3.75 0 016.75 3zm8.25 9a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </a>
                    <a href="#" class="rounded-full p-2 transition hover:bg-stone-100 hover:text-stone-900" aria-label="TikTok">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.6 3h-3.1v12.6a2.9 2.9 0 11-2.9-2.9c.3 0 .5 0 .8.1V9.7a5.9 5.9 0 106.1 5.9V9.3a7.6 7.6 0 004.5 1.5V7.7a4.5 4.5 0 01-5.4-4.7z"/></svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:gap-16">
                <div>
                    <h3 class="text-sm font-semibold text-stone-900">Quick Links</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-stone-500">
                        <li><a href="{{ route('pages.contact') }}" class="transition hover:text-stone-900">Contact</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="transition hover:text-stone-900">Terms and Conditions</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="transition hover:text-stone-900">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.shipping') }}" class="transition hover:text-stone-900">Shipping and Returns</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-stone-200 pt-6 text-center text-sm text-stone-500">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Shop') }}. All rights reserved.</p>
        </div>
    </div>
</footer>

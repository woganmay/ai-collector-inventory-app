<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="antialiased bg-[#FDFDFC] text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">

        <header class="max-w-3xl mx-auto px-6 pt-8 flex items-center justify-between">
            <span class="font-semibold tracking-tight">{{ config('app.name') }}</span>

            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('inventory.index') }}" class="px-4 py-1.5 rounded-md bg-[#1b1b18] text-white dark:bg-[#EDEDEC] dark:text-[#1b1b18] hover:opacity-90 transition">
                        Go to inventory
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-md bg-[#1b1b18] text-white dark:bg-[#EDEDEC] dark:text-[#1b1b18] hover:opacity-90 transition">
                        Sign up
                    </a>
                @endauth
            </nav>
        </header>

        <main class="max-w-3xl mx-auto px-6">

            <section class="pt-20 pb-16 text-center">
                <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight leading-tight">
                    Know exactly<br class="hidden sm:block"> what's in your collection.
                </h1>
                <p class="mt-5 text-lg text-[#706f6c] dark:text-[#A1A09A] max-w-xl mx-auto">
                    A simple, focused inventory tracker for collectors. Log items, track quantities,
                    and keep your collection organized — nothing you don't need.
                </p>

                @guest
                    <div class="mt-8 flex items-center justify-center gap-3">
                        <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-md bg-[#1b1b18] text-white dark:bg-[#EDEDEC] dark:text-[#1b1b18] font-medium hover:opacity-90 transition">
                            Get started — it's free
                        </a>
                        <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] font-medium hover:border-[#1b1b18] dark:hover:border-white transition">
                            Log in
                        </a>
                    </div>
                @endguest
            </section>

            <section class="pb-20 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div class="w-9 h-9 rounded-md bg-[#f5f5f4] dark:bg-[#161615] flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </div>
                    <h3 class="font-medium mb-1.5">Catalog items in seconds</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Add each piece with a name, SKU, and brand. No forms to wrestle with —
                        just the fields that matter.
                    </p>
                </div>

                <div class="p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div class="w-9 h-9 rounded-md bg-[#f5f5f4] dark:bg-[#161615] flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10M18 20V4M6 20v-4"/></svg>
                    </div>
                    <h3 class="font-medium mb-1.5">Track quantities live</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Bump counts up or down as pieces come in or go out, with a running
                        total always in view.
                    </p>
                </div>

                <div class="p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div class="w-9 h-9 rounded-md bg-[#f5f5f4] dark:bg-[#161615] flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <h3 class="font-medium mb-1.5">Your collection, private</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Every account keeps its own inventory. Sign in and it's exactly
                        as you left it.
                    </p>
                </div>
            </section>

            <section class="pb-16">
                <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] px-6 py-5 flex items-center gap-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    <span class="text-lg leading-none">⚡</span>
                    <p>
                        Built and deployed end-to-end — from first prompt to a validated,
                        live product — in <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">22 minutes</span>,
                        using <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Claude Sonnet 5</span>
                        exclusively in <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Low effort mode</span>.
                    </p>
                </div>
            </section>

        </main>

        <footer class="max-w-3xl mx-auto px-6 pb-10 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
            {{ config('app.name') }} &middot; built on Laravel &middot;
            <a href="{{ route('conversation') }}" class="underline hover:text-[#1b1b18] dark:hover:text-white transition">how it was built</a>
        </footer>

    </body>
</html>

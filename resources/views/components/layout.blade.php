@props(['title' => 'LoveNote'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title === 'LoveNote' ? 'LoveNote' : $title.' &middot; LoveNote' }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-rose-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <header class="border-b border-rose-200 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
            <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight text-rose-600 dark:text-rose-400">
                    LoveNote
                </a>

                <div class="flex flex-wrap items-center justify-end gap-x-3 gap-y-1 text-xs sm:gap-x-4 sm:text-sm">
                    <a href="{{ route('home') }}" class="rounded-lg px-2 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                        Home
                    </a>
                    <a href="{{ route('templates.index') }}" class="rounded-lg px-2 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                        Browse templates
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-2 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                            Dashboard
                        </a>
                        <a href="{{ route('cards.index') }}" class="rounded-lg px-2 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                            My cards
                        </a>

                        @can('access-admin')
                            <a href="{{ route('admin.index') }}" class="rounded-lg px-2 py-2 font-medium text-rose-700 hover:bg-rose-100 dark:text-rose-300 dark:hover:bg-slate-800">
                                Admin dashboard
                            </a>
                            <a href="{{ route('admin.templates.index') }}" class="rounded-lg px-2 py-2 font-medium text-rose-700 hover:bg-rose-100 dark:text-rose-300 dark:hover:bg-slate-800">
                                Manage templates
                            </a>
                            <a href="{{ route('admin.cards.index') }}" class="rounded-lg px-2 py-2 font-medium text-rose-700 hover:bg-rose-100 dark:text-rose-300 dark:hover:bg-slate-800">
                                Moderate cards
                            </a>
                        @endcan

                        <span class="hidden px-2 text-slate-500 md:inline dark:text-slate-400">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-2 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 font-medium text-slate-700 hover:bg-rose-100 hover:text-rose-700 dark:text-slate-200 dark:hover:bg-slate-800">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-rose-600 px-3 py-2 font-medium text-white hover:bg-rose-700">
                            Register
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="border-t border-rose-200 py-8 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
            <a href="{{ route('home') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">LoveNote</a> &mdash; cards made personal.
        </footer>
    </body>
</html>

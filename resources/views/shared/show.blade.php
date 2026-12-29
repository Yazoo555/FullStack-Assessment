<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>A LoveNote card for {{ $card->recipient_name }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="flex min-h-screen flex-col items-center justify-center bg-rose-50 p-4 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <main class="w-full max-w-md">
            <div class="rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-6 shadow-lg dark:border-slate-800">
                <div class="rounded-xl bg-white/90 p-8 text-center shadow">
                    @if ($card->photo_path)
                        <img src="{{ asset('storage/'.$card->photo_path) }}" alt="Photo added to the card" class="mb-5 h-40 w-full rounded-lg object-cover">
                    @endif
                    <p class="text-xs font-semibold uppercase tracking-widest text-rose-500">A note for</p>
                    <p class="mt-2 text-2xl font-semibold">{{ $card->recipient_name }}</p>
                    <div class="my-5 h-px bg-rose-200"></div>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $card->message }}</p>
                    <p class="mt-6 text-xs text-slate-500">{{ $card->template->title }}</p>
                </div>
            </div>
            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                Made with <a href="{{ route('home') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">LoveNote</a>
            </p>
        </main>
    </body>
</html>

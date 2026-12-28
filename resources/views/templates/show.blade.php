<x-layout title="{{ $template->title }}">
    <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; All templates
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <div class="flex min-h-80 items-center justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-8 shadow-sm dark:border-slate-800">
            @if ($template->image_path)
                <img src="{{ asset('storage/'.$template->image_path) }}" alt="Preview of {{ $template->title }}" class="h-full w-full rounded-xl object-cover">
            @else
                <div class="w-full max-w-sm rounded-xl bg-white/90 p-8 text-center shadow-lg">
                    <p class="text-xs font-semibold uppercase tracking-widest text-rose-500">A note for</p>
                    <p class="mt-2 text-2xl font-semibold">Your recipient</p>
                    <div class="my-5 h-px bg-rose-200"></div>
                    <p class="text-sm leading-relaxed text-slate-600">Your personal message will appear here.</p>
                </div>
            @endif
        </div>

        <section class="space-y-4">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $template->title }}</h1>
            <p class="text-slate-600 dark:text-slate-300">{{ $template->description }}</p>
            <div class="rounded-xl border border-rose-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="font-semibold">Make it yours</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                    Choose a recipient, write a message, and add a photo when you create your card.
                </p>
                @auth
                    <a href="{{ route('cards.create', $template) }}" class="mt-4 inline-block rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                        Create a card
                    </a>
                @else
                    <a href="{{ route('login') }}" class="mt-4 inline-block text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
                        Log in to create a card
                    </a>
                @endauth
            </div>
        </section>
    </div>
</x-layout>

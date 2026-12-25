<x-layout title="Your card preview">
    <a href="{{ route('cards.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; My cards
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <div class="flex min-h-96 flex-col justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-8 shadow-sm dark:border-slate-800">
            <div class="w-full max-w-sm rounded-xl bg-white/90 p-8 text-center shadow-lg">
                @if ($card->photo_path)
                    <img src="{{ asset('storage/'.$card->photo_path) }}" alt="Photo added to the card" class="mb-5 h-40 w-full rounded-lg object-cover">
                @endif
                <p class="text-xs font-semibold uppercase tracking-widest text-rose-500">A note for</p>
                <p class="mt-2 text-2xl font-semibold">{{ $card->recipient_name }}</p>
                <div class="my-5 h-px bg-rose-200"></div>
                <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $card->message }}</p>
            </div>
        </div>

        <section class="space-y-4">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Your card is ready</h1>
            <p class="text-slate-600 dark:text-slate-300">
                Made with the <strong>{{ $card->template->title }}</strong> template.
            </p>

            <div class="rounded-xl border border-rose-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="font-semibold">Manage this card</h2>
                <div class="mt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('cards.edit', $card) }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">Edit card</a>
                    <form method="POST" action="{{ route('cards.destroy', $card) }}" onsubmit="return confirm('Delete this card?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-medium text-red-600 hover:underline dark:text-red-400">Delete card</button>
                    </form>
                </div>

                <div class="mt-4 border-t border-rose-100 pt-4 dark:border-slate-800">
                    <p class="text-sm font-medium">Share link</p>
                    <a href="{{ route('shared-cards.show', $card->share_token) }}" class="mt-1 block break-all text-sm text-rose-600 hover:underline dark:text-rose-400">
                        {{ route('shared-cards.show', $card->share_token) }}
                    </a>
                </div>
            </div>

            <a href="{{ route('templates.index') }}" class="inline-block text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
                Browse more templates &rarr;
            </a>
        </section>
    </div>
</x-layout>

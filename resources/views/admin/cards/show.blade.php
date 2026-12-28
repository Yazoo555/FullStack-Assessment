<x-layout title="Card moderation details">
    <a href="{{ route('admin.cards.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; Moderate cards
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
            <h1 class="text-3xl font-semibold tracking-tight">Card details</h1>
            <dl class="space-y-3 rounded-xl border border-rose-200 bg-white p-5 text-sm dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Recipient</dt>
                    <dd class="mt-1">{{ $card->recipient_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Template</dt>
                    <dd class="mt-1">{{ $card->template->title }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Created by</dt>
                    <dd class="mt-1">{{ $card->user->name }} ({{ $card->user->email }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Created</dt>
                    <dd class="mt-1">{{ $card->created_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('admin.cards.destroy', $card) }}" onsubmit="return confirm('Remove this card?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Remove this card
                </button>
            </form>
        </section>
    </div>
</x-layout>

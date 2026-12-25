<x-layout title="My cards">
    <div class="mb-10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">My cards</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Cards you have created.</p>
        </div>
        <a href="{{ route('templates.index') }}" class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
            Create a card
        </a>
    </div>

    @if ($cards->isEmpty())
        <div class="rounded-2xl border border-dashed border-rose-300 bg-white p-10 text-center dark:border-rose-800 dark:bg-slate-900">
            <p class="font-medium">You have not created any cards yet.</p>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Choose a template to make your first card.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($cards as $card)
                <article class="overflow-hidden rounded-2xl border border-rose-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex h-36 items-center justify-center bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-4">
                        @if ($card->photo_path)
                            <img src="{{ asset('storage/'.$card->photo_path) }}" alt="" class="h-full w-full rounded-lg object-cover">
                        @else
                            <span class="text-center text-lg font-semibold text-white drop-shadow-sm">{{ $card->recipient_name }}</span>
                        @endif
                    </div>
                    <div class="space-y-3 p-5">
                        <div>
                            <h2 class="text-lg font-semibold">For {{ $card->recipient_name }}</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $card->template->title }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('cards.show', $card) }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">Preview</a>
                            <a href="{{ route('cards.edit', $card) }}" class="text-sm font-medium text-slate-700 hover:underline dark:text-slate-200">Edit</a>
                            <form method="POST" action="{{ route('cards.destroy', $card) }}" onsubmit="return confirm('Delete this card?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $cards->links() }}
        </div>
    @endif
</x-layout>

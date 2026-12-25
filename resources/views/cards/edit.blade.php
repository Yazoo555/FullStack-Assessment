<x-layout title="Edit card">
    <a href="{{ route('cards.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; My cards
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <section class="space-y-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-rose-600 dark:text-rose-400">Editing a card</p>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $card->template->title }}</h1>

            <div class="flex min-h-64 items-center justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-8 dark:border-slate-800">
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
        </section>

        <section>
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('cards.update', $card) }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-rose-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                @csrf
                @method('PUT')

                <div>
                    <label for="recipient_name" class="block text-sm font-medium">Recipient name</label>
                    <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name', $card->recipient_name) }}" required class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium">Your message</label>
                    <textarea id="message" name="message" rows="6" required class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('message', $card->message) }}</textarea>
                </div>

                <div>
                    <label for="photo" class="block text-sm font-medium">Replace photo (optional)</label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-rose-100 file:px-4 file:py-2 file:text-rose-700 dark:text-slate-300 dark:file:bg-slate-800 dark:file:text-rose-300">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Leave empty to keep your current photo. JPG, PNG or WebP, up to 2 MB.</p>
                </div>

                <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                    Save changes
                </button>
            </form>
        </section>
    </div>
</x-layout>

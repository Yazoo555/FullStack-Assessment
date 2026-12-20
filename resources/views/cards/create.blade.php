<x-layout title="Create a card">
    <a href="{{ route('templates.show', $template) }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; Back to template
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <section class="space-y-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-rose-600 dark:text-rose-400">Creating with</p>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $template->title }}</h1>
            <p class="text-slate-600 dark:text-slate-300">{{ $template->description }}</p>

            <div class="flex min-h-64 items-center justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-8 dark:border-slate-800">
                <div class="w-full max-w-sm rounded-xl bg-white/90 p-8 text-center shadow-lg">
                    <p class="text-xs font-semibold uppercase tracking-widest text-rose-500">A note for</p>
                    <p class="mt-2 text-2xl font-semibold">Your recipient</p>
                    <div class="my-5 h-px bg-rose-200"></div>
                    <p class="text-sm leading-relaxed text-slate-600">Your message will appear here.</p>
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

            <form method="POST" action="{{ route('cards.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-rose-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                @csrf
                <input type="hidden" name="template_id" value="{{ $template->id }}">

                <div>
                    <label for="recipient_name" class="block text-sm font-medium">Recipient name</label>
                    <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name') }}" required autofocus class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium">Your message</label>
                    <textarea id="message" name="message" rows="6" required class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label for="photo" class="block text-sm font-medium">Photo (optional)</label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-rose-100 file:px-4 file:py-2 file:text-rose-700 dark:text-slate-300 dark:file:bg-slate-800 dark:file:text-rose-300">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPG, PNG or WebP, up to 2 MB.</p>
                </div>

                <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                    Create card
                </button>
            </form>
        </section>
    </div>
</x-layout>

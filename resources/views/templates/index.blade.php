<x-layout title="Card templates">
    <section class="mb-10 space-y-3">
        <p class="text-sm font-semibold uppercase tracking-widest text-rose-600 dark:text-rose-400">LoveNote</p>
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Choose a card template</h1>
        <p class="max-w-2xl text-slate-600 dark:text-slate-300">
            Pick a design you love, then make it yours with a recipient name and a personal message.
        </p>
    </section>

    @if ($templates->isEmpty())
        <div class="rounded-2xl border border-dashed border-rose-300 bg-white p-10 text-center dark:border-rose-800 dark:bg-slate-900">
            <p class="font-medium">No templates are available yet.</p>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Please check back soon.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($templates as $template)
                <article class="overflow-hidden rounded-2xl border border-rose-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                    <a href="{{ route('templates.show', $template) }}" class="block focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500">
                        <div class="flex h-40 items-center justify-center bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-6">
                            @if ($template->image_path)
                                <img src="{{ asset('storage/'.$template->image_path) }}" alt="" class="h-full w-full rounded-lg object-cover">
                            @else
                                <span class="text-center text-lg font-semibold text-white drop-shadow-sm">{{ $template->title }}</span>
                            @endif
                        </div>
                        <div class="space-y-2 p-5">
                            <h2 class="text-lg font-semibold">{{ $template->title }}</h2>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $template->description }}</p>
                            <span class="inline-block pt-1 text-sm font-medium text-rose-600 dark:text-rose-400">View template &rarr;</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $templates->links() }}
        </div>
    @endif
</x-layout>

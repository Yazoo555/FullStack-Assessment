<x-layout title="LoveNote">
    <section class="rounded-3xl border border-rose-200 bg-gradient-to-br from-rose-100 via-pink-50 to-amber-50 p-8 shadow-sm dark:border-slate-800 dark:from-rose-950/50 dark:via-slate-900 dark:to-amber-950/30 sm:p-12">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 dark:text-rose-400">LoveNote</p>
        <h1 class="mt-4 max-w-2xl text-4xl font-semibold tracking-tight sm:text-5xl">
            Make a Valentine card that feels like you.
        </h1>
        <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-300">
            Choose a template, add your recipient's name and a personal message, include a photo if you like,
            and share your card through a unique link.
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('templates.index') }}" class="rounded-lg bg-rose-600 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-700">
                Browse Templates
            </a>
            <a href="{{ $createUrl }}" class="rounded-lg border border-rose-300 bg-white px-5 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-50 dark:border-slate-700 dark:bg-slate-800 dark:text-rose-300 dark:hover:bg-slate-700">
                Create a Card
            </a>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-4 border-t border-rose-200 pt-6 text-sm dark:border-slate-800">
            @guest
                <a href="{{ route('login') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">Log in</a>
                <a href="{{ route('register') }}" class="font-medium text-slate-700 hover:underline dark:text-slate-200">Register</a>
            @else
                <a href="{{ route('cards.index') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">My Cards</a>
                <a href="{{ route('dashboard') }}" class="font-medium text-slate-700 hover:underline dark:text-slate-200">Dashboard</a>
                @can('access-admin')
                    <a href="{{ route('admin.index') }}" class="font-medium text-slate-700 hover:underline dark:text-slate-200">Admin Dashboard</a>
                @endcan
            @endguest
        </div>
    </section>

    <section class="mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">Featured templates</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">A few designs ready for your personal touch.</p>
            </div>
            <a href="{{ route('templates.index') }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
                View all templates &rarr;
            </a>
        </div>

        @if ($featuredTemplates->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-rose-300 bg-white p-10 text-center dark:border-rose-800 dark:bg-slate-900">
                <p class="font-medium">No templates are available yet.</p>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Please check back soon.</p>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredTemplates as $template)
                    <article class="overflow-hidden rounded-2xl border border-rose-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                        <a href="{{ route('templates.show', $template) }}" class="block focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500">
                            <div class="flex h-36 items-center justify-center bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-5">
                                @if ($template->image_path)
                                    <img src="{{ asset('storage/'.$template->image_path) }}" alt="" class="h-full w-full rounded-lg object-cover">
                                @else
                                    <span class="text-center text-lg font-semibold text-white drop-shadow-sm">{{ $template->title }}</span>
                                @endif
                            </div>
                            <div class="space-y-2 p-5">
                                <h3 class="text-lg font-semibold">{{ $template->title }}</h3>
                                <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $template->description }}</p>
                                <span class="inline-block pt-1 text-sm font-medium text-rose-600 dark:text-rose-400">View template &rarr;</span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-14 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-rose-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h3 class="font-semibold">1. Pick a template</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Browse designs and open one that fits your message.</p>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h3 class="font-semibold">2. Make it personal</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Add a recipient, write your note, and optionally attach a photo.</p>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h3 class="font-semibold">3. Preview and share</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Review your card and send its unique link to someone special.</p>
        </div>
    </section>
</x-layout>

<x-layout title="Admin area">
    <h1 class="text-3xl font-semibold tracking-tight">Admin area</h1>
    <p class="mt-3 text-slate-600 dark:text-slate-300">
        Manage card templates and moderate user-created cards.
    </p>

    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
        <a href="{{ route('admin.templates.index') }}" class="rounded-2xl border border-rose-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-semibold">Manage templates</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Create, edit, activate, and remove card templates.</p>
            <span class="mt-4 inline-block text-sm font-medium text-rose-600 dark:text-rose-400">Open templates &rarr;</span>
        </a>

        <a href="{{ route('admin.cards.index') }}" class="rounded-2xl border border-rose-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-semibold">Moderate cards</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Review cards created by users and remove inappropriate ones.</p>
            <span class="mt-4 inline-block text-sm font-medium text-rose-600 dark:text-rose-400">Open moderation &rarr;</span>
        </a>
    </div>

    <a href="{{ route('templates.index') }}" class="mt-8 inline-block text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; Back to templates
    </a>
</x-layout>

<x-layout title="Dashboard">
    <p class="text-xs font-semibold uppercase tracking-widest text-rose-600 dark:text-rose-400">Dashboard</p>
    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Welcome, {{ auth()->user()->name }}</h1>
    <p class="mt-3 text-slate-600 dark:text-slate-300">
        Pick up where you left off: create a new card or manage the ones you have made.
    </p>

    <div class="mt-8 flex flex-wrap items-center gap-3">
        <a href="{{ $createUrl }}" class="rounded-lg bg-rose-600 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-700">
            Create a card
        </a>
        <a href="{{ route('cards.index') }}" class="rounded-lg border border-rose-300 bg-white px-5 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-50 dark:border-slate-700 dark:bg-slate-800 dark:text-rose-300 dark:hover:bg-slate-700">
            My cards
        </a>
        <a href="{{ route('templates.index') }}" class="rounded-lg px-5 py-3 text-sm font-medium text-slate-700 hover:underline dark:text-slate-200">
            Browse templates
        </a>
        @can('access-admin')
            <a href="{{ route('admin.index') }}" class="rounded-lg px-5 py-3 text-sm font-medium text-rose-700 hover:underline dark:text-rose-300">
                Admin dashboard
            </a>
        @endcan
    </div>
</x-layout>

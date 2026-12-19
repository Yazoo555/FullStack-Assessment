<x-layout title="Your dashboard">
    <h1 class="text-3xl font-semibold tracking-tight">Welcome, {{ auth()->user()->name }}</h1>
    <p class="mt-3 text-slate-600 dark:text-slate-300">
        You are signed in. Card creation and management will be available here soon.
    </p>
    <a href="{{ route('templates.index') }}" class="mt-6 inline-block rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
        Browse templates
    </a>
</x-layout>

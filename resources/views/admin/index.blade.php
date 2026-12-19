<x-layout title="Admin area">
    <h1 class="text-3xl font-semibold tracking-tight">Admin area</h1>
    <p class="mt-3 text-slate-600 dark:text-slate-300">
        This page is only available to users with the admin role. Template management and card moderation will appear here.
    </p>
    <a href="{{ route('templates.index') }}" class="mt-6 inline-block text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; Back to templates
    </a>
</x-layout>

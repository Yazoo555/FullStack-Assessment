<x-layout title="Edit template">
    <a href="{{ route('admin.templates.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
        &larr; Manage templates
    </a>

    <h1 class="mt-4 text-3xl font-semibold tracking-tight">Edit template</h1>

    <div class="mt-6 max-w-2xl">
        @include('admin.templates.partials.form', [
            'action' => route('admin.templates.update', $template),
            'method' => 'PUT',
            'template' => $template,
            'submitLabel' => 'Save changes',
        ])
    </div>
</x-layout>

<x-layout title="Manage templates">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.index') }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
                &larr; Admin area
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">Manage templates</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">All templates, including inactive ones.</p>
        </div>
        <a href="{{ route('admin.templates.create') }}" class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
            New template
        </a>
    </div>

    @if ($templates->isEmpty())
        <div class="rounded-2xl border border-dashed border-rose-300 bg-white p-10 text-center dark:border-rose-800 dark:bg-slate-900">
            <p class="font-medium">No templates have been created yet.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($templates as $template)
                <article class="flex flex-col gap-4 rounded-2xl border border-rose-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-2">
                            @if ($template->image_path)
                                <img src="{{ asset('storage/'.$template->image_path) }}" alt="" class="h-full w-full rounded object-cover">
                            @else
                                <span class="text-center text-xs font-semibold text-white drop-shadow-sm">{{ $template->title }}</span>
                            @endif
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold">{{ $template->title }}</h2>
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $template->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $template->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $template->description }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $template->cards_count }} card{{ $template->cards_count === 1 ? '' : 's' }} using this template
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.templates.edit', $template) }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">Edit</a>
                        <form method="POST" action="{{ route('admin.templates.toggle', $template) }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-slate-700 hover:underline dark:text-slate-200">
                                {{ $template->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @if ($template->cards_count === 0)
                            <form method="POST" action="{{ route('admin.templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-500 dark:text-slate-400">In use &mdash; deactivate instead</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $templates->links() }}
        </div>
    @endif
</x-layout>

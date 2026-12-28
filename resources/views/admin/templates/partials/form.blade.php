@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
        <ul class="list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-rose-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if (($method ?? null) !== null)
        @method($method)
    @endif

    <div>
        <label for="title" class="block text-sm font-medium">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $template?->title) }}" required class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $template?->description) }}</textarea>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium">Template image (optional)</label>
        @if ($template?->image_path)
            <img src="{{ asset('storage/'.$template->image_path) }}" alt="Current template image" class="mb-3 h-24 w-36 rounded-lg object-cover">
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-rose-100 file:px-4 file:py-2 file:text-rose-700 dark:text-slate-300 dark:file:bg-slate-800 dark:file:text-rose-300">
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPG, PNG or WebP, up to 2 MB.</p>
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template?->is_active ?? true)) class="rounded border-rose-300 text-rose-600">
            Active (visible to users)
        </label>
    </div>

    <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
        {{ $submitLabel }}
    </button>
</form>

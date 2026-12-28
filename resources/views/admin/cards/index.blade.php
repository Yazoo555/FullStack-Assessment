<x-layout title="Moderate cards">
    <div class="mb-8">
        <a href="{{ route('admin.index') }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">
            &larr; Admin area
        </a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight">Moderate cards</h1>
        <p class="mt-2 text-slate-600 dark:text-slate-300">Review all cards created by users.</p>
    </div>

    @if ($cards->isEmpty())
        <div class="rounded-2xl border border-dashed border-rose-300 bg-white p-10 text-center dark:border-rose-800 dark:bg-slate-900">
            <p class="font-medium">No cards have been created yet.</p>
        </div>
    @else
        <div class="overflow-x-auto rounded-2xl border border-rose-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-rose-200 text-xs uppercase tracking-wider text-slate-500 dark:border-slate-800">
                    <tr>
                        <th class="px-4 py-3">Recipient</th>
                        <th class="px-4 py-3">Template</th>
                        <th class="px-4 py-3">Created by</th>
                        <th class="px-4 py-3">Created</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100 dark:divide-slate-800">
                    @foreach ($cards as $card)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $card->recipient_name }}</td>
                            <td class="px-4 py-3">{{ $card->template->title }}</td>
                            <td class="px-4 py-3">
                                {{ $card->user->name }}
                                <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $card->user->email }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $card->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('admin.cards.show', $card) }}" class="text-sm font-medium text-rose-600 hover:underline dark:text-rose-400">View</a>
                                    <form method="POST" action="{{ route('admin.cards.destroy', $card) }}" onsubmit="return confirm('Remove this card?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:underline dark:text-red-400">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-10">
            {{ $cards->links() }}
        </div>
    @endif
</x-layout>

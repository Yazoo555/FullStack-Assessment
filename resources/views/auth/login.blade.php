<x-layout title="Log in">
    <div class="mx-auto max-w-md">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Welcome back</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Log in to create and manage your cards.</p>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5 rounded-2xl border border-rose-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="remember" value="1" class="rounded border-rose-300 text-rose-600">
                Remember me
            </label>

            <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                Log in
            </button>

            <p class="text-center text-sm text-slate-600 dark:text-slate-300">
                New to LoveNote?
                <a href="{{ route('register') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">Create an account</a>
            </p>
        </form>
    </div>
</x-layout>

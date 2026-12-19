<x-layout title="Register">
    <div class="mx-auto max-w-md">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Create your account</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Join LoveNote to make and share your own cards.</p>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5 rounded-2xl border border-rose-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">At least 8 characters.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            </div>

            <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                Create account
            </button>

            <p class="text-center text-sm text-slate-600 dark:text-slate-300">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-rose-600 hover:underline dark:text-rose-400">Log in</a>
            </p>
        </form>
    </div>
</x-layout>

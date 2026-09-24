<x-guest-layout>
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="text-3xl font-black tracking-tight text-slate-900">Welcome Back</h2>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Username</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-3 text-base text-slate-800 placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-blue-100" placeholder="">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-3 text-base text-slate-800 placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-blue-100" placeholder="">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="text-right">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-slate-500 transition hover:text-sky-600">
                    Forgot Password?
                </a>
            @endif
        </div>

        <button type="submit" class="mt-3 w-full rounded-md bg-[linear-gradient(180deg,#1b7de8_0%,#0d63d6_100%)] px-4 py-3 text-base font-semibold text-white shadow-[0_12px_20px_-12px_rgba(13,99,214,0.9)] transition hover:brightness-105">
            Login
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-slate-500">
        Don’t have an account?
        <a href="{{ route('register') }}" class="ml-1 font-semibold text-sky-600 transition hover:text-sky-700">Sign Up</a>
    </div>
</x-guest-layout>

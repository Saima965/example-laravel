<header class="sticky top-0 z-40 bg-white/90 shadow-sm backdrop-blur-sm">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:flex-nowrap sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 ring-1 ring-indigo-200">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                </svg>
            </span>
            <span>
                <span class="block text-lg font-black tracking-tight text-slate-900">EventFlow</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Event Platform</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
            <a href="{{ url('/') }}" class="transition hover:text-indigo-600">Home</a>
            <a href="{{ url('/#upcoming') }}" class="transition hover:text-indigo-600">Events</a>
            <a href="{{ url('/#features') }}" class="transition hover:text-indigo-600">About</a>
            @if (Route::has('organization.register'))
                <a href="{{ route('organization.register') }}" class="transition hover:text-indigo-600">Organizations</a>
            @endif
        </nav>

        <div class="flex w-full flex-wrap items-center justify-end gap-2 sm:w-auto sm:flex-nowrap sm:gap-3">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">Login</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">User Registration</a>
            @endif
            @if (Route::has('organization.register'))
                <a href="{{ route('organization.register') }}" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500">Organization Registration</a>
            @endif
        </div>
    </div>
</header>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-700">Content manager</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">Homepage Content</h1>
            </div>
            <a href="{{ route('system-admin.dashboard') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($sectionCards as $card)
                    @php
                        $section = $sections->get($card['key']) ?? new App\Models\HomepageSection(App\Models\HomepageSection::getDefault($card['key']));
                    @endphp

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-700">
                                {{ strtoupper(substr($card['key'], 0, 1)) }}
                            </span>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $section->is_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $section->is_enabled ? 'Visible' : 'Hidden' }}
                            </span>
                        </div>

                        <h2 class="mt-5 text-xl font-bold text-slate-900">{{ $card['label'] }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $card['description'] }}</p>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $section->section_key }}</span>
                            <a href="{{ route('system-admin.content.edit', ['section' => $card['key']]) }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                Edit Content
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

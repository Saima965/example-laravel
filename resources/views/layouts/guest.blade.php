<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EventFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased">
        @include('layouts.public-navigation')

        <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(255,255,255,0.5),_transparent_35%),linear-gradient(180deg,#3ab0ff_0%,#1d9ef5_46%,#0e82d8_100%)] px-4 py-10 sm:px-6 lg:px-8">
            <div class="mx-auto flex w-full max-w-[1100px] overflow-hidden rounded-[1.8rem] bg-white/95 shadow-[0_30px_80px_-24px_rgba(13,79,149,0.45)] ring-1 ring-white/40">
                <aside class="hidden w-[46%] flex-col justify-center bg-[linear-gradient(180deg,#0d7fe8_0%,#0d73d8_42%,#0b5ec8_100%)] px-8 py-10 text-white lg:flex">
                    <div class="mb-10 flex items-center gap-3">
                        <a href="/" class="inline-flex items-center gap-3 text-white">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 shadow-inner">
                                <svg viewBox="0 0 24 24" class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </span>
                            <span class="text-2xl font-black tracking-tight">EventFlow</span>
                        </a>
                    </div>

                    <div class="max-w-sm pl-3">
                        <h1 class="text-5xl font-black leading-tight tracking-tight text-white">Discover events that matter.</h1>
                        <p class="mt-6 text-base font-medium text-blue-100/90">Explore community gatherings, workshops, and live experiences.</p>

                        <p class="mt-8 text-[15px] leading-7 text-blue-50/90">
                            Join a growing network of organizations and attendees. Browse upcoming events, register quickly, and create new opportunities for your community.
                        </p>
                    </div>
                </aside>

                <main class="flex w-full items-center justify-center bg-[#f7f9fb] p-5 sm:p-8 lg:w-[54%] lg:p-8">
                    <div class="w-full max-w-[430px] rounded-[1.3rem] bg-white p-5 shadow-[0_18px_35px_-26px_rgba(14,45,90,0.35)] ring-1 ring-slate-100 sm:p-6">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>

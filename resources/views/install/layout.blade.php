<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ trim($__env->yieldContent('title', config('app.name', 'CMS Portal'))) }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 font-sans text-gray-900">
        <div class="relative isolate min-h-screen overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-64 bg-gradient-to-r from-indigo-50 via-white to-cyan-50"></div>
            <div class="mx-auto flex min-h-screen w-full max-w-6xl items-center px-4 py-10 sm:px-6 lg:px-8">
                <div class="grid w-full gap-8 lg:grid-cols-[280px_minmax(0,1fr)]">
                    <aside class="rounded-3xl border border-gray-200/80 bg-white/90 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                            <x-application-logo class="h-12 w-12 fill-current text-gray-700" />
                            <div>
                                <div class="text-sm font-semibold uppercase tracking-[0.2em] text-gray-500">CMS Portal</div>
                                <div class="text-lg font-semibold text-gray-950">Installation</div>
                            </div>
                        </a>

                        <div class="mt-6 space-y-4 text-sm text-gray-600">
                            <p>This installer checks the server, writes configuration, prepares the database, and creates the first admin account.</p>
                            <div class="rounded-2xl bg-gray-50 p-4 text-xs leading-5 text-gray-500">
                                Keep this page private during setup and remove any custom deployment shortcuts before going live.
                            </div>
                        </div>
                    </aside>

                    <main class="rounded-3xl border border-gray-200/80 bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] sm:p-8">
                        @yield('content')
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>

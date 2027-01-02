<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'CMS') · beachCMS</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-sea-navy antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:p-3">
            Skip to content
        </a>
        <div @auth class="min-h-screen lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]" @endauth>
            @auth
                <aside class="sticky top-0 hidden h-screen flex-col bg-sea-navy text-sea-mist lg:flex">
                    <a href="{{ route('cms.dashboard') }}" class="flex items-center gap-3 border-b border-white/10 px-6 py-6 focus-visible:outline-2 focus-visible:outline-sea-mist">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-sea-mist text-sea-navy">
                            <x-cms.icon name="waves" class="size-6" />
                        </span>
                        <span>
                            <span class="block text-xl font-bold tracking-tight">beachCMS</span>
                            <span class="block text-xs text-sea-mist/75">Content workspace</span>
                        </span>
                    </a>
                    <div class="flex-1 px-4 py-7">
                        <x-cms.navigation />
                    </div>
                    <div class="border-t border-white/10 px-6 py-5 text-xs text-sea-mist/75">
                        CMS workspace
                    </div>
                </aside>
            @endauth
            <div class="min-w-0">
                @auth
                    <header class="border-b border-slate-200 bg-white">
                        <div class="flex min-h-16 items-center gap-3 px-4 sm:px-8">
                            <details class="relative lg:hidden">
                                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-sea-ocean [&::-webkit-details-marker]:hidden">
                                    <x-cms.icon name="menu" /> Menu
                                </summary>
                                <div class="absolute top-full left-0 z-20 mt-2 w-64 rounded-xl bg-sea-navy p-4 text-sea-mist shadow-xl">
                                    <p class="mb-4 px-3 text-lg font-bold">beachCMS</p>
                                    <x-cms.navigation />
                                </div>
                            </details>
                            <div class="hidden text-sm text-slate-600 sm:block">
                                Workspace <span aria-hidden="true" class="px-1 text-slate-400">/</span>
                                <span class="font-semibold text-sea-navy">@yield('title', 'CMS')</span>
                            </div>
                            <div class="ml-auto flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-full bg-sea-mist text-sm font-bold text-sea-navy" aria-hidden="true">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <div class="hidden max-w-40 sm:block">
                                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-600">{{ auth()->user()->role->name }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-ocean">
                                        <x-cms.icon name="logout" class="size-4" /> <span class="hidden sm:inline">Sign out</span>
                                        <span class="sr-only sm:hidden">Sign out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </header>
                @endauth
                <main id="main-content" class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:py-10">
                    @if (session('status'))
                        <div class="mb-6"><x-cms.alert>{{ session('status') }}</x-cms.alert></div>
                    @endif
                    @if ($errors->has('field'))
                        <div class="mb-6"><x-cms.alert>{{ $errors->first('field') }}</x-cms.alert></div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'CMS') · beachCMS</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-sea-navy antialiased">
        @auth
            <header class="bg-sea-navy text-sea-mist">
                <nav class="mx-auto flex max-w-5xl flex-wrap items-center gap-4 px-6 py-4" aria-label="CMS navigation">
                    <a class="font-bold focus-visible:outline-2 focus-visible:outline-offset-4" href="{{ route('cms.dashboard') }}">beachCMS</a>
                    <a class="focus-visible:outline-2 focus-visible:outline-offset-4" href="{{ route('cms.dashboard') }}">Dashboard</a>
                    @can('manage-users')
                        <a class="focus-visible:outline-2 focus-visible:outline-offset-4" href="{{ route('cms.users.index') }}">Users</a>
                    @endcan
                    <form class="ml-auto" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="cursor-pointer rounded border border-sea-blue px-3 py-1 focus-visible:outline-2 focus-visible:outline-offset-4" type="submit">Sign out</button>
                    </form>
                </nav>
            </header>
        @endauth
        <main class="mx-auto max-w-5xl px-6 py-10">
            @if (session('status'))
                <p role="status" class="mb-6 rounded bg-sea-mist p-4">{{ session('status') }}</p>
            @endif
            @yield('content')
        </main>
    </body>
</html>

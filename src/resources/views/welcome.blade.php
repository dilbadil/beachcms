<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-sea-navy font-sans text-sea-mist antialiased">
        <main class="mx-auto flex min-h-screen max-w-3xl flex-col justify-center px-6 py-16">
            <div class="rounded-2xl border border-sea-blue bg-sea-ocean p-8 sm:p-12">
                <p class="mb-3 text-sm font-semibold tracking-wide text-sea-mist">CMS FOUNDATION</p>
                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">{{ config('app.name') }}</h1>
                <p class="mt-4 max-w-lg text-base leading-7">
                    The Laravel development environment is ready for CMS development.
                </p>
            </div>
        </main>
    </body>
</html>

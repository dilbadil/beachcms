@extends('layouts.cms')

@section('title', 'Sign in')

@section('content')
    <div class="mx-auto mt-[8vh] max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 flex size-12 items-center justify-center rounded-xl bg-sea-navy text-sea-mist">
            <x-cms.icon name="waves" class="size-7" />
        </div>
        <p class="text-sm font-semibold text-sea-ocean">beachCMS</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight">Sign in</h1>
        <p class="mt-2 mb-6 text-sm text-slate-600">Access your content workspace.</p>
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <x-cms.input name="email" label="Email" type="email" autocomplete="username" required autofocus />
            <x-cms.input name="password" label="Password" type="password" autocomplete="current-password" required />
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remember" value="1" class="accent-sea-ocean"> Remember me
            </label>
            <x-cms.button type="submit" class="w-full">Sign in</x-cms.button>
        </form>
    </div>
@endsection

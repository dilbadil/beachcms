@extends('layouts.cms')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold tracking-widest text-sea-ocean uppercase">Workspace overview</p>
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Dashboard</h1>
        <p class="mt-2 text-slate-600">Welcome, {{ auth()->user()->name }}. Here is your CMS workspace.</p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="access-heading">
            <div class="mb-4 flex size-11 items-center justify-center rounded-lg bg-sea-mist text-sea-navy">
                <x-cms.icon name="shield" class="size-6" />
            </div>
            <h2 id="access-heading" class="text-lg font-bold">Access level</h2>
            <p class="mt-1 text-sm text-slate-600">Your current role in beachCMS.</p>
            <p class="mt-4 inline-block rounded-full bg-sea-mist px-3 py-1 text-sm font-semibold">{{ auth()->user()->role->name }}</p>
        </section>
        @can('manage-users')
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="users-heading">
                <div class="mb-4 flex size-11 items-center justify-center rounded-lg bg-sea-ocean text-white">
                    <x-cms.icon name="users" class="size-6" />
                </div>
                <h2 id="users-heading" class="text-lg font-bold">User accounts</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $userCount }} registered {{ $userCount === 1 ? 'user' : 'users' }}.</p>
                <x-cms.button :href="route('cms.users.index')" class="mt-4">Manage users</x-cms.button>
            </section>
        @else
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="content-heading">
                <div class="mb-4 flex size-11 items-center justify-center rounded-lg bg-sea-ocean text-white">
                    <x-cms.icon name="document" class="size-6" />
                </div>
                <h2 id="content-heading" class="text-lg font-bold">Content workspace</h2>
                <p class="mt-1 text-sm text-slate-600">Module content tools will appear here when available to your account.</p>
            </section>
        @endcan
    </div>
@endsection

@extends('layouts.cms')

@section('title', $user->exists ? 'Edit user' : 'Create user')

@section('content')
    <div class="max-w-xl">
        <p class="mb-2 text-xs font-semibold tracking-widest text-sea-ocean uppercase">Administration</p>
        <h1 class="mb-6 text-3xl font-bold tracking-tight">{{ $user->exists ? 'Edit user' : 'Create user' }}</h1>
        <form method="POST" action="{{ $user->exists ? route('cms.users.update', $user) : route('cms.users.store') }}"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($user->exists) @method('PUT') @endif
            <x-cms.input name="name" label="Name" :value="$user->name" required />
            <x-cms.input name="email" label="Email" type="email" :value="$user->email" required />
            <x-cms.select name="role" label="Role" :options="collect($roles)->mapWithKeys(fn ($role) => [$role->value => $role->name])->all()" :value="$user->role?->value ?? 'editor'" />
            <x-cms.input name="password" label="Password" type="password" autocomplete="new-password"
                :hint="$user->exists ? 'Leave blank to keep the current password.' : 'Use at least 12 characters.'" :required="! $user->exists" />
            <x-cms.input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            <div class="flex flex-wrap gap-3">
                <x-cms.button type="submit">Save user</x-cms.button>
                <x-cms.button :href="route('cms.users.index')" variant="secondary">Cancel</x-cms.button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.cms')

@section('title', $user->exists ? 'Edit user' : 'Create user')

@section('content')
    <div class="max-w-xl">
        <h1 class="mb-6 text-3xl font-bold">{{ $user->exists ? 'Edit user' : 'Create user' }}</h1>
        <form method="POST" action="{{ $user->exists ? route('cms.users.update', $user) : route('cms.users.store') }}"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
            @csrf
            @if ($user->exists) @method('PUT') @endif
            @foreach (['name' => 'Name', 'email' => 'Email'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="mb-1 block font-medium">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}"
                        value="{{ old($field, $user->{$field}) }}" required
                        class="w-full rounded border border-slate-400 px-3 py-2 focus:outline-2 focus:outline-sea-ocean">
                    @error($field) <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            @endforeach
            <div>
                <label for="role" class="mb-1 block font-medium">Role</label>
                <select id="role" name="role" class="w-full rounded border border-slate-400 px-3 py-2">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $user->role?->value ?? 'editor') === $role->value)>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block font-medium">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" @required(! $user->exists)
                    class="w-full rounded border border-slate-400 px-3 py-2">
                <p class="mt-1 text-sm">{{ $user->exists ? 'Leave blank to keep the current password.' : 'Use at least 12 characters.' }}</p>
                @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block font-medium">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                    class="w-full rounded border border-slate-400 px-3 py-2">
            </div>
            <div class="flex gap-4">
                <button type="submit" class="cursor-pointer rounded bg-sea-ocean px-4 py-2 font-semibold text-white">Save user</button>
                <a href="{{ route('cms.users.index') }}" class="self-center text-sea-ocean underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection

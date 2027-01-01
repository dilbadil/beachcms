@extends('layouts.cms')

@section('title', 'Users')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="mb-2 text-xs font-semibold tracking-widest text-sea-ocean uppercase">Administration</p>
            <h1 class="text-3xl font-bold tracking-tight">Users</h1>
            <p class="mt-1 text-sm text-slate-600">Manage CMS accounts and roles.</p>
        </div>
        <x-cms.button :href="route('cms.users.create')">Create user</x-cms.button>
    </div>
    <x-cms.table :headers="['Name', 'Email', 'Role', 'Action']">
        @forelse ($users as $user)
            <tr>
                <td class="px-5 py-4 font-semibold">{{ $user->name }}</td>
                <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                <td class="px-5 py-4"><span class="rounded-full bg-sea-mist px-3 py-1 text-xs font-semibold">{{ $user->role->name }}</span></td>
                <td class="px-5 py-4"><a class="font-semibold text-sea-ocean underline focus-visible:outline-2" href="{{ route('cms.users.edit', $user) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-600">No users found.</td></tr>
        @endforelse
    </x-cms.table>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection

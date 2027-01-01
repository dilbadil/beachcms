@extends('layouts.cms')

@section('title', 'Users')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Users</h1>
        <a href="{{ route('cms.users.create') }}" class="rounded bg-sea-ocean px-4 py-2 font-semibold text-white">Create user</a>
    </div>
    <div class="overflow-x-auto rounded border border-slate-200 bg-white">
        <table class="w-full text-left">
            <thead class="bg-sea-mist">
                <tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="p-3">Action</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t border-slate-200">
                        <td class="p-3">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">{{ ucfirst($user->role->value) }}</td>
                        <td class="p-3"><a class="font-semibold text-sea-ocean underline" href="{{ route('cms.users.edit', $user) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-3">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection

@extends('layouts.cms')

@section('title', 'Modules')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="mb-2 text-xs font-semibold tracking-widest text-sea-ocean uppercase">Workspace</p>
            <h1 class="text-3xl font-bold tracking-tight">Modules</h1>
            <p class="mt-1 text-sm text-slate-600">Manage your content types and their configuration.</p>
        </div>
        @can('create', \App\Models\Module::class)
            <x-cms.button :href="route('cms.modules.create')">Create module</x-cms.button>
        @endcan
    </div>
    <x-cms.table :headers="['Module', 'Public path', 'Action']">
        @forelse ($modules as $module)
            <tr>
                <td class="px-5 py-4 font-semibold">{{ $module->name }}</td>
                <td class="px-5 py-4 text-slate-600">{{ $module->publicRoute?->path ?? 'Not configured' }}</td>
                <td class="px-5 py-4">
                    <a class="font-semibold text-sea-ocean underline focus-visible:outline-2" href="{{ route('cms.modules.show', $module) }}">View</a>
                    @can('update', $module)
                        <a class="ml-3 font-semibold text-sea-ocean underline focus-visible:outline-2" href="{{ route('cms.modules.edit', $module) }}">Edit</a>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="px-5 py-10 text-center text-slate-600">No modules available.</td></tr>
        @endforelse
    </x-cms.table>
    <div class="mt-6">{{ $modules->links() }}</div>
@endsection
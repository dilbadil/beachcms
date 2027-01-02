@extends('layouts.cms')

@section('title', $module->name)

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="mb-2 text-xs font-semibold tracking-widest text-sea-ocean uppercase">Module</p>
            <h1 class="text-3xl font-bold tracking-tight">{{ $module->name }}</h1>
            <p class="mt-2 text-slate-600">{{ $module->description }}</p>
            <p class="mt-2 text-sm text-slate-600">Public path: {{ $module->publicRoute?->path ?? 'Not configured' }}</p>
        </div>
        @can('update', $module)
            <x-cms.button :href="route('cms.modules.edit', $module)">Edit module</x-cms.button>
        @endcan
    </div>
    <h2 class="mb-4 text-xl font-bold">Custom fields</h2>
    <x-cms.table :headers="['Field', 'Type', 'Required']">
        @forelse ($module->fields as $field)
            <tr>
                <td class="px-5 py-4">{{ $field->label }}</td>
                <td class="px-5 py-4">{{ $field->type }}</td>
                <td class="px-5 py-4">{{ $field->is_required ? 'Yes' : 'No' }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="px-5 py-10 text-center text-slate-600">No custom fields yet.</td></tr>
        @endforelse
    </x-cms.table>
    <div class="mt-6"><x-cms.button :href="route('cms.modules.index')" variant="secondary">Back to modules</x-cms.button></div>
@endsection
@extends('layouts.cms')

@section('title', $module->exists ? 'Edit module' : 'Create module')

@section('content')
    @php
        $defaultEditors = $module->exists ? $module->editors->pluck('id')->all() : [];
        $selectedEditors = array_map('intval', (array) old('editor_ids', old('editors_present') ? [] : $defaultEditors));
    @endphp
    <div class="max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold tracking-tight">{{ $module->exists ? 'Edit module' : 'Create module' }}</h1>
        <form method="POST" action="{{ $module->exists ? route('cms.modules.update', $module) : route('cms.modules.store') }}"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($module->exists) @method('PUT') @endif
            <x-cms.input name="name" label="Module name" :value="$module->name" required />
            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 p-3 focus:outline-2 focus:outline-sea-ocean">{{ old('description', $module->description) }}</textarea>
                <x-cms.field-error name="description" />
            </div>
            <x-cms.input name="path" label="Public path" :value="$module->publicRoute?->path" hint="Use a root path such as /teachers." required />
            <fieldset>
                <legend class="mb-2 text-sm font-semibold">Assigned Editors</legend>
                <input type="hidden" name="editors_present" value="1">
                @forelse ($editors as $editor)
                    <label class="mb-2 flex items-center gap-2 text-sm">
                        <input type="checkbox" name="editor_ids[]" value="{{ $editor->id }}" class="accent-sea-ocean"
                            @checked(in_array($editor->id, $selectedEditors, true))>
                        {{ $editor->name }} ({{ $editor->email }})
                    </label>
                @empty
                    <p class="text-sm text-slate-600">No Editor accounts available.</p>
                @endforelse
                <x-cms.field-error name="editor_ids" />
                @foreach ($errors->get('editor_ids.*') as $messages)
                    <p class="text-sm text-red-700">{{ $messages[0] }}</p>
                @endforeach
            </fieldset>
            <div class="flex flex-wrap gap-3">
                <x-cms.button type="submit">Save module</x-cms.button>
                <x-cms.button :href="route('cms.modules.index')" variant="secondary">Back to modules</x-cms.button>
            </div>
        </form>
        @if ($module->exists)
            <div class="mt-8 mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold">Custom fields</h2>
                <x-cms.button :href="route('cms.modules.fields.create', $module)">Add field</x-cms.button>
            </div>
            <x-cms.table :headers="['Field', 'Type', 'Actions']">
                @forelse ($module->fields as $field)
                    <tr>
                        <td class="px-5 py-4">{{ $field->label }} <span class="text-sm text-slate-600">({{ $field->key }})</span></td>
                        <td class="px-5 py-4">{{ $field->type }}</td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-3">
                                <a class="font-semibold text-sea-ocean underline" href="{{ route('cms.modules.fields.edit', [$module, $field]) }}">Edit</a>
                                <form method="POST" action="{{ route('cms.modules.fields.destroy', [$module, $field]) }}" onsubmit="return confirm('Delete this field?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer font-semibold text-red-700 underline" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-10 text-center text-slate-600">No custom fields yet.</td></tr>
                @endforelse
            </x-cms.table>
        @endif
    </div>
@endsection

@extends('layouts.cms')

@section('title', $field->exists ? 'Edit field' : 'Add field')

@section('content')
    <div class="max-w-xl">
        <h1 class="mb-2 text-3xl font-bold tracking-tight">{{ $field->exists ? 'Edit field' : 'Add field' }}</h1>
        <p class="mb-6 text-sm text-slate-600">{{ $module->name }}</p>
        <form method="POST" action="{{ $field->exists ? route('cms.modules.fields.update', [$module, $field]) : route('cms.modules.fields.store', $module) }}"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($field->exists) @method('PUT') @endif
            <x-cms.input name="label" label="Label" :value="$field->label" required />
            <x-cms.input name="key" label="Field key" :value="$field->key" :hint="$field->exists ? 'The key cannot be changed.' : 'Lowercase letters, digits and underscores. Start with a letter.'" :readonly="$field->exists" required />
            <x-cms.select name="type" label="Type" :options="['text' => 'Text', 'textarea' => 'Textarea', 'image' => 'Image', 'select' => 'Select']" :value="$field->type ?? 'text'" />
            <div>
                <label for="options_text" class="mb-1.5 block text-sm font-semibold">Select options</label>
                <textarea id="options_text" name="options_text" rows="4" aria-describedby="options-hint" class="w-full rounded-lg border border-slate-300 p-3 focus:outline-2 focus:outline-sea-ocean">{{ old('options_text', collect($field->options)->map(fn ($option) => $option['value'].'|'.$option['label'])->implode("\n")) }}</textarea>
                <p id="options-hint" class="mt-1 text-sm text-slate-600">For select fields, enter one value|Label pair per line.</p>
                <x-cms.field-error name="options_text" />
            </div>
            <x-cms.input name="max_length" label="Maximum length" type="number" :value="$field->validation_rules['max_length'] ?? null" hint="Optional for text and textarea." min="1" max="65535" />
            <x-cms.input name="sort_order" label="Sort order" type="number" :value="$field->sort_order ?? 0" min="0" max="10000" required />
            <input type="hidden" name="is_required" value="0">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_required" value="1" class="accent-sea-ocean" @checked(old('is_required', $field->is_required))>
                Required
            </label>
            <x-cms.field-error name="type" />
            <div class="flex flex-wrap gap-3">
                <x-cms.button type="submit">Save field</x-cms.button>
                <x-cms.button :href="route('cms.modules.edit', $module)" variant="secondary">Cancel</x-cms.button>
            </div>
        </form>
    </div>
@endsection
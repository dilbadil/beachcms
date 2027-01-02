<?php

namespace App\Http\Controllers;

use App\Models\FieldDefinition;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FieldDefinitionController extends Controller
{
    public function create(Module $module): View
    {
        Gate::authorize('update', $module);

        return view('modules.field-form', ['module' => $module, 'field' => new FieldDefinition]);
    }

    public function edit(Module $module, FieldDefinition $field): View
    {
        Gate::authorize('update', $module);
        abort_unless($field->module_id === $module->id, 404);

        return view('modules.field-form', compact('module', 'field'));
    }

    public function store(Request $request, Module $module): RedirectResponse
    {
        Gate::authorize('update', $module);
        $attributes = $this->validateField($request, $module);
        $module->fields()->create($attributes);

        return redirect()->route('cms.modules.edit', $module)->with('status', 'Field added.');
    }

    public function update(Request $request, Module $module, FieldDefinition $field): RedirectResponse
    {
        Gate::authorize('update', $module);
        abort_unless($field->module_id === $module->id, 404);
        $attributes = $this->validateField($request, $module, $field);

        DB::transaction(function () use ($field, $attributes): void {
            $lockedField = FieldDefinition::query()->lockForUpdate()->findOrFail($field->id);
            $structuralChanges = collect(['type', 'is_required', 'options', 'validation_rules'])
                ->contains(fn (string $key): bool => $lockedField->getAttribute($key) !== $attributes[$key]);

            if ($structuralChanges && $this->hasValues($lockedField)) {
                throw ValidationException::withMessages(['type' => 'This field has stored values. Resolve them before changing its configuration.']);
            }

            $lockedField->update($attributes);
        }, 3);

        return redirect()->route('cms.modules.edit', $module)->with('status', 'Field updated.');
    }

    public function destroy(Module $module, FieldDefinition $field): RedirectResponse
    {
        Gate::authorize('update', $module);
        abort_unless($field->module_id === $module->id, 404);

        DB::transaction(function () use ($field): void {
            $lockedField = FieldDefinition::query()->lockForUpdate()->findOrFail($field->id);
            if ($this->hasValues($lockedField)) {
                throw ValidationException::withMessages(['field' => 'This field has stored values and cannot be deleted.']);
            }
            $lockedField->delete();
        }, 3);

        return redirect()->route('cms.modules.edit', $module)->with('status', 'Field deleted.');
    }

    private function hasValues(FieldDefinition $field): bool
    {
        return Schema::hasTable('field_values')
            && DB::table('field_values')->where('field_definition_id', $field->id)->exists();
    }

    /** @return array<string, mixed> */
    private function validateField(Request $request, Module $module, ?FieldDefinition $field = null): array
    {
        $keyRule = Rule::unique('field_definitions', 'key')->where('module_id', $module->id);
        if ($field) {
            $keyRule = Rule::in([$field->key]);
        }

        $data = $request->validate([
            'key' => ['required', 'string', 'max:100', 'regex:/^[a-z][a-z0-9_]*$/', $keyRule],
            'label' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['text', 'textarea', 'image', 'select'])],
            'is_required' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'options_text' => ['nullable', 'string', 'max:10000'],
            'max_length' => ['nullable', 'integer', 'min:1', 'max:65535'],
        ]);

        $options = null;
        if ($data['type'] === 'select') {
            $options = [];
            $seen = [];
            foreach (preg_split('/\R/', trim($data['options_text'] ?? '')) as $line) {
                $parts = array_map('trim', explode('|', $line, 2));
                if (count($parts) !== 2 || ! preg_match('/^[a-z][a-z0-9_]*$/', $parts[0])
                    || $parts[1] === '' || mb_strlen($parts[0]) > 100 || mb_strlen($parts[1]) > 255 || isset($seen[$parts[0]])) {
                    throw ValidationException::withMessages(['options_text' => 'Enter unique value|Label pairs, one per line.']);
                }
                $seen[$parts[0]] = true;
                $options[] = ['value' => $parts[0], 'label' => $parts[1]];
            }
        }

        return [
            'key' => $data['key'],
            'label' => $data['label'],
            'type' => $data['type'],
            'is_required' => (bool) ($data['is_required'] ?? false),
            'sort_order' => (int) $data['sort_order'],
            'options' => $options,
            'validation_rules' => in_array($data['type'], ['text', 'textarea'], true) && isset($data['max_length'])
                ? ['max_length' => (int) $data['max_length']] : null,
        ];
    }
}

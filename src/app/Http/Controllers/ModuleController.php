<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Module::class);
        $query = Module::query()->with('publicRoute')->orderBy('name');

        if ($request->user()->role === UserRole::Editor) {
            $query->whereHas('editors', fn ($editors) => $editors->whereKey($request->user()->id));
        }

        return view('modules.index', ['modules' => $query->paginate(20)]);
    }

    public function create(): View
    {
        Gate::authorize('create', Module::class);

        return view('modules.form', [
            'module' => new Module,
            'editors' => User::where('role', UserRole::Editor->value)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Module::class);
        $attributes = $this->validateModule($request);

        $module = DB::transaction(function () use ($request, $attributes): Module {
            $module = Module::create([
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);
            $module->publicRoute()->create(['path' => $attributes['path']]);
            $module->editors()->sync($attributes['editor_ids'] ?? []);

            return $module;
        }, 3);

        return redirect()->route('cms.modules.edit', $module)->with('status', 'Module created. Configure its fields below.');
    }

    public function show(Module $module): View
    {
        Gate::authorize('view', $module);

        return view('modules.show', ['module' => $module->load(['fields', 'publicRoute'])]);
    }

    public function edit(Module $module): View
    {
        Gate::authorize('update', $module);

        return view('modules.form', [
            'module' => $module->load(['fields', 'editors', 'publicRoute']),
            'editors' => User::where('role', UserRole::Editor->value)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Module $module): RedirectResponse
    {
        Gate::authorize('update', $module);
        $attributes = $this->validateModule($request, $module);

        DB::transaction(function () use ($request, $module, $attributes): void {
            $lockedModule = Module::query()->lockForUpdate()->findOrFail($module->id);
            $lockedModule->update([
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
                'updated_by' => $request->user()->id,
            ]);
            $lockedModule->publicRoute()->updateOrCreate([], ['path' => $attributes['path']]);
            $lockedModule->editors()->sync($attributes['editor_ids'] ?? []);
        }, 3);

        return redirect()->route('cms.modules.edit', $module)->with('status', 'Module updated.');
    }

    /** @return array<string, mixed> */
    private function validateModule(Request $request, ?Module $module = null): array
    {
        if (is_string($request->input('path'))) {
            $path = mb_strtolower(trim($request->input('path')));
            $request->merge(['path' => str_starts_with($path, '/') ? $path : '/'.$path]);
        }

        $uniquePath = Rule::unique('public_routes', 'path');
        if ($module?->publicRoute) {
            $uniquePath->ignore($module->publicRoute->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'path' => ['required', 'string', 'max:191', 'regex:/^\/[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::notIn(['/cms', '/build', '/storage', '/up', '/vendor']), $uniquePath],
            'editor_ids' => ['sometimes', 'array'],
            'editor_ids.*' => ['integer', 'distinct', Rule::exists('users', 'id')->where('role', UserRole::Editor->value)],
        ]);
    }
}

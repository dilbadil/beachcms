<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::query()->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User, 'roles' => UserRole::cases()]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validatedUser($request));

        return redirect()->route('cms.users.index')->with('status', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('users.form', ['user' => $user, 'roles' => UserRole::cases()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $attributes = $this->validatedUser($request, $user);

        DB::transaction(function () use ($user, $attributes): void {
            $admins = User::query()->where('role', UserRole::Admin->value)->lockForUpdate()->get(['id']);
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($lockedUser->role === UserRole::Admin && $attributes['role'] !== UserRole::Admin->value && $admins->count() <= 1) {
                throw ValidationException::withMessages(['role' => 'At least one Admin must remain.']);
            }

            $lockedUser->update($attributes);
            if ($lockedUser->role !== UserRole::Editor) {
                DB::table('module_user')->where('user_id', $lockedUser->id)->delete();
            }
        }, 3);

        return redirect()->route('cms.users.index')->with('status', 'User updated.');
    }

    /** @return array<string, mixed> */
    private function validatedUser(Request $request, ?User $user = null): array
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }
        $emailRule = Rule::unique('users', 'email');

        if ($user !== null) {
            $emailRule->ignore($user);
        }

        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:12', 'confirmed'],
        ]);

        if (empty($attributes['password'])) {
            unset($attributes['password']);
        }

        return $attributes;
    }
}

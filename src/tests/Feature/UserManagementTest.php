<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editors_cannot_access_or_modify_users(): void
    {
        $editor = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($editor)->get(route('cms.users.index'))->assertForbidden();
        $this->get(route('cms.users.create'))->assertForbidden();
        $this->get(route('cms.users.edit', $admin))->assertForbidden();
        $this->put(route('cms.users.update', $admin), ['role' => 'editor'])->assertForbidden();
        $this->post(route('cms.users.store'), [])->assertForbidden();
    }

    public function test_admin_can_create_and_update_a_user(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('cms.users.index'))->assertOk();
        $this->get(route('cms.users.create'))->assertOk();

        $this->post(route('cms.users.store'), [
            'name' => 'New Editor', 'email' => 'EDITOR@example.com', 'role' => 'editor',
            'password' => 'a-secure-password', 'password_confirmation' => 'a-secure-password',
        ])->assertRedirect(route('cms.users.index'));

        $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
        $this->assertSame(UserRole::Editor, $editor->role);
        $this->assertTrue(Hash::check('a-secure-password', $editor->password));
        $this->get(route('cms.users.edit', $editor))->assertOk();
        $this->put(route('cms.users.update', $editor), [
            'name' => 'Updated Editor', 'email' => $editor->email, 'role' => 'editor',
        ])->assertRedirect(route('cms.users.index'));
        $this->assertSame('Updated Editor', $editor->fresh()->name);
        $this->assertTrue(Hash::check('a-secure-password', $editor->fresh()->password));
    }

    public function test_last_admin_cannot_be_demoted(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('cms.users.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'editor',
        ])->assertSessionHasErrors('role');

        $this->assertSame(UserRole::Admin, $admin->fresh()->role);
    }

    public function test_invalid_roles_and_duplicate_emails_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('cms.users.store'), [
            'name' => 'Invalid', 'email' => $admin->email, 'role' => 'owner',
            'password' => 'a-secure-password', 'password_confirmation' => 'a-secure-password',
        ])->assertSessionHasErrors(['email', 'role']);
    }
}

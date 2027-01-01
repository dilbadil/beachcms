<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_admin_is_created_with_a_hashed_password(): void
    {
        $this->artisan('beachcms:admin', ['email' => 'admin@example.com', '--name' => 'Admin'])
            ->expectsQuestion('Password (at least 12 characters)', 'a-secure-password')
            ->expectsQuestion('Confirm password', 'a-secure-password')
            ->expectsOutput('Initial Admin created.')
            ->assertSuccessful();

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue(Hash::check('a-secure-password', $admin->password));
    }

    public function test_initial_admin_command_refuses_when_an_admin_exists(): void
    {
        User::factory()->admin()->create();

        $this->artisan('beachcms:admin', ['email' => 'other@example.com', '--name' => 'Other'])
            ->expectsOutput('An Admin already exists. Use user management to create another.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
    }
}

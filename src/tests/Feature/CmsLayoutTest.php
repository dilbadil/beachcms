<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_workspace_navigation_and_account_summary(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('cms.dashboard'))
            ->assertOk()
            ->assertSee('Workspace overview')
            ->assertSee('1 registered user.')
            ->assertSee('Manage users')
            ->assertSee('aria-current="page"', false)
            ->assertSee('lg:grid-cols-[16rem_minmax(0,1fr)]', false)
            ->assertSee('<details', false);

        $this->get(route('cms.users.index'))
            ->assertOk()
            ->assertSee('Create user')
            ->assertSee('scope="col"', false);
    }

    public function test_editor_dashboard_hides_admin_navigation_and_actions(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)->get(route('cms.dashboard'))
            ->assertOk()
            ->assertSee('Content workspace')
            ->assertSee('Editor')
            ->assertDontSee('Manage users')
            ->assertDontSee(route('cms.users.index'));
    }

    public function test_login_form_links_validation_errors_to_fields(): void
    {
        $this->followingRedirects()->from(route('login'))
            ->post(route('login'), ['email' => 'invalid', 'password' => 'incorrect'])
            ->assertOk()
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="email-error"', false)
            ->assertSee('id="email-error"', false);
    }
}

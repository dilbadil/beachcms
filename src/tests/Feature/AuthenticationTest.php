<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_sign_in(): void
    {
        $this->get('/cms')->assertRedirect(route('login'));
        $this->get('/cms/users')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
    }

    public function test_users_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->admin()->create();

        $this->post(route('login'), ['email' => strtoupper($user->email), 'password' => 'password'])
            ->assertRedirect(route('cms.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('cms.dashboard'))->assertOk();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))->post(route('login'), ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sign_in_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), ['email' => 'missing@example.com', 'password' => 'incorrect']);
        }

        $this->post(route('login'), ['email' => 'missing@example.com', 'password' => 'incorrect'])
            ->assertStatus(429);
    }
}

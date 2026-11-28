<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_can_open_the_login(): void
    {
        $this->get(route('login'))->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Auth/Login')
            ->where('auth.user', null));
    }

    public function test_guests_cannot_open_the_administration(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_users_can_log_in_and_open_the_administration(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password', 'remember' => true])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Dashboard')
            ->where('auth.user.id', $user->id)
            ->missing('auth.user.password')
            ->missing('auth.user.remember_token'));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))->post(route('login'), ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_requires_valid_fields(): void
    {
        $this->post(route('login'), ['email' => 'invalid', 'remember' => 'invalid'])
            ->assertSessionHasErrors(['email', 'password', 'remember']);
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), ['email' => 'missing@example.com', 'password' => 'incorrect']);
        }

        $this->post(route('login'), ['email' => 'missing@example.com', 'password' => 'incorrect'])->assertTooManyRequests();
    }

    public function test_authenticated_users_skip_the_login(): void
    {
        $this->actingAs(User::factory()->create())->get(route('login'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_can_log_out_and_lose_access(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect(route('landing'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_the_landing_keeps_its_carousel_and_links_to_login(): void
    {
        $this->get(route('landing'))->assertOk()->assertSee(route('login'))
            ->assertSee('id="equipo-carrusel"', false);
        $this->get('/register')->assertNotFound();
    }
}

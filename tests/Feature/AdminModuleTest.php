<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_cannot_access_module_pages(): void
    {
        foreach (array_keys(config('admin_modules')) as $slug) {
            $this->get(route('admin.modules.show', ['module' => $slug]))
                ->assertRedirect(route('login'));
        }
    }

    public function test_all_modules_open_their_own_placeholder_page(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (config('admin_modules') as $slug => $module) {
            $this->get(route('admin.modules.show', ['module' => $slug]))
                ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Module')
                ->where('module.slug', $slug)
                ->where('module.title', $module['title'])
                ->has('adminModules', 10));
        }
    }

    public function test_dashboard_shares_module_navigation(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->has('adminModules', 10)
            ->where('adminModules.0.slug', 'pacientes')
            ->where('adminModules.0.url', route('admin.modules.show', ['module' => 'pacientes'])));
    }

    public function test_unknown_modules_are_not_found(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.modules.show', ['module' => 'desconocido']))
            ->assertNotFound();
    }
}

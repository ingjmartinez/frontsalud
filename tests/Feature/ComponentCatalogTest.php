<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ComponentCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_cannot_browse_components(): void
    {
        $this->get(route('admin.components.index'))->assertRedirect(route('login'));
        $this->get(route('admin.components.show', ['category' => 'forms', 'page' => 'elements']))->assertRedirect(route('login'));
    }

    public function test_the_catalog_lists_all_component_groups(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.components.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Components')
            ->has('componentCatalog', 8)
            ->has('componentCatalog.0.pages', 24)
            ->has('componentCatalog.2.pages', 12)
            ->has('componentCatalog.3.pages', 2));
    }

    public function test_all_registered_examples_are_accessible_to_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (config('velzon') as $category => $group) {
            foreach ($group['pages'] as $slug => $entry) {
                $this->get(route('admin.components.show', ['category' => $category, 'page' => $slug]))
                    ->assertOk()->assertInertia(fn (Assert $page) => $page->component($entry['component']));
            }
        }
    }

    public function test_unknown_components_and_paths_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([['missing', 'buttons'], ['forms', 'missing'], ['forms', 'Auth/Login'], ['charts', 'apex/missing']] as [$category, $page]) {
            $this->get(route('admin.components.show', compact('category', 'page')))->assertNotFound();
        }
    }

    public function test_google_maps_uses_the_projects_configured_key(): void
    {
        config(['services.google_maps.key' => 'test-project-key']);

        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
            ->where('googleMapsKey', null)->has('componentCatalog', 0));
        $this->actingAs(User::factory()->create())
            ->get(route('admin.components.show', ['category' => 'maps', 'page' => 'google']))
            ->assertInertia(fn (Assert $page) => $page->where('googleMapsKey', 'test-project-key'));
    }
}

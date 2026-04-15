<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_can_see_dashboard(): void
    {
        $this->actingAsReader();

        $this->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('kpis')
            ->assertViewHas('recentActivity')
            ->assertViewHas('recentLayers')
            ->assertViewHas('activeProjects');
    }

    public function test_kpis_are_present_in_view(): void
    {
        $this->actingAsReader();

        $response = $this->get('/dashboard');

        $kpis = $response->viewData('kpis');
        $this->assertArrayHasKey('layers', $kpis);
        $this->assertArrayHasKey('datasets', $kpis);
        $this->assertArrayHasKey('docs', $kpis);
        $this->assertArrayHasKey('users', $kpis);
        $this->assertArrayHasKey('pending', $kpis);
    }

    public function test_dashboard_shows_zero_kpis_on_empty_database(): void
    {
        $this->actingAsReader();

        $response = $this->get('/dashboard');
        $kpis = $response->viewData('kpis');

        $this->assertEquals(0, $kpis['layers']);
        $this->assertEquals(0, $kpis['datasets']);
        $this->assertEquals(0, $kpis['docs']);
        $this->assertEquals(0, $kpis['pending']);
    }

    public function test_home_redirects_authenticated_user_to_dashboard(): void
    {
        $this->actingAsReader();

        $this->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_home_redirects_guest_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }
}

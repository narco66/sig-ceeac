<?php

namespace Tests\Feature\Admin;

use App\Models\OgcService;
use App\Models\SigLayer;
use App\Services\GeoServerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class GeoServerManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    public function test_admin_geoserver_index_marks_layer_as_published_from_local_flag(): void
    {
        $this->actingAsAdmin();

        $layer = SigLayer::factory()->published()->withGeoServer()->create([
            'on_geoserver' => true,
        ]);

        $service = Mockery::mock(GeoServerService::class);
        $service->shouldReceive('isAvailable')->once()->andReturn(true);
        $service->shouldReceive('getVersion')->once()->andReturn('2.27.0');
        $service->shouldReceive('getLayers')->once()->andReturn([]);
        $service->shouldReceive('getWmsCapabilitiesUrl')->once()->andReturn('http://example.test/wms');
        $service->shouldReceive('getWfsCapabilitiesUrl')->once()->andReturn('http://example.test/wfs');
        $this->app->instance(GeoServerService::class, $service);

        $response = $this->get(route('admin.geoserver.index'));

        $response->assertOk()->assertViewIs('admin.geoserver.index');
        $layers = $response->viewData('layers');

        $this->assertCount(1, $layers);
        $this->assertTrue($layers->first()->is_on_geoserver);
    }

    public function test_admin_geoserver_index_marks_layer_as_published_from_active_wms_service(): void
    {
        $this->actingAsAdmin();

        $layer = SigLayer::factory()->published()->withGeoServer()->create([
            'on_geoserver' => false,
        ]);

        OgcService::create([
            'sig_layer_id' => $layer->id,
            'service_type' => 'WMS',
            'service_url' => 'http://example.test/geoserver/wms',
            'layer_name' => 'sig_ceeac:' . $layer->geoserver_layer,
            'is_active' => true,
            'published_at' => now(),
            'last_sync_at' => now(),
        ]);

        $service = Mockery::mock(GeoServerService::class);
        $service->shouldReceive('isAvailable')->once()->andReturn(true);
        $service->shouldReceive('getVersion')->once()->andReturn('2.27.0');
        $service->shouldReceive('getLayers')->once()->andReturn([]);
        $service->shouldReceive('getWmsCapabilitiesUrl')->once()->andReturn('http://example.test/wms');
        $service->shouldReceive('getWfsCapabilitiesUrl')->once()->andReturn('http://example.test/wfs');
        $this->app->instance(GeoServerService::class, $service);

        $response = $this->get(route('admin.geoserver.index'));

        $response->assertOk()->assertViewIs('admin.geoserver.index');
        $layers = $response->viewData('layers');

        $this->assertCount(1, $layers);
        $this->assertTrue($layers->first()->is_on_geoserver);
    }

    public function test_publish_all_stores_failure_details_in_session(): void
    {
        $this->actingAsAdmin();

        $layer = SigLayer::factory()->published()->withGeoServer()->create([
            'name' => 'Routes CEEAC',
        ]);

        $service = Mockery::mock(GeoServerService::class);
        $service->shouldReceive('publishLayer')
            ->once()
            ->withArgs(fn (SigLayer $arg) => $arg->is($layer))
            ->andReturn([
                'success' => false,
                'message' => 'Feature type introuvable dans le datastore.',
            ]);
        $this->app->instance(GeoServerService::class, $service);

        $this->post(route('admin.geoserver.publish-all'))
            ->assertRedirect(route('admin.geoserver.index'))
            ->assertSessionHas('warning')
            ->assertSessionHas('geoserver_publish_failures', [
                [
                    'layer' => 'Routes CEEAC',
                    'message' => 'Feature type introuvable dans le datastore.',
                ],
            ]);
    }
}

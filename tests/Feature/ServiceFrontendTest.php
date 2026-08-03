<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_service_detail_page_by_slug()
    {
        $this->seed(\Database\Seeders\ServiceSeeder::class);

        $service = Service::where('slug', 'kitchen-set')->firstOrFail();

        $response = $this->get(route('services.show', $service->slug));

        $response->assertStatus(200);
        $response->assertSee('Kitchen Set');
        $response->assertSee('DAPUR MODERN');
        $response->assertSee('Pengalaman Desain & Pengerjaan Presisi', false);
    }

    public function test_user_can_view_all_default_services_detail_pages()
    {
        $this->seed(\Database\Seeders\ServiceSeeder::class);

        $services = Service::where('is_active', true)->get();

        foreach ($services as $service) {
            $response = $this->get(route('services.show', $service->slug));
            $response->assertStatus(200);
            $response->assertSee($service->title);
        }
    }
}

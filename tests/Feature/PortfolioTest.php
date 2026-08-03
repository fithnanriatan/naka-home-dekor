<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_portfolio_with_image()
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $file = UploadedFile::fake()->create('test.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($admin)->post(route('admin.portfolios.store'), [
            'title' => 'Portofolio Test Baru',
            'description' => 'Deskripsi tes',
            'category' => 'DAPUR',
            'order_number' => 1,
            'is_featured' => 1,
            'is_active' => 1,
            'cover_index' => '0',
            'images' => [
                '0' => [
                    'file' => $file,
                    'type' => 'before',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseHas('portfolios', [
            'title' => 'Portofolio Test Baru',
        ]);
        $this->assertDatabaseCount('portfolio_images', 1);
    }

    public function test_admin_can_create_portfolio_when_file_is_uploaded_without_input_text_fields()
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $file = UploadedFile::fake()->create('test2.jpg', 100, 'image/jpeg');

        // Note: No text input fields under images[0], only the file.
        $response = $this->actingAs($admin)->post(route('admin.portfolios.store'), [
            'title' => 'Portofolio File Only',
            'cover_index' => '0',
            'images' => [
                '0' => [
                    'file' => $file,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseHas('portfolios', [
            'title' => 'Portofolio File Only',
        ]);
        $this->assertDatabaseCount('portfolio_images', 1);
    }
}

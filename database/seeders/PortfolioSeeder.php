<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\PortfolioImage;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'Kitchen Set Minimalis Japanese Style',
                'description' => 'Desain kitchen set modern bernuansa kayu hangat ala Japandi (Japanese-Scandinavian) lengkap dengan top table granit hitam dan rak bumbu tersembunyi.',
                'category' => 'Kitchen Set',
                'is_featured' => true,
                'order_number' => 1,
                'is_active' => true,
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => true,
                        'order_number' => 0,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_BEFORE,
                        'is_cover' => false,
                        'order_number' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => false,
                        'order_number' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Master Bedroom Modern Luxury',
                'description' => 'Penataan interior kamar tidur utama dengan backdrop headboard velvet soft grey, kisi-kisi kayu wall paneling, dan pencahayaan warm LED.',
                'category' => 'Kamar Tidur',
                'is_featured' => true,
                'order_number' => 2,
                'is_active' => true,
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => true,
                        'order_number' => 0,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_BEFORE,
                        'is_cover' => false,
                        'order_number' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => false,
                        'order_number' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Living Room Wall Panel & Backdrop TV',
                'description' => 'Transformasi ruang keluarga dengan backdrop TV marmer sintetis, credenza melayang, dan wall panel WPC berestetika tinggi.',
                'category' => 'Ruang Tamu',
                'is_featured' => true,
                'order_number' => 3,
                'is_active' => true,
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => true,
                        'order_number' => 0,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_BEFORE,
                        'is_cover' => false,
                        'order_number' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => false,
                        'order_number' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Interior Cafe & Coffee Shop Industrial Warm',
                'description' => 'Desain meja bar ekspos kayu jati belanda, booth seating berbahan kulit amber, dan aksen besi hitam coating anti-karat.',
                'category' => 'Komersial',
                'is_featured' => false,
                'order_number' => 4,
                'is_active' => true,
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => true,
                        'order_number' => 0,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => false,
                        'order_number' => 1,
                    ],
                ],
            ],
            [
                'title' => 'Walk-in Closet & Wardrobe Custom',
                'description' => 'Lemari pakaian custom full-height dari lantai ke plafon dengan pintu kaca tempered bernuansa bronze, rel soft-close Blum, dan cermin hias terintegrasi.',
                'category' => 'Furnitur Custom',
                'is_featured' => false,
                'order_number' => 5,
                'is_active' => true,
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1558882224-dda166733046?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_AFTER,
                        'is_cover' => true,
                        'order_number' => 0,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?auto=format&fit=crop&w=1200&q=80',
                        'type' => PortfolioImage::TYPE_BEFORE,
                        'is_cover' => false,
                        'order_number' => 1,
                    ],
                ],
            ],
        ];

        foreach ($portfolios as $data) {
            $imagesData = $data['images'];
            unset($data['images']);

            $portfolio = Portfolio::updateOrCreate(
                ['title' => $data['title']],
                $data
            );

            // Bersihkan image lama jika seeder dijalankan ulang
            $portfolio->images()->delete();

            foreach ($imagesData as $imageData) {
                $portfolio->images()->create($imageData);
            }
        }
    }
}

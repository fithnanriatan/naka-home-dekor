<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PortfolioApiController extends Controller
{
    /**
     * Endpoint publik untuk landing page: GET /api/portfolio
     *
     * Bentuk response mengikuti kontrak yang sudah disiapkan di
     * public/assets/js/data/portfolio-data.js (mock), supaya bisa
     * langsung dikonsumsi oleh modules/portfolio.js tanpa ubah apa-apa
     * di sisi frontend selain sumber datanya.
     */
    public function index(): JsonResponse
    {
        $dbPortfolios = Portfolio::query()
            ->where('is_active', true)
            ->with(['images' => fn ($q) => $q->orderByDesc('is_cover')->orderBy('order_number')])
            ->orderByDesc('is_featured')
            ->orderBy('order_number')
            ->get();

        if ($dbPortfolios->isNotEmpty()) {
            $portfolios = $dbPortfolios->map(function (Portfolio $portfolio) {
                $cover = $portfolio->images->firstWhere('is_cover', true)
                    ?? $portfolio->images->first();

                $coverUrl = $cover ? $cover->url : asset('assets/images/hero/hero-image.png');

                return [
                    'id' => $portfolio->id,
                    'title' => $portfolio->title,
                    'description' => $portfolio->description,
                    'category' => $portfolio->category,
                    'client' => $portfolio->client_name,
                    'location' => $portfolio->location,
                    'completed' => $portfolio->completed_at,
                    'is_featured' => (bool) $portfolio->is_featured,
                    'thumbnail' => $coverUrl,
                    'heroImage' => $coverUrl,
                    'gallery' => $portfolio->images
                        ->map(fn ($image) => [
                            'url' => $image->url,
                            'type' => $image->type,
                            'is_cover' => (bool) $image->is_cover,
                        ])
                        ->values(),
                ];
            })->values();
        } else {
            $portfolios = collect([
                [
                    'id' => 1,
                    'title' => 'Modern Luxury Living Room',
                    'description' => 'Desain ruang keluarga berkonsep open-space dengan pencahayaan warm LED, sofa modular velvet, dan panel kayu natural.',
                    'category' => 'Living Room',
                    'is_featured' => true,
                    'thumbnail' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ],
                [
                    'id' => 2,
                    'title' => 'Executive Master Bedroom Suite',
                    'description' => 'Kamar tidur utama dengan headboard padded custom, walk-in closet tersembunyi, dan lighting drop ceiling yang rileks.',
                    'category' => 'Bedroom',
                    'is_featured' => true,
                    'thumbnail' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ],
                [
                    'id' => 3,
                    'title' => 'Minimalist Japanese Kitchen Set',
                    'description' => 'Dapur bergaya Japandi modern dengan kabinet kayu light-oak, top table quartz putih, dan kompartemen bumbu terorganisir.',
                    'category' => 'Kitchen Set',
                    'is_featured' => true,
                    'thumbnail' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ],
                [
                    'id' => 4,
                    'title' => 'Contemporary Villa Interior',
                    'description' => 'Penataan interior villa eksklusif dengan aksen marmer Calacatta, lampu gantung kristal, dan pemandangan kolam renang.',
                    'category' => 'Residential',
                    'is_featured' => false,
                    'thumbnail' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ],
                [
                    'id' => 5,
                    'title' => 'Bespoke Walk-in Closet & Wardrobe',
                    'description' => 'Wardrobe kaca tempered smoked, rak sepatu berlampu LED otomatis, dan vanity table marmer custom.',
                    'category' => 'Custom Furniture',
                    'is_featured' => false,
                    'thumbnail' => 'https://images.unsplash.com/photo-1558997519-83ea9252edf8?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1558997519-83ea9252edf8?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1558997519-83ea9252edf8?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ],
                [
                    'id' => 6,
                    'title' => 'Modern Boutique Office Studio',
                    'description' => 'Interior ruang kerja privat dengan meja meeting solid wood, wall panel acoustic slat, dan pencahayaan kerja fokus.',
                    'category' => 'Commercial',
                    'is_featured' => false,
                    'thumbnail' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80',
                    'heroImage' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
                    'gallery' => [
                        ['url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80', 'type' => 'image']
                    ]
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Portfolio loaded successfully.',
            'total' => count($portfolios),
            'data' => $portfolios,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceFrontendController extends Controller
{
    public function show($identifier)
    {
        $service = Service::where('slug', $identifier)
            ->orWhere('id', $identifier)
            ->first();

        if ($service && ! $service->is_active) {
            abort(404);
        }

        if (! $service && Service::count() > 0) {
            abort(404);
        }

        if (!$service) {
            $defaults = [
                'kitchen-set' => [
                    'id' => 1,
                    'title' => 'Kitchen Set',
                    'slug' => 'kitchen-set',
                    'category_tag' => 'DAPUR MODERN',
                    'subtitle' => 'Modern • Minimalis • Luxury',
                    'description' => 'Dapur modern dan fungsional dengan material premium pilihan — dari minimalis kontemporer hingga industrial chic.',
                    'full_description' => "Layanan pembuatan Kitchen Set custom khusus disesuaikan dengan luas dan ergonomi dapur Anda.\n\nKami menghadirkan perencanaan ruang komprehensif, kompartemen penyimpanan tersembunyi (hidden storage), engsel & rel soft-close premium, serta material anti-rayap dan tahan kelembapan tinggi.",
                    'image' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1400&q=85',
                    'material' => 'Plywood Anti-Rayap 18mm & Quartz/Granite Top Table',
                    'colors' => 'Custom Palette (Woodgrain, Matte Black, White Marble & Gold Accent)',
                    'finishing' => 'HPL High-Grade Taco & Cat Duco Semi-Gloss',
                    'warranty' => 'Garansi Struktur 2 Tahun & Maintenance 6 Bulan',
                    'estimation' => '14 - 21 Hari Kerja',
                ],
                'bedroom-design' => [
                    'id' => 2,
                    'title' => 'Bedroom Design',
                    'slug' => 'bedroom-design',
                    'category_tag' => 'KAMAR TIDUR',
                    'subtitle' => 'Comfortable • Elegant • Cozy',
                    'description' => 'Kamar tidur bernuansa hangat, nyaman, dan hangat dengan penataan headboard custom & lighting terintegrasi.',
                    'full_description' => "Perancangan interior kamar tidur utama dan anak dengan suasana rileks, estetis, dan fungsional.\n\nLayanan ini mencakup pembuatan dipan/bed frame custom, penataan backdrop headboard berbusa/kayu, wardrobe walk-in closet, serta hidden LED lighting.",
                    'image' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1400&q=85',
                    'material' => 'Solid Wood & Multi-ply Frame, Busa Soft Density High Grade',
                    'colors' => 'Warm Earthy Tones, Beige, Soft Grey, Olive & Walnut',
                    'finishing' => 'Kain Fabric Vania / Oscar Leather & Veneer Kayu Alami',
                    'warranty' => 'Garansi Konstruksi & Busa 2 Tahun',
                    'estimation' => '10 - 14 Hari Kerja',
                ],
                'living-room' => [
                    'id' => 3,
                    'title' => 'Living Room',
                    'slug' => 'living-room',
                    'category_tag' => 'RUANG TAMU',
                    'subtitle' => 'Modern • Spacious • Sophisticated',
                    'description' => 'Ruang keluarga & tamu mewah dengan backdrop TV marmer, sofa custom, dan estetika arsitektural terpilih.',
                    'full_description' => "Pusat kehangatan hunian Anda. Kami merancang backdrop TV arsitektural, kisi-kisi kayu wall paneling, credenza, dan ruang santai yang memberikan impresi mewah sejak pandangan pertama.",
                    'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85',
                    'material' => 'Plywood 18mm, Aksen PVC Marble Sheet & Stainless Gold List',
                    'colors' => 'Modern Luxury Gray, Charcoal, Gold Accent & Natural Oak',
                    'finishing' => 'HPL Texture Wood & Wall Panel WPC Premium',
                    'warranty' => 'Garansi Struktur 2 Tahun',
                    'estimation' => '12 - 18 Hari Kerja',
                ],
                'restaurant-interior' => [
                    'id' => 4,
                    'title' => 'Restaurant Interior',
                    'slug' => 'restaurant-interior',
                    'category_tag' => 'RESTORAN & DINING',
                    'subtitle' => 'Aesthetic • Commercial • Ergonomic',
                    'description' => 'Interior komersial cafe & restoran dengan konsep unik yang meningkatkan kenyamanan pengunjung & daya tarik brand.',
                    'full_description' => "Desain komersial untuk cafe, restoran, dan lounge bisnis. Kami memadukan pencahayaan dramatis, alur sirkulasi pelayanan yang efisien, serta furnitur dining yang tahan lama untuk intensitas pemakaian tinggi.",
                    'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=85',
                    'material' => 'Rangka Besi Hollow Powder Coating & Kayu Jati Belanda / Plywood',
                    'colors' => 'Industrial Warm, Brass Gold, Dark Emerald & Leather Amber',
                    'finishing' => 'Melamic / Polyurethane Coating Anti-Gores & Cat Duco Commercial',
                    'warranty' => 'Garansi Konstruksi 1 Tahun',
                    'estimation' => '21 - 30 Hari Kerja',
                ],
                'custom-furniture' => [
                    'id' => 5,
                    'title' => 'Custom Furniture',
                    'slug' => 'custom-furniture',
                    'category_tag' => 'FURNITUR CUSTOM',
                    'subtitle' => 'Bespoke • Precision • Quality Craftsmanship',
                    'description' => 'Pembuatan wardrobe, credenza, & meja bespoke presisi tinggi sesuai dimensi dan gaya arsitektur ruangan Anda.',
                    'full_description' => "Pembuatan furnitur khusus (wardrobe pintu sliding/swing, meja kerja ergonomis, kabinet sepatu, meja makan bespoke) yang dirancang presisi hingga milimeter terkecil agar pas dengan sudut ruangan Anda.",
                    'image' => 'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?auto=format&fit=crop&w=1400&q=85',
                    'material' => 'Plywood Grade A 18mm, Fitting Blum / Hafele Soft Close',
                    'colors' => 'Custom Palette (Disesuaikan Tema Ruangan)',
                    'finishing' => 'HPL Taco, Duco Matt/Gloss, Lacquer Coating',
                    'warranty' => 'Garansi Rel & Engsel 1 Tahun, Struktur 2 Tahun',
                    'estimation' => '7 - 14 Hari Kerja',
                ],
            ];

            $matchedData = null;
            if (isset($defaults[$identifier])) {
                $matchedData = $defaults[$identifier];
            } else {
                foreach ($defaults as $item) {
                    if ((string)$item['id'] === (string)$identifier || $item['slug'] === $identifier) {
                        $matchedData = $item;
                        break;
                    }
                }
            }

            if ($matchedData) {
                $service = (object) $matchedData;
            } else {
                abort(404);
            }
        }

        // Get other services for recommendation
        $otherServices = Service::where('is_active', true)
            ->where('id', '!=', $service->id ?? 0)
            ->orderBy('order_number')
            ->take(3)
            ->get();

        return view('frontend.services.show', compact('service', 'otherServices'));
    }
}

{{-- ========================================================= --}}
{{-- Services Section --}}
{{-- NAKA Home Dekor --}}
{{-- ========================================================= --}}

@props(['services' => null])

@php
    if (is_null($services) || (is_object($services) && method_exists($services, 'isEmpty') && $services->isEmpty())) {
        $services = \App\Models\Service::where('is_active', true)
            ->orderBy('order_number')
            ->get();
    }

    $defaultServices = [
        [
            'id' => 1,
            'slug' => 'kitchen-set',
            'title' => 'Kitchen Set',
            'tag' => 'DAPUR MODERN',
            'description' => 'Dapur modern dan fungsional dengan material premium pilihan — dari minimalis kontemporer hingga industrial chic.',
            'image' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 2,
            'slug' => 'bedroom-design',
            'title' => 'Bedroom Design',
            'tag' => 'KAMAR TIDUR',
            'description' => 'Kamar tidur bernuansa hangat, nyaman, dan hangat dengan penataan headboard custom & lighting terintegrasi.',
            'image' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 3,
            'slug' => 'living-room',
            'title' => 'Living Room',
            'tag' => 'RUANG TAMU',
            'description' => 'Ruang keluarga & tamu mewah dengan backdrop TV marmer, sofa custom, dan estetika arsitektural terpilih.',
            'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 4,
            'slug' => 'restaurant-interior',
            'title' => 'Restaurant Interior',
            'tag' => 'RESTORAN & DINING',
            'description' => 'Interior komersial cafe & restoran dengan konsep unik yang meningkatkan kenyamanan pengunjung & daya tarik brand.',
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 5,
            'slug' => 'custom-furniture',
            'title' => 'Custom Furniture',
            'tag' => 'FURNITUR CUSTOM',
            'description' => 'Pembuatan wardrobe, credenza, & meja bespoke presisi tinggi sesuai dimensi dan gaya arsitektur ruangan Anda.',
            'image' => 'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?auto=format&fit=crop&w=1200&q=80'
        ]
    ];
@endphp

<section id="services" class="services section py-5">

    <div class="container services__container">

        <div class="services__header text-center mb-5">
            <span class="badge-tag">Layanan Unggulan</span>
            <h2 class="services__main-title mt-2 mb-3">Solusi Interior Lengkap untuk Anda</h2>
            <p class="services__subtitle mx-auto">
                Dari dapur hingga kantor, kami menghadirkan desain premium yang melampaui ekspektasi.
            </p>
        </div>

        <div class="figma-services-grid">

            @if(isset($services) && count($services) > 0)
                @foreach($services as $index => $service)
                    @php
                        $slug = is_object($service) ? ($service->slug ?? $service->id) : ($service['slug'] ?? $service['id']);
                        $detailUrl = route('services.show', $slug);
                        
                        $img = is_object($service) ? $service->image : ($service['image'] ?? null);
                        if ($img) {
                            $bgImage = str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
                        } else {
                            $bgImage = $defaultServices[$index % count($defaultServices)]['image'];
                        }
                        
                        $title = is_object($service) ? $service->title : $service['title'];
                        $tag = is_object($service) ? ($service->category_tag ?? null) : ($service['tag'] ?? null);
                        if (empty($tag)) {
                            $tag = $defaultServices[$index % count($defaultServices)]['tag'];
                        }
                        $desc = is_object($service) ? ($service->description ?? '') : ($service['description'] ?? '');
                        
                        $isFeatured = ($index === 0);
                    @endphp

                    <div class="figma-service-card {{ $isFeatured ? 'figma-service-card--featured' : '' }}" onclick="window.location.href='{{ $detailUrl }}'">
                        <div class="figma-service-card__bg" style="background-image: url('{{ $bgImage }}');"></div>
                        <div class="figma-service-card__overlay"></div>
                        <div class="figma-service-card__content">
                            <span class="figma-service-card__badge">{{ $tag }}</span>
                            <h3 class="figma-service-card__title">{{ $title }}</h3>
                            @if(!empty($desc))
                                <p class="figma-service-card__desc">{{ $desc }}</p>
                            @endif
                            
                            <a href="{{ $detailUrl }}" class="figma-service-card__btn" onclick="event.stopPropagation();">
                                <span>Pelajari Lebih</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($defaultServices as $index => $item)
                    @php
                        $detailUrl = route('services.show', $item['slug']);
                        $isFeatured = ($index === 0);
                    @endphp
                    <div class="figma-service-card {{ $isFeatured ? 'figma-service-card--featured' : '' }}" onclick="window.location.href='{{ $detailUrl }}'">
                        <div class="figma-service-card__bg" style="background-image: url('{{ $item['image'] }}');"></div>
                        <div class="figma-service-card__overlay"></div>
                        <div class="figma-service-card__content">
                            <span class="figma-service-card__badge">{{ $item['tag'] }}</span>
                            <h3 class="figma-service-card__title">{{ $item['title'] }}</h3>
                            <p class="figma-service-card__desc">{{ $item['description'] }}</p>
                            
                            <a href="{{ $detailUrl }}" class="figma-service-card__btn" onclick="event.stopPropagation();">
                                <span>Pelajari Lebih</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>

    </div>

</section>
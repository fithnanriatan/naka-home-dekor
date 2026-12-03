@extends('layouts.frontend')

@section('title', $service->title . ' - NAKA Home Dekor')
@section('description', Str::limit(strip_tags($service->full_description), 160))

@section('content')

@php
    $img = $service->image ?? null;
    if (!empty($img)) {
        $heroImage = str_starts_with($img, 'http') ? $img : asset('storage/' . ltrim($img, '/'));
    } else {
        $heroImage = 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1920&q=85';
    }

    $gallery = [];
    $rawGallery = $service->gallery_images ?? [];
    if (is_string($rawGallery)) {
        $rawGallery = json_decode($rawGallery, true);
    }
    if (!empty($rawGallery) && is_array($rawGallery)) {
        foreach ($rawGallery as $gImg) {
            if (!empty($gImg)) {
                $gallery[] = str_starts_with($gImg, 'http') ? $gImg : asset('storage/' . ltrim($gImg, '/'));
            }
        }
    }

    if (empty($gallery)) {
        $gallery = [
            'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=800&q=80',
        ];
    }

    $waMessage = rawurlencode("Halo NAKA Home Dekor, saya ingin konsultasi mengenai layanan " . $service->title . ".");
    $waUrl = "https://wa.me/6281234567890?text=" . $waMessage;
@endphp

{{-- ========================================================= --}}
{{-- 1. Hero Image Besar --}}
{{-- ========================================================= --}}
<section class="service-detail-hero" style="background-image: url('{{ $heroImage }}');">
    <div class="service-detail-hero__overlay"></div>
    <div class="container service-detail-hero__container">
        <div class="service-detail-hero__content" data-aos="fade-up">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb service-detail-hero__breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('home') }}#services">Layanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>
                </ol>
            </nav>

            <span class="service-detail-hero__tag">{{ $service->category_tag }}</span>
            <h1 class="service-detail-hero__title">{{ $service->title }}</h1>
            <p class="service-detail-hero__subtitle">{{ $service->subtitle }}</p>
        </div>
    </div>
</section>

{{-- ========================================================= --}}
{{-- 2. Deskripsi Lengkap & Spesifikasi --}}
{{-- ========================================================= --}}
<section class="service-detail-section py-5">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            
            {{-- Left: Deskripsi Lengkap --}}
            <div class="col-lg-7" data-aos="fade-up">
                <span class="badge-tag mb-2">Gambaran Layanan</span>
                <h2 class="section-heading mb-4">Pengalaman Desain & Pengerjaan Presisi</h2>
                
                <div class="service-detail__body text-muted leading-relaxed mb-4">
                    <p class="fs-5 fw-medium text-dark mb-3">
                        {{ $service->description }}
                    </p>
                    <div class="full-desc">
                        {!! nl2br(e($service->full_description)) !!}
                    </div>
                </div>

                <div class="service-highlight-box p-4 rounded-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="highlight-icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 text-dark fw-bold">Standar Kualitas NAKA Home Dekor</h5>
                            <p class="mb-0 text-muted small">Setiap detail diproduksi menggunakan bahan terbaik, garansi ketahanan, dan finishing oleh spesialis berpengalaman.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Spesifikasi Detail (Checklist ✔) --}}
            <div class="col-lg-5" data-aos="fade-up">
                <div class="service-spec-card p-4 rounded-4 shadow-sm border">
                    <h3 class="spec-card__title mb-4 pb-2 border-bottom">Spesifikasi Layanan</h3>

                    <ul class="spec-list list-unstyled m-0">
                        <li class="spec-item mb-4">
                            <div class="spec-icon">✔</div>
                            <div>
                                <strong class="d-block text-dark">Material yang digunakan</strong>
                                <span class="text-muted small">{{ $service->material }}</span>
                            </div>
                        </li>
                        <li class="spec-item mb-4">
                            <div class="spec-icon">✔</div>
                            <div>
                                <strong class="d-block text-dark">Pilihan warna</strong>
                                <span class="text-muted small">{{ $service->colors }}</span>
                            </div>
                        </li>
                        <li class="spec-item mb-4">
                            <div class="spec-icon">✔</div>
                            <div>
                                <strong class="d-block text-dark">Jenis finishing</strong>
                                <span class="text-muted small">{{ $service->finishing }}</span>
                            </div>
                        </li>
                        <li class="spec-item mb-4">
                            <div class="spec-icon">✔</div>
                            <div>
                                <strong class="d-block text-dark">Garansi</strong>
                                <span class="text-muted small">{{ $service->warranty }}</span>
                            </div>
                        </li>
                        <li class="spec-item mb-3">
                            <div class="spec-icon">✔</div>
                            <div>
                                <strong class="d-block text-dark">Estimasi pengerjaan</strong>
                                <span class="text-muted small">{{ $service->estimation }}</span>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-4 pt-2">
                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-gold w-100 py-3 font-semibold d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-whatsapp fs-5"></i>
                            <span>Tanya Detail via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================= --}}
{{-- 3. Galeri Project --}}
{{-- ========================================================= --}}
<section class="service-gallery-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-tag">Dokumentasi Portofolio</span>
            <h2 class="section-heading mt-2">Galeri Project</h2>
            <p class="text-muted">Hasil karya dan contoh dokumentasi pengerjaan kami untuk {{ $service->title }}.</p>
        </div>

        <div class="row g-3 g-md-4 justify-content-center">
            @foreach($gallery as $idx => $imgUrl)
                <div class="col-6 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ 100 * ($idx + 1) }}">
                    <div class="gallery-card rounded-4 overflow-hidden shadow-sm position-relative">
                        <img src="{{ $imgUrl }}" alt="{{ $service->title }} Foto {{ $idx + 1 }}" class="img-fluid w-100 gallery-card__img">
                        <div class="gallery-card__overlay d-flex align-items-center justify-content-center">
                            <a href="{{ $imgUrl }}" class="glightbox btn-zoom" data-gallery="service-gallery">
                                <i class="bi bi-search fs-4 text-white"></i>
                            </a>
                        </div>
                        <div class="gallery-card__caption p-3 text-white">
                            <span class="small fw-semibold">Foto {{ $idx + 1 }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================================================= --}}
{{-- 4. Proses Pengerjaan --}}
{{-- ========================================================= --}}
<section class="service-process-section py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-tag">Alur Kerja</span>
            <h2 class="section-heading mt-2">Proses Pengerjaan</h2>
            <p class="text-muted">Langkah mudah untuk mewujudkan {{ $service->title }} impian Anda bersama tim kami.</p>
        </div>

        <div class="row g-3 g-md-4">
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="process-card p-3 p-md-4 rounded-4 text-center h-100">
                    <div class="process-number mb-3">1</div>
                    <h4 class="process-title fw-bold text-dark mb-2">Survey</h4>
                    <p class="process-desc text-muted small mb-0">Tim kami datang ke lokasi Anda untuk melakukan pengukuran presisi & konsultasi tata ruang gratis.</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="process-card p-3 p-md-4 rounded-4 text-center h-100">
                    <div class="process-number mb-3">2</div>
                    <h4 class="process-title fw-bold text-dark mb-2">Design</h4>
                    <p class="process-desc text-muted small mb-0">Pembuatan visualisasi 3D render dan layout 2D interaktif yang disesuaikan hingga Anda puas.</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="process-card p-3 p-md-4 rounded-4 text-center h-100">
                    <div class="process-number mb-3">3</div>
                    <h4 class="process-title fw-bold text-dark mb-2">Produksi</h4>
                    <p class="process-desc text-muted small mb-0">Fabrikasi di workshop kami menggunakan bahan berkualitas tinggi dan supervisi ketat.</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="process-card p-3 p-md-4 rounded-4 text-center h-100">
                    <div class="process-number mb-3">4</div>
                    <h4 class="process-title fw-bold text-dark mb-2">Instalasi</h4>
                    <p class="process-desc text-muted small mb-0">Pemasangan rapi & bersih di lokasi oleh teknisi berpengalaman hingga siap pakai.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if(isset($otherServices) && count($otherServices) > 0)
<section class="py-5 bg-light border-top">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <span class="badge-tag">Eksplorasi</span>
                <h2 class="section-heading mt-1 mb-0">Layanan Lainnya</h2>
            </div>
            <a href="{{ route('home') }}#services" class="text-decoration-none fw-semibold" style="color: #2d5a4c;">
                Lihat Semua Layanan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3 g-md-4">
            @foreach($otherServices as $other)
                @php
                    $otherSlug = $other->slug ?: $other->id;
                    $otherImg = $other->image
                        ? (str_starts_with($other->image, 'http') ? $other->image : asset('storage/' . ltrim($other->image, '/')))
                        : 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=80';
                @endphp
                <div class="col-md-4">
                    <div class="figma-service-card" style="min-height: 260px;" onclick="window.location.href='{{ route('services.show', $otherSlug) }}'">
                        <div class="figma-service-card__bg" style="background-image: url('{{ $otherImg }}');"></div>
                        <div class="figma-service-card__overlay"></div>
                        <div class="figma-service-card__content">
                            <span class="figma-service-card__badge">{{ $other->category_tag }}</span>
                            <h3 class="figma-service-card__title">{{ $other->title }}</h3>
                            <a href="{{ route('services.show', $otherSlug) }}" class="figma-service-card__btn" onclick="event.stopPropagation();">
                                <span>Pelajari Lebih</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================================================= --}}
{{-- 5. CTA Section --}}
{{-- ========================================================= --}}
<section class="service-cta-section py-5 text-white position-relative overflow-hidden" style="background: #111827;">
    <div class="container position-relative z-2 text-center py-4" data-aos="fade-up">
        <span class="badge badge-soft-gold mb-3 px-3 py-2 text-uppercase" style="letter-spacing: 2px;">Konsultasi Gratis</span>
        <h2 class="display-6 fw-bold mb-3 text-white">Siap Mewujudkan {{ $service->title }} Impian Anda?</h2>
        <p class="lead text-light mb-4 mx-auto" style="max-width: 650px;">
            Hubungi tim desainer profesional NAKA Home Dekor sekarang untuk mendapatkan estimasi penawaran harga & estimasi desain secara gratis.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ $waUrl }}" target="_blank" class="btn btn-gold btn-lg px-4 py-3 fw-bold d-inline-flex align-items-center gap-2">
                <i class="bi bi-whatsapp fs-4"></i>
                <span>Hubungi WhatsApp</span>
            </a>
            <a href="{{ route('home') }}#contact" class="btn btn-outline-light btn-lg px-4 py-3 fw-bold">
                Isi Form Konsultasi
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            document.querySelectorAll('[data-aos]').forEach(function(el) {
                el.classList.add('aos-animate');
            });
        }, 100);
    });
</script>
@endpush

@endsection

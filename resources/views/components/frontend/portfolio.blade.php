@props(['portfolios' => null])

@php
    $dbPortfolios = $portfolios ?? \App\Models\Portfolio::where('is_active', true)
        ->with(['images' => fn ($q) => $q->orderByDesc('is_cover')->orderBy('order_number')])
        ->orderByDesc('is_featured')
        ->orderBy('order_number')
        ->get();

    $categories = $dbPortfolios->pluck('category')->filter()->unique()->values();
    $hasFeatured = $dbPortfolios->contains(fn ($p) => (bool) $p->is_featured);
@endphp

<section id="portfolio" class="portfolio section">
    <div class="container portfolio__container">
        <div class="portfolio__intro" data-aos="fade-up">
            <div>
                <span class="about__label">PORTOFOLIO</span>
                <h2 class="portfolio__heading">Karya Terbaik Kami</h2>
            </div>
            <p>Setiap project adalah bukti nyata komitmen kami terhadap kualitas dan estetika premium.</p>
        </div>

        @if($dbPortfolios->isNotEmpty())
            <div class="portfolio-filter portfolio__filters" aria-label="Filter portofolio">
                <button type="button" class="btn btn--outline btn--sm portfolio-filter-btn is-active" data-filter="all">Semua</button>
                @if($hasFeatured)
                    <button type="button" class="btn btn--outline btn--sm portfolio-filter-btn" data-filter="__featured__">
                        <i class="bi bi-star-fill me-1" style="font-size: .78rem;"></i>Unggulan
                    </button>
                @endif
                @foreach($categories as $cat)
                    <button type="button" class="btn btn--outline btn--sm portfolio-filter-btn" data-filter="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        @endif

        <div class="portfolio-grid portfolio__grid" aria-live="polite">
            @forelse($dbPortfolios as $item)
                @php
                    $cover = $item->images->firstWhere('is_cover', true) ?? $item->images->first();
                    $thumb = $cover ? $cover->url : asset('assets/images/hero/hero-image.png');
                    $galleryPayload = $item->images->map(fn ($img) => [
                        'url' => $img->url,
                        'type' => $img->type,
                    ])->values();
                    if ($galleryPayload->isEmpty()) {
                        $galleryPayload = collect([['url' => $thumb, 'type' => null]]);
                    }
                @endphp
                <article class="portfolio-card"
                         data-id="{{ $item->id }}"
                         data-category="{{ $item->category }}"
                         data-featured="{{ $item->is_featured ? 'true' : 'false' }}"
                         data-client="{{ $item->client_name }}"
                         data-location="{{ $item->location }}"
                         data-completed="{{ $item->completed_at }}"
                         data-gallery='@json($galleryPayload)'>
                    <div class="portfolio-card__image">
                        <img src="{{ $thumb }}" alt="{{ $item->title }}" loading="lazy">
                    </div>
                    <div class="portfolio-card__overlay">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($item->category)
                                <span class="portfolio-card__category badge badge--soft badge--primary mb-0">{{ $item->category }}</span>
                            @endif
                            @if($item->is_featured)
                                <span class="portfolio-card__featured-badge"><i class="bi bi-star-fill"></i> Unggulan</span>
                            @endif
                        </div>
                        <h3 class="portfolio-card__title">{{ $item->title }}</h3>
                        <p class="portfolio-card__description">{{ $item->description }}</p>
                        <button type="button" class="portfolio-card__button" aria-label="Lihat detail {{ $item->title }}">
                            Lihat Detail
                        </button>
                    </div>
                </article>
            @empty
                <div class="empty-state text-center py-5 w-100" style="grid-column: 1 / -1;">
                    <h3 class="h5 fw-bold mb-2">Belum Ada Portofolio</h3>
                    <p class="text-muted mb-0">Dokumentasi karya terbaru kami sedang disiapkan.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal portfolio-modal" id="portfolio-popup" role="dialog" aria-modal="true" aria-label="Detail portfolio">
        <div class="modal__dialog modal__dialog--lg modal-content">
            <button type="button" class="modal__close modal-close" aria-label="Tutup">&times;</button>
            <div class="modal__body p-0"></div>
        </div>
    </div>
</section>

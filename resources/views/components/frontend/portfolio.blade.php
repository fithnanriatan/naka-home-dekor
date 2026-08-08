@php
    $dbPortfolios = \App\Models\Portfolio::where('is_active', true)
        ->with(['images' => fn ($q) => $q->orderBy('order_number')])
        ->orderBy('order_number')
        ->get();

    $categories = $dbPortfolios->pluck('category')->filter()->unique()->values();
    $featuredPortfolioIds = $dbPortfolios->take(7)->pluck('id')->all();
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

        <div class="portfolio-filter portfolio__filters" aria-label="Filter portofolio">
            <button type="button" class="btn btn--outline btn--sm portfolio-filter-btn is-active" data-filter="all">Semua</button>
            @foreach($categories as $cat)
                <button type="button" class="btn btn--outline btn--sm portfolio-filter-btn" data-filter="{{ $cat }}">{{ $cat }}</button>
            @endforeach
        </div>

        <div class="portfolio-grid portfolio__grid" aria-live="polite">
            @forelse($dbPortfolios as $item)
                @php
                    $cover = $item->images->firstWhere('is_cover', true) ?? $item->images->first();
                    $thumb = $cover ? $cover->url : asset('assets/images/hero/hero-image.png');
                @endphp
                <article class="portfolio-card" 
                         data-id="{{ $item->id }}" 
                         data-category="{{ $item->category }}"
                         data-featured="{{ in_array($item->id, $featuredPortfolioIds, true) ? 'true' : 'false' }}"
                         data-client="{{ $item->client_name }}"
                         data-location="{{ $item->location }}"
                         data-completed="{{ $item->completed_at }}" @if(!in_array($item->id, $featuredPortfolioIds, true)) hidden @endif>
                    <div class="portfolio-card__image">
                        <img src="{{ $thumb }}" alt="{{ $item->title }}" loading="lazy">
                    </div>
                    <div class="portfolio-card__overlay">
                        <span class="portfolio-card__category badge badge--soft badge--primary">{{ $item->category }}</span>
                        <h3 class="portfolio-card__title">{{ $item->title }}</h3>
                        <p class="portfolio-card__description">{{ $item->description }}</p>
                        <button type="button" class="portfolio-card__button" aria-label="Lihat detail {{ $item->title }}">
                            Lihat Detail
                        </button>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Portfolio</h3>
                    <p>Portfolio akan segera tersedia. Silakan cek kembali nanti.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal portfolio-modal" id="portfolio-popup" role="dialog" aria-modal="true" aria-label="Detail portfolio">
        <div class="modal__dialog modal__dialog--lg modal-content">
            <button type="button" class="modal__close modal-close" aria-label="Tutup">&times;</button>
            <div class="modal__body"></div>
        </div>
    </div>
</section>

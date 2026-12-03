@props(['reviews'])

<section id="testimonial" class="testimonial section">
    <div class="container testimonial__container">
        <header class="testimonial__intro">
            <span class="about__label">KATA KLIEN KAMI</span>
            <h2>Pengalaman Nyata</h2>
        </header>

        @forelse($reviews as $index => $review)
            @if($loop->first)
                <div class="testimonial-slider swiper">
                    <div class="swiper-wrapper">
            @endif

            @php
                $customerName = $review->customer?->name ?: $review->customer?->username ?: 'Klien NAKA Home Dekor';
                $initials = collect(preg_split('/\s+/', trim($customerName)))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') ?: 'NK';
                $location = $review->project?->address;
                $projectName = $review->project?->name;
            @endphp

            <article class="swiper-slide testimonial-card" data-index="{{ $index }}">
                <div class="testimonial-card__rating" aria-label="{{ $review->rating }} dari 5 bintang">
                    @for($star = 1; $star <= 5; $star++)
                        <i class="bi {{ $star <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                    @endfor
                </div>
                <blockquote class="testimonial-card__quote">&ldquo;{{ $review->comment }}&rdquo;</blockquote>
                <div class="testimonial-card__author">
                    <span class="testimonial-card__avatar testimonial-avatar--{{ ($index % 4) + 1 }}" aria-hidden="true">{{ $initials }}</span>
                    <div class="testimonial-card__info">
                        <strong class="testimonial-card__name">{{ $customerName }}</strong>
                        <span class="testimonial-card__position">{{ $location ? "Pemilik proyek, {$location}" : 'Klien NAKA Home Dekor' }}</span>
                        @if($projectName)<span class="testimonial-card__project">{{ $projectName }}</span>@endif
                    </div>
                </div>
            </article>

            @if($loop->last)
                    </div>
                </div>
                <div class="testimonial__footer">
                    <div class="testimonial__controls" aria-label="Navigasi testimonial">
                        <button class="testimonial__button testimonial__button--prev" type="button" aria-label="Ulasan sebelumnya"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
                        <div class="testimonial__pagination" aria-hidden="true">
                            @foreach($reviews as $paginationIndex => $paginationReview)
                                <span class="{{ $paginationIndex === 0 ? 'is-active' : '' }}"></span>
                            @endforeach
                        </div>
                        <button class="testimonial__button testimonial__button--next" type="button" aria-label="Ulasan berikutnya"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    </div>
                    <div class="testimonial__avatars" aria-label="Pilih testimonial">
                        @foreach($reviews as $avatarIndex => $avatarReview)
                            @php
                                $avatarName = $avatarReview->customer?->name ?: $avatarReview->customer?->username ?: 'Klien NAKA Home Dekor';
                                $avatarInitials = collect(preg_split('/\s+/', trim($avatarName)))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') ?: 'NK';
                            @endphp
                            <button type="button" class="testimonial__avatar-picker {{ $avatarIndex === 0 ? 'is-active' : '' }}" data-index="{{ $avatarIndex }}" aria-label="Lihat testimonial {{ $avatarName }}" aria-pressed="{{ $avatarIndex === 0 ? 'true' : 'false' }}">
                                <span class="testimonial-card__avatar testimonial-avatar--{{ ($avatarIndex % 4) + 1 }}" aria-hidden="true">{{ $avatarInitials }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <div class="testimonial__empty">
                <i class="bi bi-chat-heart" aria-hidden="true"></i>
                <h3>Testimonial segera hadir</h3>
                <p>Kami sedang mengumpulkan pengalaman terbaik dari klien kami.</p>
            </div>
        @endforelse
    </div>
</section>

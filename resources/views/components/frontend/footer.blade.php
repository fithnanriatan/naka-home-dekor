@php
    $footerServices = \App\Models\Service::where('is_active', true)
        ->orderBy('order_number')
        ->take(5)
        ->get();
@endphp

<div class="footer">
    <div class="container footer__container">
        <div class="footer__grid">
            <div class="footer__brand">
                <a href="{{ route('home') }}" class="footer__logo">NAKA <span>HOME DEKOR</span></a>
                <p class="footer__description">Studio interior premium untuk ruang yang hangat, fungsional, dan dirancang khusus untuk Anda.</p>
                <div class="footer__social">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="mailto:hello@nakahomedekor.com" class="footer__social-link" aria-label="Email"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
            <div class="footer__widget">
                <h3 class="footer__title">Navigasi</h3>
                <ul class="footer__list">
                    <li><a href="{{ route('home') }}#about" class="footer__link">Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#services" class="footer__link">Layanan</a></li>
                    <li><a href="{{ route('home') }}#portfolio" class="footer__link">Portofolio</a></li>
                    <li><a href="{{ route('home') }}#contact" class="footer__link">Kontak</a></li>
                    <li><a href="{{ route('login') }}" class="footer__link">Pantau Proyek</a></li>
                </ul>
            </div>
            <div class="footer__widget">
                <h3 class="footer__title">Layanan</h3>
                <ul class="footer__list">
                    @forelse($footerServices as $fService)
                        <li>
                            <a href="{{ route('services.show', $fService->slug ?: $fService->id) }}" class="footer__link">
                                {{ $fService->title }}
                            </a>
                        </li>
                    @empty
                        <li>Kitchen Set</li>
                        <li>Bedroom Design</li>
                        <li>Living Room</li>
                        <li>Custom Furniture</li>
                    @endforelse
                </ul>
            </div>
            <div class="footer__widget">
                <h3 class="footer__title">Kontak</h3>
                <div class="footer__contact">
                    <p><i class="bi bi-geo-alt"></i> Jl. Raya Interion No. 88, Jakarta Selatan</p>
                    <p><i class="bi bi-telephone"></i> +62 812-3456-7890</p>
                    <p><i class="bi bi-envelope"></i> hello@nakahomedekor.com</p>
                </div>
            </div>
        </div>
        <div class="footer__divider"></div>
        <div class="footer__bottom">
            <span>&copy; {{ date('Y') }} NAKA Home Dekor. Hak cipta dilindungi.</span>
            <span>Dibuat dengan perhatian pada setiap detail.</span>
        </div>
    </div>
</div>

{{-- ========================================================= --}}
{{-- NAKA HOME DEKOR --}}
{{-- HERO SECTION V3 --}}
{{-- Premium Interior Landing Page --}}
{{-- Part 1 : Hero Foundation --}}
{{-- ========================================================= --}}

<section
    id="hero"
    class="hero">

    {{-- ===================================================== --}}
    {{-- HERO BACKGROUND --}}
    {{-- ===================================================== --}}

    <!-- <div class="hero__background">

        <img
            src="{{ asset('assets/images/hero/hero-bg.jpg') }}"
            alt="Premium Interior Background">

    </div> -->

    {{-- ===================================================== --}}
    {{-- HERO OVERLAY --}}
    {{-- ===================================================== --}}

    <div class="hero__overlay"></div>

    {{-- ===================================================== --}}
    {{-- HERO DECORATION --}}
    {{-- ===================================================== --}}

    <div class="hero__decor">

        <!-- {{-- Top Right Circle --}}
        <img
            class="hero__shape hero__shape--circle-lg"
            src="{{ asset('assets/images/hero/circle-outline-lg.svg') }}"
            alt=""
            aria-hidden="true">

        {{-- Middle Circle --}}
        <img
            class="hero__shape hero__shape--circle-md"
            src="{{ asset('assets/images/hero/circle-outline-md.svg') }}"
            alt=""
            aria-hidden="true"> -->

        {{-- Glow --}}
        <div
            class="hero__shape hero__shape--glow"
            aria-hidden="true"></div>

    </div>

    {{-- ===================================================== --}}
    {{-- HERO CONTAINER --}}
    {{-- ===================================================== --}}

    <div class="container">

        <div class="hero__container">

            {{-- ============================================= --}}
            {{-- HERO WRAPPER --}}
            {{-- ============================================= --}}

            <div class="hero__wrapper">

                {{-- ========================================= --}}
                {{-- HERO LEFT --}}
                {{-- ========================================= --}}

                <div class="hero__left">
                    {{-- ===================================================== --}}
                    {{-- HERO BADGE --}}
                    {{-- ===================================================== --}}

                    <div class="hero__badge">

                        <span class="hero__badge-icon">

                            <i class="bi bi-star-fill"></i>

                        </span>

                        <span class="hero__badge-text">

                            Interior Design & Custom Furniture Premium

                        </span>

                    </div>

                    {{-- ===================================================== --}}
                    {{-- HERO TITLE --}}
                    {{-- ===================================================== --}}

                    <h1 class="hero__title">

                        Wujudkan

                        <span>Interior</span>

                        <br>

                        Impian Anda.

                    </h1>

                    {{-- ===================================================== --}}
                    {{-- HERO DESCRIPTION --}}
                    {{-- ===================================================== --}}

                    <p class="hero__description">

                        Kami merancang ruang yang tidak hanya indah secara visual,
                        tetapi juga mencerminkan karakter, kebutuhan, dan gaya hidup
                        Anda. Setiap detail dikerjakan dengan presisi,
                        kualitas premium, dan sentuhan desain yang elegan.

                    </p>

                    {{-- ===================================================== --}}
                    {{-- HERO ACTIONS --}}
                    {{-- ===================================================== --}}

                    <div class="hero__actions">

                        {{-- Primary Button --}}
                        <a
                            href="#contact"
                            class="hero__button hero__button--primary">

                            <span>

                                Konsultasi Gratis

                            </span>

                            <i class="bi bi-arrow-right"></i>

                        </a>

                        {{-- Secondary Button --}}
                        <a
                            href="#portfolio"
                            class="hero__button hero__button--secondary">

                            Lihat Portfolio

                        </a>

                    </div>

                    {{-- ===================================================== --}}
                    {{-- HERO STATISTICS --}}
                    {{-- ===================================================== --}}

                    <div class="hero__statistics">

                        {{-- Rating --}}
                        <div class="hero__stat">

                            <div class="hero__stat-stars">

                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>

                            </div>

                            <div class="hero__stat-info">

                                <strong>5.0</strong>

                                <span>Rating</span>

                            </div>

                        </div>

                        <span class="hero__divider"></span>

                        {{-- Project --}}
                        <div class="hero__stat">

                            <strong
                                class="counter"
                                data-counter="250">

                                250+

                            </strong>

                            <span>

                                Project

                            </span>

                        </div>

                        <span class="hero__divider"></span>

                        {{-- Satisfaction --}}
                        <div class="hero__stat">

                            <strong
                                class="counter"
                                data-counter="98">

                                98%

                            </strong>

                            <span>

                                Kepuasan

                            </span>

                        </div>

                        <span class="hero__divider"></span>

                        {{-- Experience --}}
                        <div class="hero__stat">

                            <strong
                                class="counter"
                                data-counter="5">

                                5+

                            </strong>

                            <span>

                                Tahun

                            </span>

                        </div>

                    </div>

                </div>

                {{-- ===================================================== --}}
                {{-- HERO RIGHT --}}
                {{-- ===================================================== --}}

                <div class="hero__right">
                    {{-- ===================================================== --}}
                    {{-- HERO IMAGE --}}
                    {{-- ===================================================== --}}

                    <div class="hero__visual">

                        {{-- Main Circle --}}
                        <div class="hero__image-circle"></div>

                        {{-- Hero Image --}}
                        <div class="hero__image">

                            <img
                                src="{{ asset('assets/images/hero/hero-image.png') }}"
                                alt="NAKA Home Dekor">

                        </div>

                        {{-- ================================================= --}}
                        {{-- FLOATING CARD : EXPERIENCE --}}
                        {{-- ================================================= --}}

                        <div class="hero__card hero__card--experience">

                            <div class="hero__card-icon">

                                <i class="bi bi-award-fill"></i>

                            </div>

                            <div class="hero__card-content">

                                <h4>5+</h4>

                                <span>

                                    Tahun Pengalaman

                                </span>

                            </div>

                        </div>

                        {{-- ================================================= --}}
                        {{-- FLOATING CARD : PROJECT --}}
                        {{-- ================================================= --}}

                        <div class="hero__card hero__card--project">

                            <div class="hero__card-icon">

                                <i class="bi bi-house-check-fill"></i>

                            </div>

                            <div class="hero__card-content">

                                <h4
                                    class="counter"
                                    data-counter="250">

                                    250+

                                </h4>

                                <span>

                                    Project Selesai

                                </span>

                            </div>

                        </div>

                        {{-- ================================================= --}}
                        {{-- FLOATING CARD : CLIENT RATING --}}
                        {{-- ================================================= --}}

                        <div class="hero__card hero__card--rating">

                            <div class="hero__card-icon">

                                <i class="bi bi-star-fill"></i>

                            </div>

                            <div class="hero__card-content">

                                <h4>5.0</h4>

                                <span>

                                    Client Rating

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        {{-- ===================================================== --}}
        {{-- HERO SCROLL --}}
        {{-- ===================================================== --}}

        <div class="hero__scroll">

            <a
                href="#trusted"
                class="hero__scroll-link">

                <div class="hero__mouse">

                    <span class="hero__wheel"></span>

                </div>

                <span class="hero__scroll-text">

                    SCROLL

                </span>

            </a>

        </div>

    </div>

</section>

{{-- ========================================================= --}}
{{-- END HERO --}}
{{-- ========================================================= --}}
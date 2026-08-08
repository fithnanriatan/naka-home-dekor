<header class="header is-scrolled is-solid">

    {{-- ========================= --}}
    {{-- Overlay (Mobile) --}}
    {{-- ========================= --}}

    <div class="header__overlay"></div>

    {{-- ========================= --}}
    {{-- Container --}}
    {{-- ========================= --}}

    <div class="container">

        <div class="header__container">

            <div class="header__wrapper">

                {{-- ========================================= --}}
                {{-- Brand --}}
                {{-- ========================================= --}}

                <div class="header__brand">

                    <a
                        href="{{ route('home') }}"
                        class="header__logo-link">

                        <img
                            src="{{ asset('assets/images/logo/logo.png') }}"
                            alt="NAKA Home Dekor"
                            class="header__logo-image">

                        <div class="header__logo-content">

                            <span class="header__logo-title">

                                NAKA HOME DEKOR

                            </span>

                            <span class="header__logo-subtitle">

                                Premium Interior

                            </span>

                        </div>

                    </a>

                </div>

                {{-- ========================================= --}}
                {{-- Navigation --}}
                {{-- ========================================= --}}

                <nav class="header__nav">

                    <ul class="header__menu">

                        <li class="header__item">

                            <a
                                href="{{ route('home') }}"
                                class="header__link"
                                data-nav>

                                Home

                            </a>

                        </li>

                        <li class="header__item">

                            <a
                                href="{{ route('home') }}#about"
                                class="header__link"
                                data-nav>

                                Tentang

                            </a>

                        </li>

                        <li class="header__item">

                            <a
                                href="{{ route('home') }}#services"
                                class="header__link"
                                data-nav>

                                Layanan

                            </a>

                        </li>

                        <li class="header__item">

                            <a
                                href="{{ route('home') }}#portfolio"
                                class="header__link"
                                data-nav>

                                Portfolio

                            </a>

                        </li>

                        <li class="header__item">

                            <a
                                href="{{ route('home') }}#contact"
                                class="header__link"
                                data-nav>

                                Kontak

                            </a>

                        </li>

                    </ul>

                </nav>

                {{-- ========================================= --}}
                {{-- Header Actions --}}
                {{-- ========================================= --}}

                <div class="header__actions">

                    <a
                        href="{{ route('login') }}"
                        class="header__button header__button--admin">

                        Login Admin

                    </a>

                    <a
                        href="#"
                        class="header__button header__button--customer">

                        Customer Area

                    </a>

                </div>

                {{-- ========================================= --}}
                {{-- Mobile Toggle --}}
                {{-- ========================================= --}}

                <button
                    class="header__toggle"
                    type="button"
                    aria-label="Toggle Navigation"
                    aria-expanded="false"
                    aria-controls="header-drawer">

                    <span></span>

                    <span></span>

                    <span></span>

                </button>

            </div>

        </div>

    </div>

    {{-- ========================================= --}}
    {{-- Mobile Drawer --}}
    {{-- ========================================= --}}

    <div
        id="header-drawer"
        class="header__drawer">

        <nav class="header__drawer-nav">

            <ul class="header__drawer-menu">

                <li>

                    <a href="{{ route('home') }}" data-nav>

                        Home

                    </a>

                </li>

                <li>

                    <a href="{{ route('home') }}#about" data-nav>

                        Tentang

                    </a>

                </li>

                <li>

                    <a href="{{ route('home') }}#services" data-nav>

                        Layanan

                    </a>

                </li>

                <li>

                    <a href="{{ route('home') }}#portfolio" data-nav>

                        Portfolio

                    </a>

                </li>

                <li>

                    <a href="{{ route('home') }}#contact" data-nav>

                        Kontak

                    </a>

                </li>

            </ul>

        </nav>

        <div class="header__drawer-actions">

            <a
                href="{{ route('login') }}"
                class="header__button header__button--admin">

                Login Admin

            </a>

            <a
                href="#"
                class="header__button header__button--customer">

                Customer Area

            </a>

        </div>

    </div>

</header>
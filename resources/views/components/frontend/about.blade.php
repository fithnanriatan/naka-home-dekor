{{-- ===========================================================
    ABOUT SECTION
    NAKA HOME DEKOR
=========================================================== --}}

@php

$features = [

    [
        'title' => 'Visi',
        'description' => 'Menjadi perusahaan interior dan custom furniture terpercaya yang menghadirkan desain berkualitas, fungsional, dan bernilai tinggi.',
    ],

    [
        'title' => 'Misi',
        'description' => 'Menciptakan solusi interior yang sesuai kebutuhan setiap klien dengan material terbaik, pengerjaan profesional, dan pelayanan maksimal.',
    ],

    [
        'title' => 'Nilai',
        'description' => 'Integritas, kualitas, kreativitas, serta komitmen menjadi dasar dalam setiap proyek yang kami kerjakan.',
    ],

];

$timeline = [

    [
        'year' => '2019',
        'title' => 'Awal Perjalanan',
        'description' => 'NAKA Home Dekor memulai perjalanan sebagai penyedia jasa custom furniture dan interior.',
    ],

    [
        'year' => '2021',
        'title' => 'Ekspansi Layanan',
        'description' => 'Menambah layanan interior rumah, kantor, sekolah dan ruang komersial.',
    ],

    [
        'year' => '2023',
        'title' => 'Ratusan Proyek',
        'description' => 'Berhasil menyelesaikan ratusan proyek dengan tingkat kepuasan pelanggan yang tinggi.',
    ],

    [
        'year' => 'Sekarang',
        'title' => 'Terus Berkembang',
        'description' => 'Fokus memberikan solusi interior modern yang berkualitas dan tepat waktu.',
    ],

];

@endphp

<section
    id="about"
    class="about">

    <div class="about__container">

        <div class="about__body">

        {{-- ========================= --}}
        {{-- LEFT --}}
        {{-- ========================= --}}

        <div class="about__media">

            <div class="about__image-wrapper">

                <img
                    src="{{ asset('assets/images/hero/about-image.jpg') }}"
                    alt="NAKA Home Dekor"
                    class="about__image">

                <div class="about__shape"></div>

                <div class="about__experience">

                    <span class="about__experience-number counter" data-counter="5" data-suffix="+">

                        5+

                    </span>

                    <span class="about__experience-text">

                        Tahun pengalaman menghadirkan
                        interior berkualitas.

                    </span>

                </div>

            </div>

        </div>

        {{-- ========================= --}}
        {{-- RIGHT --}}
        {{-- ========================= --}}

        <div class="about__content">

            <span class="about__label">TENTANG KAMI</span>
            <h2 class="about__title">Kami menciptakan Ruang yang bercerita.</h2>
            <p class="about__description">NAKA Home Dekor menghadirkan layanan interior dan custom furniture yang mengutamakan kualitas material, ketelitian pengerjaan, serta desain yang disesuaikan dengan karakter setiap klien.</p>

            {{-- Feature Card --}}

            <div class="about__features">

                @foreach($features as $feature)

                    <article class="about__feature">

                        <span class="about__feature-label">

                            {{ strtoupper($feature['title']) }}

                        </span>

                        <p>

                            {{ $feature['description'] }}

                        </p>

                    </article>

                @endforeach

            </div>

            {{-- Timeline --}}

            <div class="about__timeline">

                @foreach($timeline as $index => $item)

                    <article class="about__timeline-item">

                        <div class="about__timeline-marker">

                            {{ sprintf('%02d',$index+1) }}

                        </div>

                        <div class="about__timeline-content">

                            <span class="about__timeline-year">

                                {{ $item['year'] }}

                            </span>

                            <h4>

                                {{ $item['title'] }}

                            </h4>

                            <p>

                                {{ $item['description'] }}

                            </p>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

        </div>

    </div>

</section>

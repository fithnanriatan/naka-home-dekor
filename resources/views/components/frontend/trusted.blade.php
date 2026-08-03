{{-- ===========================================================
    TRUSTED SECTION
    NAKA HOME DEKOR
=========================================================== --}}

@php

$services = [
    'Interior Design',
    'Kitchen Set',
    'Custom Furniture',
    'Wardrobe',
    'TV Cabinet',
    'Built-in Cabinet',
    'Walk In Closet',
    'Office Interior',
    'Retail Interior',
    'Cafe Interior',
    'Restaurant Interior',
    'Reception Desk',
    'Meeting Room',
    'Bedroom Set',
    'Custom Storage',
    'Plafon PVC',
];

@endphp

<section
    id="trusted"
    class="trusted">

    <div class="trusted__container">

        {{-- ===================================================== --}}
        {{-- LABEL --}}
        {{-- ===================================================== --}}

        <div class="trusted__header">

            <span class="trusted__label">

                SPESIALISASI NAKA HOME DEKOR

            </span>

        </div>

        {{-- ===================================================== --}}
        {{-- MARQUEE 1 --}}
        {{-- ===================================================== --}}

        <div class="trusted__marquee">

            <div class="trusted__track">

                @for ($i = 0; $i < 2; $i++)

                    @foreach ($services as $service)

                        <div class="trusted__item">

                            <span class="trusted__text">

                                {{ $service }}

                            </span>

                            <span class="trusted__divider"></span>

                        </div>

                    @endforeach

                @endfor

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- MARQUEE 2 --}}
        {{-- ===================================================== --}}
<!-- 
        <div class="trusted__marquee trusted__marquee--reverse">

            <div class="trusted__track">

                @for ($i = 0; $i < 2; $i++)

                    @foreach (array_reverse($services) as $service)

                        <div class="trusted__item">

                            <span class="trusted__text">

                                {{ $service }}

                            </span>

                            <span class="trusted__divider"></span>

                        </div>

                    @endforeach

                @endfor

            </div>

        </div> -->

    </div>

</section>
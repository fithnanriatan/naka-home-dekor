@props(['services' => collect()])

@php
    $defaultSpecialties = [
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
        'Bedroom Set',
        'Custom Storage',
        'Plafon PVC',
    ];

    $adminTitles = collect($services)->pluck('title')->filter()->all();
    $marqueeItems = collect(array_merge($adminTitles, $defaultSpecialties))
        ->unique(fn ($val) => mb_strtolower(trim($val)))
        ->values();
@endphp

<section id="trusted" class="trusted">
    <div class="trusted__container">
        <div class="trusted__header">
            <span class="trusted__label">SPESIALISASI NAKA HOME DEKOR</span>
        </div>

        <div class="trusted__marquee">
            <div class="trusted__track">
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($marqueeItems as $specialty)
                        <div class="trusted__item">
                            <span class="trusted__text">{{ $specialty }}</span>
                            <span class="trusted__divider"></span>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>
</section>

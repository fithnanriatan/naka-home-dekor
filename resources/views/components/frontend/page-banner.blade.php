{{-- ========================================================= --}}
{{-- Page Banner --}}
{{-- ========================================================= --}}

<section class="page-banner">

    <div class="container">

        <div class="page-banner-content">

            <span>

                {{ $subtitle ?? '' }}

            </span>

            <h1>

                {{ $title ?? '' }}

            </h1>

            @isset($description)

                <p>

                    {{ $description }}

                </p>

            @endisset

        </div>

    </div>

</section>
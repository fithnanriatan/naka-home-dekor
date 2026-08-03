{{-- ========================================================= --}}
{{-- Breadcrumb --}}
{{-- ========================================================= --}}

<section class="breadcrumb">

    <div class="container">

        <nav aria-label="breadcrumb">

            <ol>

                <li>

                    <a href="{{ route('home') }}">

                        Home

                    </a>

                </li>

                @isset($title)

                    <li>

                        {{ $title }}

                    </li>

                @endisset

            </ol>

        </nav>

    </div>

</section>
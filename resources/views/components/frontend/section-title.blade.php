{{-- ========================================================= --}}
{{-- Reusable Section Title --}}
{{-- ========================================================= --}}

<div class="section-header">

    @isset($badge)
        <span class="section-badge">
            {{ $badge }}
        </span>
    @endisset

    @isset($title)
        <h2 class="section-title">
            {{ $title }}
        </h2>
    @endisset

    @isset($subtitle)
        <p class="section-description">
            {{ $subtitle }}
        </p>
    @endisset

</div>
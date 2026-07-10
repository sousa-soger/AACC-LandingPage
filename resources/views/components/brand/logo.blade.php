{{--
    LOGO_TYPE is resolved in config/site.php. Type 1 is the safe fallback;
    type 2 is selected only when LOGO_TYPE=2.
--}}
@if (config('site.logo_type') === 2)
    @include('components.brand.hero-wordmark', ['attributes' => $attributes])
@else
    @include('components.brand.logo-type-one', ['attributes' => $attributes])
@endif

@if (config('site.logo_type') === 2)
    <x-brand.logo-type-two-solid {{ $attributes }} />
@else
    <x-brand.logo-type-one-solid {{ $attributes }} />
@endif

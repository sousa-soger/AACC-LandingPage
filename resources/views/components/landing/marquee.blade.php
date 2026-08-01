@php
    $words = collect(config('site.services.active'))
        ->merge(config('site.services.coming_soon'))
        ->pluck('name');
@endphp

<section class="marquee border-y border-white/10 bg-brand-red py-7" aria-label="Services at a glance">
    <div class="marquee-track items-center gap-8 pr-8">
        @foreach ([false, true] as $duplicate)
            <div class="flex shrink-0 items-center gap-8" @if ($duplicate) aria-hidden="true" @endif>
                @foreach ($words as $word)
                    <span class="marquee-word whitespace-nowrap font-display text-4xl font-extrabold uppercase italic tracking-normal sm:text-6xl">
                        {{ $word }}
                    </span>
                    <span class="shrink-0 h-3 w-3 rounded-full bg-white" aria-hidden="true"></span>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

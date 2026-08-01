@php
    $words = collect(config('site.services.active'))->pluck('name');
@endphp

<section class="marquee border-y border-white/10 bg-brand-black py-8" aria-label="Services at a glance">
    <div class="marquee-track items-center gap-10 pr-10">
        @foreach ([false, true] as $duplicate)
            <div class="flex shrink-0 items-center gap-10" @if ($duplicate) aria-hidden="true" @endif>
                @foreach ($words as $word)
                    <span class="marquee-word whitespace-nowrap font-display text-4xl font-extrabold uppercase sm:text-6xl">{{ $word }}</span>
                    <span class="h-2 w-14 shrink-0 bg-brand-red" aria-hidden="true"></span>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

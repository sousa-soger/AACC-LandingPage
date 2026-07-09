{{--
    Marquee — an endless ribbon of service names in outlined "ghost"
    lettering, used as a divider before the contact section.

    The words come straight from config/site.php → 'services', so it stays
    in sync automatically. The track holds TWO copies of the list; the CSS
    animation slides it by -50% and loops, which reads as an infinite belt.
    (Second copy is aria-hidden; animation pauses on hover and is disabled
    entirely for reduced-motion visitors — see app.css.)
--}}
@php
    $words = collect(config('site.services.active'))
        ->merge(config('site.services.coming_soon'))
        ->pluck('name');
@endphp

<section class="marquee border-y border-white/10 bg-brand-black py-6" aria-label="Our services at a glance">
    <div class="marquee-track items-center gap-8 pr-8">
        @foreach ([false, true] as $duplicate)
            <div class="flex shrink-0 items-center gap-8" @if ($duplicate) aria-hidden="true" @endif>
                @foreach ($words as $word)
                    <span class="marquee-word whitespace-nowrap font-display text-4xl font-bold uppercase italic tracking-wide sm:text-5xl">
                        {{ $word }}
                    </span>
                    <span class="shrink-0 font-display text-3xl font-bold italic text-brand-red sm:text-4xl" aria-hidden="true">//</span>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

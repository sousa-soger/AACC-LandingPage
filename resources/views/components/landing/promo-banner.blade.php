{{--
    Promotions banner — MODULAR: everything shown here comes from
    config/promotions.php. To change/add/hide promos, edit that file only;
    this template never needs touching.

    - Only promos with 'active' => true are shown.
    - Each active promo gets its own row.
    - If nothing is active, the whole section (and its nav anchor) disappears.

    Motion: a light streak sweeps across every few seconds (.promo-shine),
    and the badge has a pulsing "live" dot — both defined in app.css and
    disabled automatically for reduced-motion visitors.
--}}
@php
    $promos = collect(config('promotions.promotions'))->where('active', true);
@endphp

@if ($promos->isNotEmpty())
    <section id="promotions" class="promo-shine relative scroll-mt-20 overflow-hidden bg-gradient-to-r from-brand-gold to-brand-orange text-brand-black">
        <div class="mx-auto max-w-7xl divide-y divide-brand-black/10 px-4 sm:px-6 lg:px-8">
            @foreach ($promos as $promo)
                <div data-reveal="left" class="flex flex-col items-center gap-x-6 gap-y-2 py-5 text-center sm:flex-row sm:justify-center sm:text-left">

                    {{-- Badge chip with a pulsing dot, e.g. "STUDENT PROMO" --}}
                    <span class="flex shrink-0 items-center gap-2 rounded-full bg-brand-black px-3.5 py-1.5 text-xs font-bold uppercase tracking-widest text-brand-gold">
                        <span class="badge-dot relative h-2 w-2 rounded-full bg-brand-gold" aria-hidden="true"></span>
                        {{ $promo['badge'] }}
                    </span>

                    <p class="font-display text-2xl font-bold uppercase leading-tight tracking-wide">
                        {{ $promo['title'] }}
                    </p>

                    <p class="text-sm font-medium text-brand-black/80">
                        {{ $promo['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>
@endif

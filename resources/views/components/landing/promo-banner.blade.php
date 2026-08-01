@php
    $promos = collect(config('promotions.promotions'))->where('active', true);
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode('Hi Advance Auto Care Centre, I would like to claim the August anniversary offer.');
@endphp

@if ($promos->isNotEmpty())
    <section id="promotions" class="relative scroll-mt-24 overflow-hidden bg-white py-28 text-brand-black sm:py-36 lg:py-44">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute left-0 top-0 h-full w-1/2 bg-[radial-gradient(circle_at_20%_20%,rgba(225,29,43,0.11),transparent_36%)]"></div>
            <div class="absolute bottom-0 right-0 h-72 w-72 bg-brand-gold/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @foreach ($promos as $promo)
                <div class="grid items-center gap-12 lg:grid-cols-[0.92fr_1.08fr] lg:gap-20">
                    <div data-reveal="left" class="group overflow-hidden rounded-[2rem] border border-neutral-200 bg-neutral-100 p-3 shadow-2xl shadow-neutral-900/10">
                        <img
                            src="{{ asset($promo['image']) }}"
                            alt="{{ $promo['title'] }}"
                            class="aspect-[4/5] w-full rounded-[1.45rem] object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                    </div>

                    <div>
                        <p data-reveal="line" class="font-display text-2xl font-bold uppercase text-brand-red">{{ $promo['badge'] }}</p>
                        <h2 data-reveal class="mt-5 max-w-4xl font-display text-5xl font-extrabold leading-[0.9] tracking-normal text-brand-black sm:text-6xl lg:text-7xl">
                            {{ $promo['title'] }}
                        </h2>
                        <p data-reveal class="mt-8 max-w-2xl text-lg leading-8 text-neutral-600">
                            {{ $promo['description'] }}
                        </p>

                        <div data-reveal class="mt-9 grid gap-3 sm:grid-cols-3">
                            @foreach (['Valid all August 2026', 'RM50 minimum spend', 'Tyres excluded'] as $term)
                                <div class="rounded-3xl border border-neutral-200 bg-neutral-50 p-5">
                                    <p class="text-sm font-bold text-brand-black">{{ $term }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div data-reveal class="mt-10 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center justify-center rounded-full bg-brand-red px-7 py-4 font-bold text-white shadow-xl shadow-brand-red/25 hover:bg-brand-red-dark">
                                {{ $promo['cta'] }}
                            </a>
                            <a href="#contact" class="btn-primary inline-flex items-center justify-center rounded-full border border-brand-black/15 px-7 py-4 font-bold text-brand-black hover:border-brand-red hover:text-brand-red">
                                Ask before you visit
                            </a>
                        </div>

                        @if (! empty($promo['fine_print']))
                            <p data-reveal class="mt-6 max-w-2xl text-xs leading-5 text-neutral-500">
                                {{ $promo['fine_print'] }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

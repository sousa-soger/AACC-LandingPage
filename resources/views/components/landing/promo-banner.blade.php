@php
    $promos = collect(config('promotions.promotions'))->where('active', true);
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $primary['phone'])
        . '?text=' . rawurlencode('Hi Advance Auto Care Centre, I would like to claim the August anniversary offer.');
@endphp

@if ($promos->isNotEmpty())
    <section id="promotions" class="relative scroll-mt-24 overflow-hidden bg-brand-paper py-32 text-brand-black sm:py-40 lg:py-52">
        <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
            @foreach ($promos as $promo)
                <div class="grid items-center gap-14 lg:grid-cols-[0.86fr_1.14fr] lg:gap-24">
                    <a href="{{ asset($promo['image']) }}" target="_blank" data-scale-media class="group relative block overflow-hidden rounded-sm border border-brand-border bg-brand-black p-2 shadow-[0_30px_80px_rgba(153,0,15,0.16)]" aria-label="Open anniversary promotion poster">
                        <img src="{{ asset($promo['image']) }}" alt="{{ $promo['title'] }}" class="aspect-[47/64] w-full rounded-sm object-cover transition-transform duration-700 ease-out group-hover:scale-[1.025]">
                    </a>

                    <div>
                        <p data-reveal="line" class="font-display text-lg font-bold uppercase text-brand-red">{{ $promo['badge'] }} offer</p>
                        <div data-reveal class="mt-5 flex items-end gap-3 border-b border-brand-black/15 pb-8 sm:gap-5">
                            <span class="font-display text-[clamp(7rem,17vw,14rem)] font-extrabold leading-[0.72] text-brand-red">5</span>
                            <span class="pb-1 font-display text-[clamp(3.5rem,8vw,7rem)] font-extrabold leading-none">% OFF</span>
                        </div>
                        <h2 data-reveal class="mt-8 max-w-4xl font-display text-5xl font-extrabold leading-[0.92] sm:text-6xl lg:text-7xl">
                            Your total bill throughout August.
                        </h2>
                        <p data-reveal class="mt-7 max-w-2xl text-lg leading-8 text-brand-black/65">{{ $promo['description'] }}</p>

                        <dl data-reveal class="mt-10 grid border-y border-brand-black/15 sm:grid-cols-3">
                            <div class="border-b border-brand-black/15 py-5 sm:border-b-0 sm:border-r sm:pr-5">
                                <dt class="text-xs font-bold uppercase text-brand-black/45">Valid</dt>
                                <dd class="mt-2 font-display text-2xl font-bold">August 2026</dd>
                            </div>
                            <div class="border-b border-brand-black/15 py-5 sm:border-b-0 sm:border-r sm:px-5">
                                <dt class="text-xs font-bold uppercase text-brand-black/45">Minimum</dt>
                                <dd class="mt-2 font-display text-2xl font-bold">RM50 spend</dd>
                            </div>
                            <div class="py-5 sm:pl-5">
                                <dt class="text-xs font-bold uppercase text-brand-black/45">Excludes</dt>
                                <dd class="mt-2 font-display text-2xl font-bold">Tyre purchases</dd>
                            </div>
                        </dl>

                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" data-reveal class="btn-primary mt-10 inline-flex min-h-14 items-center justify-center gap-2 rounded-md bg-brand-red px-8 py-4 font-bold text-white hover:bg-brand-red-dark">
                            <x-icon.whatsapp class="h-5 w-5" />
                            Claim this offer
                        </a>
                        <p data-reveal class="mt-5 max-w-2xl text-xs leading-5 text-brand-black/42">{{ $promo['fine_print'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

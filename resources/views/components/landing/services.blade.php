@php
    $activeServices = collect(config('site.services.active'));
    $featured = $activeServices->take(5);
    $comingSoon = config('site.services.coming_soon');
    $layout = [
        'lg:col-span-6',
        'lg:col-span-6',
        'lg:col-span-4',
        'lg:col-span-4',
        'lg:col-span-4',
    ];
@endphp

<section id="services" class="relative scroll-mt-24 overflow-hidden bg-brand-black py-32 text-white sm:py-40 lg:py-52">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-end">
            <h2 data-reveal="left" class="max-w-5xl font-display text-5xl font-extrabold leading-[0.9] sm:text-7xl">
                One workshop.<br><span class="text-brand-red">The jobs that matter.</span>
            </h2>
            <p data-reveal class="max-w-2xl text-lg leading-8 text-white/58 lg:justify-self-end">
                From the warning light you noticed this morning to scheduled maintenance and deeper engine work, start with the service that sounds closest to your problem.
            </p>
        </div>

        <div class="mt-20 grid grid-flow-dense gap-px overflow-hidden border border-white/12 bg-white/12 sm:grid-cols-2 lg:grid-cols-12">
            @foreach ($featured as $service)
                <x-landing.service-card :service="$service" data-reveal="card" class="{{ $layout[$loop->index] }}" />
            @endforeach
        </div>

        @unless (config('site.hide_future_service'))
            <div class="mt-28 lg:mt-40">
                <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <h3 data-reveal class="max-w-4xl font-display text-4xl font-extrabold leading-[0.94] sm:text-6xl">Services being prepared next.</h3>
                    <p data-reveal class="max-w-md text-sm leading-6 text-white/50">Register interest now and the team can let you know when these services become available.</p>
                </div>

                <div class="horizontal-accordion flex flex-col gap-2 md:h-[31rem] md:flex-row">
                    @foreach ($comingSoon as $service)
                        <a href="#contact" data-service="{{ $service['name'] }}" data-reveal="card" class="group relative flex min-h-[18rem] flex-1 overflow-hidden border border-brand-border bg-brand-surface transition-[flex,background-color] duration-700 ease-out hover:bg-[#22262d] md:hover:flex-[1.65]">
                            <div class="absolute inset-0 opacity-20 transition-opacity duration-700 group-hover:opacity-45" aria-hidden="true">
                                <div class="absolute -right-20 -top-16 h-64 w-64 rounded-full border-[44px] border-brand-red"></div>
                                <div class="absolute bottom-8 right-8 h-28 w-28 border-[18px] border-brand-gold"></div>
                            </div>
                            <div class="relative z-10 mt-auto p-7 sm:p-9">
                                <p class="font-display text-6xl font-extrabold leading-none text-white/16">0{{ $loop->iteration }}</p>
                                <h4 class="mt-4 font-display text-3xl font-extrabold leading-none text-white sm:text-4xl">{{ $service['name'] }}</h4>
                                <p class="mt-4 max-w-lg text-sm leading-6 text-white/55">{{ $service['description'] }}</p>
                                <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-gold">Register interest <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endunless
    </div>
</section>

<section id="prices" class="scroll-mt-24 bg-brand-surface py-32 text-white sm:py-40 lg:py-52">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
        <div class="grid gap-8 border-b border-white/12 pb-12 lg:grid-cols-[1fr_0.7fr] lg:items-end">
            <h2 data-reveal="left" class="max-w-5xl font-display text-5xl font-extrabold leading-[0.9] sm:text-7xl lg:text-8xl">A useful number before you call.</h2>
            <p data-reveal class="max-w-xl text-base leading-7 text-white/60 lg:justify-self-end">{{ config('site.price_note') }}</p>
        </div>

        <div class="mt-2">
            @foreach ($activeServices as $service)
                <a href="#contact" data-service="{{ $service['name'] }}" data-reveal="line" class="price-row group grid gap-3 border-b border-white/12 py-7 transition-colors hover:bg-white/[0.04] sm:grid-cols-[4.5rem_1fr_auto] sm:items-center sm:px-4">
                    <span class="font-display text-sm font-bold text-white/35">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="font-display text-2xl font-extrabold leading-tight sm:text-4xl">{{ $service['name'] }}</span>
                    <span class="flex items-center justify-between gap-5 font-display text-lg font-bold text-brand-red sm:text-2xl">
                        {{ $service['price'] }}
                        <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

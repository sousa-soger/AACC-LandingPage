@php
    $activeServices = config('site.services.active');
    $comingSoon = config('site.services.coming_soon');
    $layout = [
        'lg:col-span-6 lg:row-span-2',
        'lg:col-span-3',
        'lg:col-span-3',
        'lg:col-span-6',
        'lg:col-span-4',
        'lg:col-span-4',
        'lg:col-span-4',
        'lg:col-span-12',
    ];
@endphp

<section id="services" class="relative scroll-mt-24 overflow-hidden bg-brand-black py-28 text-white sm:py-36 lg:py-44">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
        <div class="absolute left-1/2 top-32 h-[36rem] w-[36rem] -translate-x-1/2 rounded-full bg-brand-red/12 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal="left" class="max-w-5xl">
            <h2 class="font-display text-5xl font-extrabold leading-[0.9] tracking-normal text-white sm:text-6xl lg:text-7xl">
                Pick the job. See the range. Ask with context.
            </h2>
            <p class="mt-7 max-w-3xl text-lg leading-8 text-white/58">
                Customers can quickly see what the workshop handles and what common jobs may cost before they call, WhatsApp or submit the form.
            </p>
            <p class="mt-6 max-w-3xl text-sm leading-6 text-white/38">
                {{ config('site.price_note') }}
            </p>
        </div>

        <div class="mt-14 grid-flow-dense grid gap-4 sm:grid-cols-2 lg:auto-rows-[minmax(18rem,auto)] lg:grid-cols-12">
            @foreach ($activeServices as $service)
                <x-landing.service-card
                    :service="$service"
                    data-reveal="card"
                    class="{{ $layout[$loop->index] ?? 'lg:col-span-4' }}"
                />
            @endforeach
        </div>

        <div class="mt-24 lg:mt-32">
            <div data-reveal class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <h3 class="max-w-3xl font-display text-4xl font-extrabold leading-none text-white sm:text-5xl">
                    Next services customers are already asking about.
                </h3>
                <a href="#contact" class="btn-primary inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-black hover:bg-brand-gold">
                    Register interest
                </a>
            </div>

            <div class="horizontal-accordion flex flex-col gap-4 md:h-[32rem] md:flex-row">
                @foreach ($comingSoon as $service)
                    <a
                        href="#contact"
                        data-service="{{ $service['name'] }}"
                        data-reveal="card"
                        class="group relative min-h-[22rem] flex-1 overflow-hidden rounded-[1.7rem] border border-white/10 bg-white/[0.05] transition-all duration-700 ease-out md:hover:flex-[1.7]"
                    >
                        <img
                            src="https://picsum.photos/seed/{{ \Illuminate\Support\Str::slug($service['name']) }}/900/1200"
                            alt=""
                            class="absolute inset-0 h-full w-full object-cover opacity-34 grayscale contrast-125 transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/54 to-transparent"></div>
                        <div class="relative z-10 flex h-full flex-col justify-end p-6">
                            <p class="mb-4 w-fit rounded-full bg-brand-gold px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-brand-black">
                                {{ $service['price'] }}
                            </p>
                            <h4 class="font-display text-4xl font-extrabold leading-none text-white">{{ $service['name'] }}</h4>
                            <p class="mt-4 max-w-md text-sm leading-6 text-white/62">{{ $service['description'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

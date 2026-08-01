@props(['service'])

<article {{ $attributes->class('service-card group relative flex min-h-[34rem] flex-col overflow-hidden bg-brand-surface') }}>
    <div class="relative h-56 shrink-0 overflow-hidden sm:h-64">
        <img
            src="{{ asset($service['image']) }}"
            alt="{{ $service['image_alt'] }}"
            class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
            loading="lazy"
            decoding="async"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-brand-surface via-transparent to-brand-black/10" aria-hidden="true"></div>

        <div class="absolute left-5 top-5 flex h-12 w-12 items-center justify-center rounded-md border border-white/15 bg-brand-black/85 text-brand-red backdrop-blur-sm sm:left-7 sm:top-7">
            <x-icon.service :name="$service['icon']" class="h-7 w-7" />
        </div>
        <span class="absolute right-5 top-5 rounded-md bg-brand-red px-3 py-2 font-mono text-xs font-semibold text-white shadow-lg shadow-black/20 sm:right-7 sm:top-7">{{ $service['price'] }}</span>
    </div>

    <div class="relative z-10 flex flex-1 flex-col p-7 sm:p-9">
        <h3 class="max-w-2xl font-display text-3xl font-extrabold leading-[0.95] text-white sm:text-4xl">{{ $service['name'] }}</h3>
        <p class="mt-5 max-w-xl text-sm leading-6 text-white/60">{{ $service['description'] }}</p>
        <a href="#contact" data-service="{{ $service['name'] }}" class="mt-auto inline-flex items-center gap-2 pt-8 text-sm font-bold text-white transition-colors hover:text-brand-red">Ask about this <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span></a>
    </div>
</article>

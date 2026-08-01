@props(['service'])

<article {{ $attributes->class('service-card group relative flex min-h-[22rem] flex-col overflow-hidden bg-brand-surface p-7 transition-colors duration-500 hover:bg-[#22262d] sm:p-9') }}>
    <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full border-[32px] border-white/[0.035] transition duration-700 group-hover:scale-110 group-hover:border-brand-red/25" aria-hidden="true"></div>
    <div class="relative z-10 flex items-start justify-between gap-5">
        <div class="card-icon flex h-12 w-12 items-center justify-center text-brand-red">
            <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                @switch($service['icon'])
                    @case('wrench') <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" /> @break
                    @case('bolt') <path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" /> @break
                    @case('brake') <circle cx="12" cy="12" r="8" /><circle cx="12" cy="12" r="2.5" /><path d="M5 5 3 3M19 5l2-2M5 19l-2 2M19 19l2 2" /> @break
                    @case('alignment') <path d="M4 7h16m-4-3 3 3-3 3m4 7H4m4-3-3 3 3 3M7 12h10" /> @break
                    @case('tyre') <circle cx="12" cy="12" r="9" /><circle cx="12" cy="12" r="3" /><path d="M12 3v6m9 3h-6m-3 9v-6m-9-3h6" /> @break
                    @default <circle cx="12" cy="12" r="9" />
                @endswitch
            </svg>
        </div>
        <span class="font-display text-xl font-bold text-brand-gold">{{ $service['price'] }}</span>
    </div>

    <div class="relative z-10 mt-auto pt-16">
        <h3 class="max-w-2xl font-display text-3xl font-extrabold leading-[0.95] text-white sm:text-5xl">{{ $service['name'] }}</h3>
        <p class="mt-5 max-w-xl text-sm leading-6 text-white/55">{{ $service['description'] }}</p>
        <a href="#contact" data-service="{{ $service['name'] }}" class="mt-7 inline-flex items-center gap-2 text-sm font-bold text-white transition-colors hover:text-brand-gold">Ask about this <span aria-hidden="true">&rarr;</span></a>
    </div>
</article>

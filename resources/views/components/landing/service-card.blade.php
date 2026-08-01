@props([
    'service',
    'comingSoon' => false,
])

<article {{ $attributes->class([
    'service-card group relative flex h-full min-h-[17rem] flex-col overflow-hidden rounded-[1.6rem] border p-6 transition duration-500',
    'border-white/10 bg-white/[0.06] text-white hover:-translate-y-1.5 hover:border-brand-red/55 hover:bg-white/[0.09]' => ! $comingSoon,
    'border-dashed border-white/14 bg-white/[0.035] text-white/70 hover:border-brand-gold/60 hover:bg-white/[0.07]' => $comingSoon,
]) }}>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_10%,rgba(225,29,43,0.18),transparent_34%)] opacity-0 transition duration-700 group-hover:opacity-100" aria-hidden="true"></div>

    <div class="relative z-10 flex items-start justify-between gap-5">
        <div @class([
            'card-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl transition duration-500 group-hover:scale-105',
            'bg-brand-red text-white shadow-xl shadow-brand-red/20' => ! $comingSoon,
            'bg-brand-gold/15 text-brand-gold' => $comingSoon,
        ])>
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                @switch($service['icon'])
                    @case('wrench')
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                        @break
                    @case('engine')
                        <path d="M3 10h3l2-3h6l2 3h2a3 3 0 0 1 3 3v3h-3l-2 3H8l-2-3H3v-6Z" />
                        <path d="M8 10v6M16 10v6M11 7V4h3M5 13H2M22 13h-2" />
                        @break
                    @case('swap')
                        <path d="m17 2 4 4-4 4" />
                        <path d="M3 11v-1a4 4 0 0 1 4-4h14" />
                        <path d="m7 22-4-4 4-4" />
                        <path d="M21 13v1a4 4 0 0 1-4 4H3" />
                        @break
                    @case('tyre')
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="12" r="3" />
                        <path d="M12 3v6M21 12h-6M12 21v-6M3 12h6" />
                        @break
                    @case('alignment')
                        <path d="M4 7h16" />
                        <path d="m16 4 3 3-3 3" />
                        <path d="M20 17H4" />
                        <path d="m8 14-3 3 3 3" />
                        <path d="M7 12h10" />
                        @break
                    @case('car')
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2" />
                        <circle cx="7" cy="17" r="2" />
                        <path d="M9 17h6" />
                        <circle cx="17" cy="17" r="2" />
                        @break
                    @case('gauge')
                        <path d="m12 14 4-4" />
                        <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                        @break
                    @case('bolt')
                        <path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" />
                        @break
                    @case('brake')
                        <circle cx="12" cy="12" r="8" />
                        <circle cx="12" cy="12" r="2.5" />
                        <path d="M5 5 3 3M19 5l2-2M5 19l-2 2M19 19l2 2" />
                        @break
                    @default
                        <circle cx="12" cy="12" r="9" />
                @endswitch
            </svg>
        </div>

        <p @class([
            'rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.16em]',
            'bg-white text-brand-black' => ! $comingSoon,
            'bg-brand-gold/15 text-brand-gold' => $comingSoon,
        ])>
            {{ $service['price'] ?? ($comingSoon ? 'Soon' : 'Ask') }}
        </p>
    </div>

    <div class="relative z-10 mt-auto pt-9">
        <h3 class="font-display text-3xl font-extrabold leading-none tracking-normal text-white sm:text-4xl">
            {{ $service['name'] }}
        </h3>
        <p class="mt-4 max-w-xl text-sm leading-6 text-white/58">
            {{ $service['description'] }}
        </p>
        <p @class([
            'mt-6 inline-flex items-center gap-2 text-sm font-bold transition md:-translate-x-1 md:opacity-0 md:group-hover:translate-x-0 md:group-hover:opacity-100',
            'text-brand-red' => ! $comingSoon,
            'text-brand-gold' => $comingSoon,
        ]) aria-hidden="true">
            {{ $comingSoon ? 'Register interest' : 'Ask about this service' }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>
        </p>
    </div>

    <a
        href="#contact"
        data-service="{{ $service['name'] }}"
        class="absolute inset-0 z-20 rounded-[1.6rem]"
        aria-label="Enquire about {{ $service['name'] }}"
    ></a>
</article>

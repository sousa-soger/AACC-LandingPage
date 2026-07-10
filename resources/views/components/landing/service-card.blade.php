{{--
    One service card.

    Props:
      :service     one entry from config/site.php → 'services'
                   (array with 'name', 'description', 'icon')
      coming-soon  add this flag to render the muted style + gold badge

    The whole card is clickable via the stretched overlay link at the
    bottom: it goes to #contact, and app.js also pre-selects this service
    in the form dropdown (data-service attribute).

    The 'icon' value picks an SVG from the @switch below. To add a new
    icon, add a new @case with its <path> data (any 24x24 outline icon
    from https://lucide.dev works well).
--}}
@props([
    'service',
    'comingSoon' => false,
])

<div {{ $attributes->class([
    'group relative flex h-full flex-col overflow-hidden rounded-2xl border p-6',
    'service-card service-card-active card-sheen border-neutral-200 bg-white shadow-sm hover:-translate-y-1.5 hover:border-brand-red/40' => ! $comingSoon,
    'service-card card-sheen border-dashed border-neutral-300 bg-white/60 transition hover:border-brand-gold hover:bg-white' => $comingSoon,
]) }}>
    @if ($comingSoon)
        <span class="absolute right-4 top-4 rounded-full bg-brand-gold/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-gold-dark">
            Coming Soon
        </span>
    @else
        <span class="absolute right-4 top-4 rounded-full border border-brand-red/15 bg-brand-red/5 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
            Available now
        </span>
    @endif

    {{-- Icon (flips to solid red on hover for active services) --}}
    <div @class([
        'card-icon flex h-12 w-12 items-center justify-center rounded-xl transition-colors duration-300',
        'bg-brand-red/10 text-brand-red group-hover:bg-brand-red group-hover:text-white' => ! $comingSoon,
        'bg-neutral-200/70 text-neutral-400 group-hover:bg-brand-gold/20 group-hover:text-brand-gold-dark' => $comingSoon,
    ])>
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            @switch($service['icon'])
                @case('wrench')
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                    @break
                @case('engine')
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                    <circle cx="12" cy="12" r="3" />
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
                    <path d="M4 6h16" />
                    <path d="m16 3 3 3-3 3" />
                    <path d="M20 18H4" />
                    <path d="m8 15-3 3 3 3" />
                    <circle cx="12" cy="12" r="3" />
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
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                    @break
                @default
                    <circle cx="12" cy="12" r="9" />
            @endswitch
        </svg>
    </div>

    <h4 @class([
        'mt-4 pr-24 font-display text-2xl font-semibold uppercase tracking-wide',
        'text-brand-black' => ! $comingSoon,
        'text-neutral-500' => $comingSoon,
    ])>
        {{ $service['name'] }}
    </h4>

    <p @class([
        'mt-2 text-sm leading-relaxed',
        'text-neutral-600' => ! $comingSoon,
        'text-neutral-400' => $comingSoon,
    ])>
        {{ $service['description'] }}
    </p>

    {{-- Call-to-action hint: always visible on touch screens, slides in
         on hover where a pointer exists --}}
    <p @class([
        'mt-auto flex items-center gap-1.5 pt-5 text-sm font-semibold transition duration-300 md:-translate-x-1 md:opacity-0 md:group-hover:translate-x-0 md:group-hover:opacity-100',
        'text-brand-red' => ! $comingSoon,
        'text-brand-gold-dark' => $comingSoon,
    ]) aria-hidden="true">
        {{ $comingSoon ? 'Register interest' : 'Enquire now' }}
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>
    </p>

    {{-- Stretched link: makes the entire card clickable. Scrolls to the
         form; app.js also pre-selects this service in the dropdown. --}}
    <a
        href="#contact"
        data-service="{{ $service['name'] }}"
        class="absolute inset-0 rounded-2xl"
        aria-label="Enquire about {{ $service['name'] }}"
    ></a>
</div>

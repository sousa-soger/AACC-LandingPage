{{--
    Floating WhatsApp button (bottom-right).

    app.js shows it once the visitor scrolls past the hero, and hides it
    again while the contact section is on screen (that section already has
    its own WhatsApp buttons). The pulsing ring is CSS-only (.fab-pulse)
    and switches off for reduced-motion visitors.
--}}
@php
    $primary = config('site.contacts.0');
    $whatsappUrl = 'https://wa.me/'.preg_replace('/\D+/', '', $primary['phone'])
        .'?text='.rawurlencode(config('site.whatsapp_prefill'));
@endphp

<a
    id="whatsapp-fab"
    href="{{ $whatsappUrl }}"
    target="_blank"
    rel="noopener"
    aria-label="Chat with us on WhatsApp"
    class="fab-pulse pointer-events-none fixed bottom-5 right-5 z-40 flex h-14 w-14 translate-y-3 items-center justify-center rounded-full bg-[#25d366] text-brand-black opacity-0 shadow-xl shadow-black/25 transition-all duration-300 hover:scale-105 data-visible:pointer-events-auto data-visible:translate-y-0 data-visible:opacity-100"
>
    <x-icon.whatsapp class="h-7 w-7" />
</a>

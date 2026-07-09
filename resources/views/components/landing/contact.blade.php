{{--
    Contact — two halves:
      a) Inquiry/booking form → POSTs to route('inquiry.store')
         (validated by app/Http/Requests/StoreInquiryRequest.php,
          handled by app/Http/Controllers/InquiryController.php)
      b) Contact details: address, email, hours, call/WhatsApp buttons,
         socials and the embedded Google Map — all from config/site.php.

    Micro-interactions: labels light up red while their field is focused
    (.form-field, app.css), the submit button shows a spinner while
    sending (app.js), the success tick draws itself in, and the card
    shakes once if validation failed (.shake-once).
--}}
@php
    $address = config('site.address');

    // Shared Tailwind classes for the form inputs, so they all match.
    $inputClasses = 'mt-1.5 w-full rounded-lg border border-neutral-300 bg-white px-4 py-2.5 text-neutral-900 placeholder:text-neutral-400 transition focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/20';
@endphp

<section id="contact" class="scroll-mt-20 bg-white py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="max-w-2xl">
            <p data-reveal="line" class="text-sm font-bold uppercase tracking-[0.2em] text-brand-red">Get in touch</p>
            <h2 data-reveal class="mt-2 font-display text-4xl font-bold uppercase tracking-wide text-brand-black sm:text-5xl">
                Book Your Service
            </h2>
            <p data-reveal class="mt-4 text-neutral-600">
                Send us an inquiry and we'll get back to you — or just call / WhatsApp us directly.
            </p>
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-2 lg:gap-16">

            {{-- ─────────────── a) Inquiry / booking form ─────────────── --}}
            <div data-reveal="left" @class([
                'rounded-2xl border border-neutral-200 bg-neutral-50 p-6 shadow-sm sm:p-8',
                'shake-once' => $errors->any(), // one quick shake when validation failed
            ])>

                {{-- Success message (set by InquiryController after saving) --}}
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path class="check-draw" d="m9 12 2 2 4-4" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('inquiry.store') }}" id="inquiry-form">
                    @csrf

                    {{-- Honeypot spam trap: invisible to humans; bots that fill
                         it in are silently ignored by InquiryController. --}}
                    <div class="hidden" aria-hidden="true">
                        <label>Leave this field empty
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </label>
                    </div>

                    <div class="space-y-5">
                        {{-- Name --}}
                        <div class="form-field">
                            <label for="name" class="block text-sm font-semibold text-brand-black">Name</label>
                            <input
                                type="text" id="name" name="name" required
                                value="{{ old('name') }}"
                                placeholder="Your name"
                                class="{{ $inputClasses }} @error('name') border-red-500 @enderror"
                            >
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="form-field">
                            <label for="phone" class="block text-sm font-semibold text-brand-black">Phone Number</label>
                            <input
                                type="tel" id="phone" name="phone" required
                                value="{{ old('phone') }}"
                                placeholder="e.g. +60 10-977 7289"
                                class="{{ $inputClasses }} @error('phone') border-red-500 @enderror"
                            >
                            @error('phone')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Service dropdown — options come from config/site.php,
                             the same source the server-side validation uses. --}}
                        <div class="form-field">
                            <label for="service" class="block text-sm font-semibold text-brand-black">Service Interested In</label>
                            <select
                                id="service" name="service" required
                                class="{{ $inputClasses }} @error('service') border-red-500 @enderror"
                            >
                                <option value="" disabled @selected(! old('service'))>Select a service…</option>

                                <optgroup label="Available Now">
                                    @foreach (config('site.services.active') as $service)
                                        <option value="{{ $service['name'] }}" @selected(old('service') === $service['name'])>
                                            {{ $service['name'] }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="Coming Soon — register your interest">
                                    @foreach (config('site.services.coming_soon') as $service)
                                        <option value="{{ $service['name'] }}" @selected(old('service') === $service['name'])>
                                            {{ $service['name'] }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <option value="{{ config('site.other_service_option') }}" @selected(old('service') === config('site.other_service_option'))>
                                    {{ config('site.other_service_option') }}
                                </option>
                            </select>
                            @error('service')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Message / notes (optional) --}}
                        <div class="form-field">
                            <label for="message" class="block text-sm font-semibold text-brand-black">
                                Message / Notes <span class="font-normal text-neutral-400">(optional)</span>
                            </label>
                            <textarea
                                id="message" name="message" rows="4"
                                placeholder="Car model, what you need done, preferred date & time…"
                                class="{{ $inputClasses }} @error('message') border-red-500 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit — label swaps for a spinner while sending (app.js) --}}
                        <button
                            type="submit"
                            class="btn-primary btn-submit w-full rounded-full bg-brand-red px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-brand-red/25 hover:bg-brand-red-dark"
                        >
                            <span class="btn-label">Send Inquiry</span>
                            <span class="btn-spinner items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" />
                                </svg>
                                Sending…
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- ─────────────── b) Contact details ─────────────── --}}
            <div data-reveal="right" class="space-y-8">

                {{-- Address --}}
                <div class="flex gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" /></svg>
                    </span>
                    <div>
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-brand-black">Visit Us</h3>
                        <p class="mt-1 text-sm leading-relaxed text-neutral-600">
                            {{ config('site.name') }},<br>
                            {{ $address['line1'] }},<br>
                            {{ $address['line2'] }},<br>
                            {{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="flex gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" /></svg>
                    </span>
                    <div>
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-brand-black">Email</h3>
                        <a href="mailto:{{ config('site.email') }}" class="mt-1 inline-block text-sm text-neutral-600 underline-offset-4 transition hover:text-brand-red hover:underline">
                            {{ config('site.email') }}
                        </a>
                    </div>
                </div>

                {{-- Business hours --}}
                <div class="flex gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" /></svg>
                    </span>
                    <div>
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-brand-black">Business Hours</h3>
                        <dl class="mt-1 space-y-1 text-sm text-neutral-600">
                            @foreach (config('site.hours') as $slot)
                                <div class="flex gap-3">
                                    <dt class="w-40 shrink-0">{{ $slot['days'] }}</dt>
                                    <dd @class(['font-medium', 'text-brand-red' => $slot['time'] === 'Closed'])>{{ $slot['time'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>

                {{-- Call / WhatsApp buttons for each person in config --}}
                <div>
                    <h3 class="font-display text-xl font-semibold uppercase tracking-wide text-brand-black">Call or WhatsApp</h3>
                    <div class="mt-3 space-y-3">
                        @foreach (config('site.contacts') as $person)
                            @php
                                // tel: keeps the "+60…" format; wa.me needs digits only.
                                $waLink = 'https://wa.me/'.preg_replace('/\D+/', '', $person['phone'])
                                    .'?text='.rawurlencode(config('site.whatsapp_prefill'));
                            @endphp
                            <div class="flex flex-col gap-3 rounded-xl border border-neutral-200 p-4 transition hover:border-neutral-300 hover:shadow-sm sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-brand-black">{{ $person['name'] }}</p>
                                    <p class="text-sm text-neutral-500">{{ $person['phone'] }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <a
                                        href="tel:{{ $person['phone'] }}"
                                        class="ring-on-hover inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2 text-sm font-semibold text-brand-black transition hover:border-brand-red hover:text-brand-red"
                                    >
                                        <x-icon.phone class="h-4 w-4" />
                                        Call
                                    </a>
                                    <a
                                        href="{{ $waLink }}" target="_blank" rel="noopener"
                                        class="btn-primary inline-flex items-center gap-2 rounded-full bg-[#25d366] px-4 py-2 text-sm font-semibold text-brand-black hover:bg-[#1fb457]"
                                    >
                                        <x-icon.whatsapp class="h-4 w-4" />
                                        WhatsApp
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Social icons (links are '#' placeholders until the
                     accounts exist — update them in config/site.php) --}}
                <div class="flex items-center gap-3">
                    <a href="{{ config('site.socials.instagram') }}" aria-label="Instagram"
                       class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 text-neutral-500 transition hover:-translate-y-0.5 hover:border-brand-gold-dark hover:text-brand-gold-dark">
                        <x-icon.instagram class="h-5 w-5" />
                    </a>
                    <a href="{{ config('site.socials.facebook') }}" aria-label="Facebook"
                       class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 text-neutral-500 transition hover:-translate-y-0.5 hover:border-brand-gold-dark hover:text-brand-gold-dark">
                        <x-icon.facebook class="h-5 w-5" />
                    </a>
                    <span class="text-sm text-neutral-400">Socials launching soon — follow us!</span>
                </div>

                {{-- Embedded Google Map --}}
                <div class="overflow-hidden rounded-2xl border border-neutral-200 shadow-sm">
                    <iframe
                        src="{{ config('site.map_embed_url') }}"
                        title="Map showing the location of {{ config('site.name') }}"
                        class="h-72 w-full"
                        style="border:0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

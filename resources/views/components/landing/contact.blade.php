@php
    $address = config('site.address');
    $inputClasses = 'mt-2 w-full rounded-2xl border border-neutral-300 bg-white px-4 py-3 text-brand-black placeholder:text-neutral-400 transition focus:border-brand-red focus:outline-none focus:ring-4 focus:ring-brand-red/15';
@endphp

<section id="contact" class="relative scroll-mt-24 overflow-hidden bg-white py-28 text-brand-black sm:py-36 lg:py-44">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-brand-red/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-brand-gold/20 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16">
            <div data-reveal="left">
                <h2 class="max-w-3xl font-display text-5xl font-extrabold leading-[0.9] tracking-normal text-brand-black sm:text-6xl lg:text-7xl">
                    Ask for the right service before you arrive.
                </h2>
                <p class="mt-7 max-w-2xl text-lg leading-8 text-neutral-600">
                    Share your car model, symptoms and preferred time. The team can reply by phone or WhatsApp with the next step and a clearer estimate.
                </p>

                <div class="mt-10 space-y-4">
                    @foreach (config('site.contacts') as $person)
                        @php
                            $waLink = 'https://wa.me/' . preg_replace('/\D+/', '', $person['phone'])
                                . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
                        @endphp
                        <div class="flex flex-col gap-4 rounded-[1.5rem] border border-neutral-200 bg-neutral-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-display text-2xl font-extrabold leading-none text-brand-black">{{ $person['name'] }}</p>
                                <p class="mt-1 text-sm text-neutral-500">{{ $person['phone'] }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="tel:{{ $person['phone'] }}" class="ring-on-hover inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2 text-sm font-bold text-brand-black transition hover:border-brand-red hover:text-brand-red">
                                    <x-icon.phone class="h-4 w-4" />
                                    Call
                                </a>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center gap-2 rounded-full bg-[#25d366] px-4 py-2 text-sm font-bold text-brand-black hover:bg-[#1fb457]">
                                    <x-icon.whatsapp class="h-4 w-4" />
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    <div class="rounded-[1.5rem] border border-neutral-200 bg-white p-6">
                        <h3 class="font-display text-2xl font-extrabold leading-none">Visit the workshop</h3>
                        <p class="mt-4 text-sm leading-6 text-neutral-600">
                            {{ config('site.name') }}<br>
                            {{ $address['line1'] }}<br>
                            {{ $address['line2'] }}<br>
                            {{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}
                        </p>
                    </div>
                    <div class="rounded-[1.5rem] border border-neutral-200 bg-white p-6">
                        <h3 class="font-display text-2xl font-extrabold leading-none">Hours and socials</h3>
                        <div class="mt-4 space-y-1 text-sm text-neutral-600">
                            @foreach (config('site.hours') as $slot)
                                <p>{{ $slot['days'] }}: <span class="font-semibold text-brand-black">{{ $slot['time'] }}</span></p>
                            @endforeach
                        </div>
                        <div class="mt-5 flex gap-3">
                            <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:-translate-y-0.5 hover:border-brand-red hover:text-brand-red">
                                <x-icon.instagram class="h-5 w-5" />
                            </a>
                            <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 text-neutral-600 transition hover:-translate-y-0.5 hover:border-brand-red hover:text-brand-red">
                                <x-icon.facebook class="h-5 w-5" />
                            </a>
                        </div>
                    </div>
                </div>

                <div data-scale-media class="mt-6 overflow-hidden rounded-[1.5rem] border border-neutral-200 shadow-xl shadow-neutral-900/10">
                    <iframe
                        src="{{ config('site.map_embed_url') }}"
                        title="Map showing the location of {{ config('site.name') }}"
                        class="h-80 w-full"
                        style="border:0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>

            <div data-reveal="right" @class([
                'rounded-[2rem] border border-neutral-200 bg-neutral-50 p-5 shadow-2xl shadow-neutral-900/10 sm:p-8 lg:sticky lg:top-28 lg:self-start',
                'shake-once' => $errors->any(),
            ])>
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="font-display text-4xl font-extrabold leading-none text-brand-black">Send an inquiry</h3>
                <p class="mt-3 text-sm leading-6 text-neutral-600">A short message is enough. Add your car model if you know it.</p>

                <form method="POST" action="{{ route('inquiry.store') }}" id="inquiry-form" class="mt-8">
                    @csrf

                    <div class="hidden" aria-hidden="true">
                        <label>Leave this field empty
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </label>
                    </div>

                    <div class="space-y-5">
                        <div class="form-field">
                            <label for="name" class="block text-sm font-bold text-brand-black">Name</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="Your name" class="{{ $inputClasses }} @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="phone" class="block text-sm font-bold text-brand-black">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}" placeholder="e.g. +60 10-977 7289" class="{{ $inputClasses }} @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="service" class="block text-sm font-bold text-brand-black">Service Interested In</label>
                            <select id="service" name="service" required class="{{ $inputClasses }} @error('service') border-red-500 @enderror">
                                <option value="" disabled @selected(! old('service'))>Select a service...</option>

                                <optgroup label="Available Now">
                                    @foreach (config('site.services.active') as $service)
                                        <option value="{{ $service['name'] }}" @selected(old('service') === $service['name'])>
                                            {{ $service['name'] }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="Coming Soon - register your interest">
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

                        <div class="form-field">
                            <label for="message" class="block text-sm font-bold text-brand-black">
                                Message / Notes <span class="font-medium text-neutral-400">(optional)</span>
                            </label>
                            <textarea id="message" name="message" rows="4" placeholder="Car model, service needed, preferred date and time..." class="{{ $inputClasses }} @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary btn-submit w-full rounded-full bg-brand-red px-6 py-4 text-base font-bold text-white shadow-xl shadow-brand-red/25 hover:bg-brand-red-dark">
                            <span class="btn-label">Send Inquiry</span>
                            <span class="btn-spinner items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" />
                                </svg>
                                Sending...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

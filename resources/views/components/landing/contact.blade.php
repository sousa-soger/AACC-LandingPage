@php
    $address = config('site.address');
    $inputClasses = 'mt-2 w-full rounded-md border border-brand-border bg-brand-black px-4 py-3.5 text-white placeholder:text-white/35 transition focus:border-brand-red focus:outline-none focus:ring-4 focus:ring-brand-red/10';
@endphp

<section id="contact" class="relative scroll-mt-24 overflow-hidden bg-brand-black py-32 text-white sm:py-40 lg:py-52">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
        <div class="border-b border-brand-border pb-14 text-center">
            <h2 data-reveal class="mx-auto max-w-6xl font-display text-5xl font-extrabold leading-[0.88] sm:text-7xl lg:text-8xl">Tell us what the car is doing.</h2>
            <p data-reveal class="mx-auto mt-8 max-w-2xl text-lg leading-8 text-white/60">A short message is enough. Include the model, symptoms and your preferred day so the team can suggest the right next step.</p>
        </div>

        <div class="grid gap-16 py-16 lg:grid-cols-[0.84fr_1.16fr] lg:gap-24">
            <div data-reveal="left">
                <h3 class="font-display text-4xl font-extrabold leading-none">Talk directly to the workshop.</h3>
                <div class="mt-10 border-t border-brand-border">
                    @foreach (config('site.contacts') as $person)
                        @php
                            $waLink = 'https://wa.me/' . preg_replace('/\D+/', '', $person['phone']) . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
                        @endphp
                        <div class="grid gap-4 border-b border-brand-border py-6 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div>
                                <p class="font-display text-2xl font-extrabold">{{ $person['name'] }}</p>
                                <p class="mt-1 text-sm text-white/50">{{ $person['phone'] }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="tel:{{ $person['phone'] }}" class="ring-on-hover flex h-11 w-11 items-center justify-center rounded-md border border-brand-border text-white transition hover:border-brand-red hover:text-brand-red" aria-label="Call {{ $person['name'] }}"><x-icon.phone class="h-4 w-4" /></a>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center gap-2 rounded-md bg-[#25d366] px-4 py-2 text-sm font-bold text-brand-black hover:bg-[#1fb457]"><x-icon.whatsapp class="h-4 w-4" /> WhatsApp</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 grid gap-8 sm:grid-cols-2">
                    <div>
                        <h4 class="font-display text-xl font-extrabold">Visit</h4>
                        <p class="mt-3 text-sm leading-6 text-white/58">{{ $address['line1'] }}<br>{{ $address['line2'] }}<br>{{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}</p>
                    </div>
                    <div>
                        <h4 class="font-display text-xl font-extrabold">Opening hours</h4>
                        <div class="mt-3 text-sm leading-6 text-white/58">
                            @foreach (config('site.hours') as $slot)
                                <p>{{ $slot['days'] }}<br><strong class="text-white">{{ $slot['time'] }}</strong></p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex gap-3">
                    <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-11 w-11 items-center justify-center rounded-md border border-brand-border transition hover:border-brand-red hover:bg-brand-red hover:text-white"><x-icon.instagram class="h-5 w-5" /></a>
                    <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-11 w-11 items-center justify-center rounded-md border border-brand-border transition hover:border-brand-red hover:bg-brand-red hover:text-white"><x-icon.facebook class="h-5 w-5" /></a>
                </div>
            </div>

            <div data-reveal="right" @class(['rounded-2xl border border-brand-border border-t-4 border-t-brand-red bg-brand-surface p-6 shadow-[0_28px_70px_rgba(153,0,15,0.14)] sm:p-10', 'shake-once' => $errors->any()])>
                @if (session('success'))
                    <div class="mb-6 border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800" role="status">{{ session('success') }}</div>
                @endif

                <div class="flex items-end justify-between gap-5">
                    <div>
                        <h3 class="font-display text-4xl font-extrabold leading-none">Send an inquiry</h3>
                        <p class="mt-3 text-sm leading-6 text-white/55">The workshop can reply by phone or WhatsApp.</p>
                    </div>
                    <span class="hidden font-display text-6xl font-extrabold text-white/8 sm:block">AACC</span>
                </div>

                <form method="POST" action="{{ route('inquiry.store') }}" id="inquiry-form" class="mt-9">
                    @csrf
                    <div class="hidden" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="form-field">
                            <label for="name" class="block text-sm font-bold">Name</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="Your name" class="{{ $inputClasses }} @error('name') border-red-500 @enderror">
                            @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="phone" class="block text-sm font-bold">Phone number</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}" placeholder="+60 10-977 7289" class="{{ $inputClasses }} @error('phone') border-red-500 @enderror">
                            @error('phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="form-field mt-5">
                        <label for="service" class="block text-sm font-bold">Service</label>
                        <select id="service" name="service" required class="{{ $inputClasses }} @error('service') border-red-500 @enderror">
                            <option value="" disabled @selected(! old('service'))>Choose the closest service</option>
                            <optgroup label="Available now">
                                @foreach (config('site.services.active') as $service)
                                    <option value="{{ $service['name'] }}" @selected(old('service') === $service['name'])>{{ $service['name'] }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Coming soon">
                                @foreach (config('site.services.coming_soon') as $service)
                                    <option value="{{ $service['name'] }}" @selected(old('service') === $service['name'])>{{ $service['name'] }}</option>
                                @endforeach
                            </optgroup>
                            <option value="{{ config('site.other_service_option') }}" @selected(old('service') === config('site.other_service_option'))>{{ config('site.other_service_option') }}</option>
                        </select>
                        @error('service')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field mt-5">
                        <label for="message" class="block text-sm font-bold">Car model and symptoms <span class="font-medium text-white/40">(optional)</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="Example: 2018 Myvi, vibration above 80 km/h, Saturday morning preferred..." class="{{ $inputClasses }} @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary btn-submit mt-6 inline-flex w-full min-h-14 items-center justify-center rounded-md bg-brand-red px-6 py-4 text-base font-bold text-white hover:bg-brand-red-dark">
                        <span class="btn-label">Send inquiry</span>
                        <span class="btn-spinner items-center justify-center gap-2"><svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" /></svg>Sending...</span>
                    </button>
                </form>
            </div>
        </div>

        <div data-scale-media class="overflow-hidden border border-brand-border bg-brand-surface p-2">
            <iframe src="{{ config('site.map_embed_url') }}" title="Map showing {{ config('site.name') }}" class="h-[25rem] w-full grayscale" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

@php
    $address = config('site.address');
    $inputClasses = 'mt-2 w-full rounded-md border border-brand-black/15 bg-brand-paper px-4 py-3.5 text-brand-black placeholder:text-brand-black/35 transition hover:border-brand-black/30 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10';
@endphp

<section id="contact" class="relative scroll-mt-24 overflow-hidden bg-brand-paper py-32 text-brand-black sm:py-40 lg:py-52">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
        <div class="grid gap-8 border-y border-brand-black/15 py-10 lg:grid-cols-[minmax(0,1fr)_24rem] lg:items-end">
            <h2 data-reveal class="max-w-5xl font-display text-5xl font-extrabold leading-[0.88] sm:text-7xl lg:text-8xl">Tell us what the car is doing.</h2>
            <p data-reveal class="max-w-xl text-lg leading-8 text-brand-black/60 lg:pb-1">Share the model, symptoms and your preferred day. The team will suggest the clearest next step before you drive over.</p>
        </div>

        <div class="grid gap-16 py-20 lg:grid-cols-[minmax(0,0.82fr)_minmax(32rem,1.18fr)] lg:gap-24">
            <div data-reveal="left" class="lg:pt-4">
                <div class="flex items-end justify-between gap-5">
                    <h3 class="max-w-sm font-display text-4xl font-extrabold leading-none">Speak to the workshop directly.</h3>
                </div>
                <p class="mt-5 max-w-md text-sm leading-6 text-brand-black/55">For the fastest response, call during opening hours or start a WhatsApp chat with either contact.</p>

                <div class="mt-10 border-t border-brand-black/15">
                    @foreach (config('site.contacts') as $person)
                        @php
                            $waLink = 'https://wa.me/' . preg_replace('/\D+/', '', $person['phone']) . '?text=' . rawurlencode(config('site.whatsapp_prefill'));
                        @endphp
                        <div class="group grid gap-5 border-b border-brand-black/15 py-7 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div>
                                <p class="font-display text-2xl font-extrabold transition-colors group-hover:text-brand-red">{{ $person['name'] }}</p>
                                <a href="tel:{{ $person['phone'] }}" class="mt-1 inline-block font-mono text-sm text-brand-black/50 transition hover:text-brand-red">{{ $person['phone'] }}</a>
                            </div>
                            <div class="flex gap-2">
                                <a href="tel:{{ $person['phone'] }}" class="ring-on-hover flex h-11 w-11 items-center justify-center rounded-md border border-brand-black/20 text-brand-black transition hover:border-brand-red hover:bg-white hover:text-brand-red" aria-label="Call {{ $person['name'] }}"><x-icon.phone class="h-4 w-4" /></a>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-primary inline-flex min-h-11 items-center gap-2 rounded-md bg-[#25d366] px-4 py-2 text-sm font-bold text-brand-black hover:bg-[#1fb457]"><x-icon.whatsapp class="h-4 w-4" /> WhatsApp</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 grid gap-9 border-b border-brand-black/15 pb-10 sm:grid-cols-2">
                    <div>
                        <h4 class="font-mono text-xs font-semibold uppercase text-brand-red">Workshop address</h4>
                        <p class="mt-4 text-sm leading-6 text-brand-black/60">{{ $address['line1'] }}<br>{{ $address['line2'] }}<br>{{ $address['postcode'] }} {{ $address['city'] }}, {{ $address['state'] }}</p>
                    </div>
                    <div>
                        <h4 class="font-mono text-xs font-semibold uppercase text-brand-red">Opening hours</h4>
                        <div class="mt-4 space-y-3 text-sm leading-6 text-brand-black/60">
                            @foreach (config('site.hours') as $slot)
                                <p><span class="block">{{ $slot['days'] }}</span><strong class="text-brand-black">{{ $slot['time'] }}</strong></p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center gap-3">
                    <span class="mr-2 font-mono text-xs font-semibold uppercase text-brand-black/45">Follow recent work</span>
                    <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-11 w-11 items-center justify-center rounded-md border border-brand-black/20 transition hover:border-brand-red hover:bg-brand-red hover:text-white"><x-icon.instagram class="h-5 w-5" /></a>
                    <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-11 w-11 items-center justify-center rounded-md border border-brand-black/20 transition hover:border-brand-red hover:bg-brand-red hover:text-white"><x-icon.facebook class="h-5 w-5" /></a>
                </div>
            </div>

            <div data-reveal="right" @class(['rounded-lg border border-brand-black/10 border-t-4 border-t-brand-red bg-white p-6 text-brand-black shadow-[0_28px_70px_rgba(153,0,15,0.12)] sm:p-10 lg:p-12', 'shake-once' => $errors->any()])>
                @if (session('success'))
                    <div class="mb-8 border-l-4 border-green-600 bg-green-50 p-4 text-sm font-medium text-green-800" role="status">{{ session('success') }}</div>
                @endif

                <div class="border-b border-brand-black/12 pb-7">
                    <h3 class="font-display text-4xl font-extrabold leading-none sm:text-5xl">Send an inquiry</h3>
                    <p class="mt-4 max-w-xl text-sm leading-6 text-brand-black/55">Your message is sent to the workshop team. They can reply by phone or WhatsApp.</p>
                </div>

                <form method="POST" action="{{ route('inquiry.store') }}" id="inquiry-form" class="mt-8">
                    @csrf
                    <div class="hidden" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="form-field">
                            <label for="name" class="block text-sm font-bold">Name</label>
                            <input type="text" id="name" name="name" required autocomplete="name" value="{{ old('name') }}" placeholder="Your name" class="{{ $inputClasses }} @error('name') border-red-500 @enderror">
                            @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="phone" class="block text-sm font-bold">Phone number</label>
                            <input type="tel" id="phone" name="phone" required autocomplete="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="+60 10-977 7289" class="{{ $inputClasses }} @error('phone') border-red-500 @enderror">
                            @error('phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="form-field mt-5">
                        <label for="service" class="block text-sm font-bold">Service needed</label>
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
                        <label for="message" class="block text-sm font-bold">Car model and symptoms <span class="font-medium text-brand-black/40">(optional)</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="Example: 2018 Myvi, vibration above 80 km/h, Saturday morning preferred..." class="{{ $inputClasses }} resize-y @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary btn-submit mt-7 inline-flex min-h-14 w-full items-center justify-center rounded-md bg-brand-red px-6 py-4 text-base font-bold text-white hover:bg-brand-red-dark">
                        <span class="btn-label">Send inquiry to the workshop</span>
                        <span class="btn-spinner items-center justify-center gap-2"><svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" /></svg>Sending...</span>
                    </button>
                    <p class="mt-4 text-center text-xs leading-5 text-brand-black/42">No payment is required. This form only starts a conversation with the workshop.</p>
                </form>
            </div>
        </div>

        <div data-scale-media class="overflow-hidden rounded-lg border border-brand-border bg-brand-surface p-2">
            <div class="flex flex-col gap-2 bg-brand-black px-5 py-4 text-white sm:flex-row sm:items-center sm:justify-between">
                <p class="font-display text-lg font-bold">Find Advance Auto Care Centre</p>
                <p class="font-mono text-xs text-white/55">Desa Ilmu Commercial Centre, Kota Samarahan</p>
            </div>
            <iframe src="{{ config('site.map_embed_url') }}" title="Map showing {{ config('site.name') }}" class="h-[22rem] w-full sm:h-[26rem]" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

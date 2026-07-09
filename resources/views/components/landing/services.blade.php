{{--
    Services — two groups read from config/site.php:
      'active'      → "Our Services" cards
      'coming_soon' → muted cards with a gold "Coming Soon" badge
    Add/edit services in the config; the cards render automatically.

    Every card is clickable: it scrolls to the contact form and pre-selects
    that service in the dropdown (see the overlay link in service-card and
    the handler in app.js). data-reveal attributes drive the scroll-in
    animations.
--}}
<section id="services" class="scroll-mt-20 bg-neutral-50 py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section heading --}}
        <div class="max-w-2xl">
            <p data-reveal="line" class="text-sm font-bold uppercase tracking-[0.2em] text-brand-red">What we do</p>
            <h2 data-reveal class="mt-2 font-display text-4xl font-bold uppercase tracking-wide text-brand-black sm:text-5xl">
                Our Services
            </h2>
            <p data-reveal class="mt-4 text-neutral-600">
                Everyday car care done properly — with serious work under the hood when you need it.
                Tap a service to enquire about it.
            </p>
        </div>

        {{-- Active services --}}
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('site.services.active') as $service)
                <x-landing.service-card :service="$service" data-reveal="card" />
            @endforeach
        </div>

        {{-- Coming soon group --}}
        <div data-reveal class="mt-16 flex items-center gap-4">
            <h3 class="font-display text-3xl font-bold uppercase tracking-wide text-neutral-700">
                Coming Soon
            </h3>
            <span class="h-px flex-1 bg-neutral-200" aria-hidden="true"></span>
        </div>
        <p data-reveal class="mt-2 max-w-2xl text-sm text-neutral-500">
            Performance services we're gearing up to launch — tap one to register your interest.
        </p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('site.services.coming_soon') as $service)
                <x-landing.service-card :service="$service" coming-soon data-reveal="card" />
            @endforeach
        </div>
    </div>
</section>

{{--
    About / Why Us — short trust-building section.
    ✏️ EDIT ME: the blurb and the three selling points below are
    placeholder copy — rewrite them in your own words any time.

    Motion: heading/blurb reveal from the left, the three points from the
    right, and each gold checkmark draws itself in (.check-draw, app.css).
--}}
<section id="about" class="texture-noise relative scroll-mt-20 overflow-hidden bg-brand-black py-16 text-white sm:py-24">

    {{-- Soft decorative glows (visual only) --}}
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div data-parallax="-30" class="anim-drift absolute -right-24 top-0 h-72 w-72 rounded-full bg-brand-red/15 blur-3xl"></div>
        <div data-parallax="20" class="anim-drift-slow absolute -left-16 bottom-0 h-64 w-64 rounded-full bg-brand-gold/[0.07] blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid lg:grid-cols-2 lg:px-8">

        <div>
            <p data-reveal="line" class="text-sm font-bold uppercase tracking-[0.2em] text-brand-gold">Why choose us</p>
            <h2 data-reveal="left" class="mt-2 font-display text-4xl font-bold uppercase tracking-wide sm:text-5xl">
                Built on trust,<br>driven by <span class="text-brand-red">performance</span>
            </h2>

            <p data-reveal="left" class="mt-6 leading-relaxed text-neutral-300">
                At Advance Auto Care Centre, we treat every car like our own. Our experienced
                team combines honest, everyday car care with a genuine passion for performance —
                so whether it's a routine service or your next build, you're in good hands.
            </p>
        </div>

        {{-- Three quick selling points --}}
        <ul class="mt-10 space-y-6 lg:mt-0">
            @foreach ([
                ['title' => 'Experienced Mechanics',        'text' => 'Skilled hands with years of workshop experience across all makes and models.'],
                ['title' => 'Honest, Upfront Service',      'text' => 'Clear explanations and fair quotes before any work begins — no surprises.'],
                ['title' => 'Quality Parts & Workmanship',  'text' => 'We only fit parts we would put in our own cars. No shortcuts.'],
            ] as $point)
                <li data-reveal="right" class="flex gap-4 rounded-2xl border border-white/10 bg-brand-surface p-5 transition-colors duration-300 hover:border-brand-gold/40">
                    {{-- Gold check icon — the tick stroke draws itself when revealed --}}
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-gold/15 text-brand-gold" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path class="check-draw" d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-display text-xl font-semibold uppercase tracking-wide">{{ $point['title'] }}</h3>
                        <p class="mt-1 text-sm text-neutral-400">{{ $point['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

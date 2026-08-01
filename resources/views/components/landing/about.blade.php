@php
    $proofPoints = config('site.proof_points');
    $showcase = config('site.workshop_showcase');
@endphp

<section id="workshop" data-pin-section class="relative scroll-mt-24 overflow-hidden bg-brand-black py-32 text-white sm:py-40 lg:py-52">
    <div class="mx-auto grid max-w-[90rem] gap-16 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:gap-20 lg:px-10">
        <div data-pin-title class="lg:self-start">
            <h2 data-reveal="left" class="max-w-4xl font-display text-5xl font-extrabold leading-[0.9] sm:text-7xl">Good work starts with a clear conversation.</h2>
            <p data-scrub-text class="mt-8 max-w-xl text-lg leading-8 text-white">A practical workshop experience: understand the likely cost, confirm what the car needs and keep the next step simple.</p>

            <div data-reveal="left" class="mt-12 grid grid-cols-3 gap-4 border-y border-white/12 py-7">
                @foreach ($proofPoints as $point)
                    <div>
                        <p class="font-display text-2xl font-extrabold leading-none text-brand-gold sm:text-3xl">{{ $point['value'] }}</p>
                        <p class="mt-2 text-xs leading-5 text-white/45">{{ $point['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-4">
            @foreach ($showcase as $item)
                <article data-work-panel data-reveal="card" class="group relative min-h-[25rem] overflow-hidden border border-brand-border bg-brand-surface p-7 sm:p-10">
                    <div class="absolute -right-3 -top-10 font-display text-[12rem] font-extrabold leading-none text-white/[0.035] transition-transform duration-700 group-hover:scale-105 sm:text-[17rem]">{{ $item['number'] }}</div>
                    <div class="relative z-10 flex min-h-[20rem] flex-col justify-between">
                        <p class="font-display text-lg font-bold text-brand-red">{{ $item['number'] }}</p>
                        <div>
                            <h3 class="max-w-3xl font-display text-4xl font-extrabold leading-[0.94] sm:text-6xl">{{ $item['title'] }}</h3>
                            <p class="mt-6 max-w-2xl text-base leading-7 text-white/56">{{ $item['text'] }}</p>
                            @if ($loop->last)
                                <div class="mt-8 flex flex-wrap gap-3">
                                    <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center gap-2 rounded-md bg-white px-5 py-3 text-sm font-bold text-brand-black hover:bg-brand-gold"><x-icon.instagram class="h-4 w-4" /> Instagram work</a>
                                    <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener" class="btn-primary inline-flex items-center gap-2 rounded-md border border-white/20 px-5 py-3 text-sm font-bold text-white hover:border-brand-red hover:bg-brand-red"><x-icon.facebook class="h-4 w-4" /> Facebook updates</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-brand-surface py-32 text-white sm:py-40" aria-labelledby="assurance-title">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-10">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
            <div>
                <h2 id="assurance-title" data-reveal="left" class="font-display text-5xl font-extrabold leading-[0.9] sm:text-6xl">Questions worth asking before the keys change hands.</h2>
                <div class="mt-10 flex gap-2" data-reveal>
                    <button type="button" data-assurance-prev class="flex h-12 w-12 items-center justify-center rounded-md border border-brand-border text-white transition hover:border-brand-red hover:bg-brand-red" aria-label="Previous question">&larr;</button>
                    <button type="button" data-assurance-next class="flex h-12 w-12 items-center justify-center rounded-md border border-brand-border text-white transition hover:border-brand-red hover:bg-brand-red" aria-label="Next question">&rarr;</button>
                </div>
            </div>

            <div data-assurance-carousel data-reveal class="relative min-h-[26rem] border-t border-brand-border pt-8">
                @foreach ([
                    ['question' => 'What will this likely cost?', 'answer' => 'Start with the price board above. Send your car model, mileage and symptoms on WhatsApp so the workshop can narrow the estimate before you visit.'],
                    ['question' => 'Does the part need replacing?', 'answer' => 'Ask the team to inspect the condition first. A diagnosis should come before a deeper repair or component replacement is confirmed.'],
                    ['question' => 'How long should I plan for?', 'answer' => 'Routine jobs and major repairs have very different timelines. Confirm availability and expected completion time when you book.'],
                ] as $slide)
                    <article data-assurance-slide class="{{ $loop->first ? '' : 'hidden' }}">
                        <p class="font-display text-2xl font-bold text-white/55">0{{ $loop->iteration }}</p>
                        <h3 class="mt-8 max-w-4xl font-display text-5xl font-extrabold leading-[0.92] sm:text-7xl">{{ $slide['question'] }}</h3>
                        <p class="mt-8 max-w-2xl text-lg leading-8 text-white/72">{{ $slide['answer'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

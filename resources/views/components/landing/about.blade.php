@php
    $proofPoints = config('site.proof_points');
    $showcase = config('site.workshop_showcase');
@endphp

<section id="workshop" data-pin-section class="texture-noise relative scroll-mt-24 overflow-hidden bg-[#07080c] py-28 text-white sm:py-36 lg:py-48">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_78%_20%,rgba(242,183,5,0.1),transparent_28%),radial-gradient(circle_at_18%_62%,rgba(225,29,43,0.18),transparent_34%)]"></div>
    </div>

    <div class="relative mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20 lg:px-8">
        <div data-pin-title class="lg:self-start">
            <h2 data-reveal="left" class="max-w-3xl font-display text-5xl font-extrabold leading-[0.9] tracking-normal text-white sm:text-6xl lg:text-7xl">
                Workshop work with the quote explained first.
            </h2>
            <p data-reveal="left" class="mt-8 max-w-xl text-lg leading-8 text-white/58">
                The page is designed to answer the questions customers usually ask: what can be fixed, what range to expect, where the shop is, and how to start the conversation.
            </p>

            <div data-reveal="left" class="mt-10 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                @foreach ($proofPoints as $point)
                    <div class="border-l border-white/14 pl-5">
                        <p class="font-display text-4xl font-extrabold leading-none text-brand-gold">{{ $point['value'] }}</p>
                        <p class="mt-2 text-sm leading-5 text-white/52">{{ $point['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            @foreach ($showcase as $item)
                <article data-scale-media data-reveal="card" class="group overflow-hidden rounded-[1.8rem] border border-white/10 bg-white/[0.055] shadow-2xl shadow-black/25">
                    <div class="overflow-hidden">
                        <img
                            src="{{ $item['image'] }}"
                            alt=""
                            class="aspect-[16/10] w-full object-cover opacity-82 grayscale contrast-125 transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                    </div>
                    <div class="p-6 sm:p-8">
                        <h3 class="font-display text-4xl font-extrabold leading-none text-white">{{ $item['title'] }}</h3>
                        <p class="mt-4 max-w-2xl text-sm leading-6 text-white/56">{{ $item['text'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

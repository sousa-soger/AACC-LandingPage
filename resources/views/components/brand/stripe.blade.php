{{--
    Tricolor brand stripe — the gold/red/navy bar from the bottom of the
    logo, reused as a section divider. Purely decorative.

    Usage: <x-brand.stripe /> (add classes for positioning, e.g. class="absolute bottom-0")
--}}
<div {{ $attributes->merge(['class' => 'flex h-1']) }} aria-hidden="true">
    <span class="flex-[3] bg-brand-gold"></span>
    <span class="flex-[1.4] bg-brand-red"></span>
    <span class="flex-[2] bg-brand-gold"></span>
    <span class="flex-[1.4] bg-brand-navy"></span>
    <span class="flex-[3] bg-brand-gold"></span>
</div>

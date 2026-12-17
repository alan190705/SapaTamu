@props(['label', 'value', 'hint' => null])

<div class="rounded-[24px] bg-white/95 border border-[#E6E0D4] p-6 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.16)]">
    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9B6B38]">{{ $label }}</p>
    <p class="mt-2 font-serif text-4xl font-medium text-[#1D242B] tabular-nums">{{ $value }}</p>
    @if($hint)
        <p class="mt-2 text-xs text-[#68645C]">{{ $hint }}</p>
    @endif
</div>

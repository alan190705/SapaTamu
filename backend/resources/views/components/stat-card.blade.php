@props(['label', 'value'])

<div class="bg-white rounded-2xl border border-neutral-200 p-5 shadow-sm">
    <p class="text-xs uppercase tracking-wide text-neutral-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-semibold text-neutral-900">{{ $value }}</p>
</div>
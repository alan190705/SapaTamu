@props(['templates', 'selected' => null])

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($templates as $tpl)
        @php
            $isSelected = (string) old('template_id', $selected) === (string) $tpl->id;
        @endphp

        <label class="cursor-pointer group block">
            <input type="radio" name="template_id" value="{{ $tpl->id }}"
                   class="peer sr-only" {{ $isSelected ? 'checked' : '' }}>

            <div class="relative rounded-[22px] border border-[#E6E0D4] overflow-hidden bg-white p-2.5
                        peer-checked:border-[#1D242B] peer-checked:ring-2 peer-checked:ring-[#1D242B]/20
                        hover:shadow-[0_18px_36px_-22px_rgba(29,36,43,0.28)] transition">

                {{-- Selected Check Badge --}}
                <span class="hidden peer-checked:inline-flex absolute right-4 top-4 z-10 h-6 w-6 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] text-xs shadow">
                    &#10003;
                </span>

                {{-- Preview --}}
                <div class="aspect-[4/5] rounded-[16px] overflow-hidden">
                    <x-template-preview-card :template="$tpl" />
                </div>

                <div class="pt-3 px-1.5 pb-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-serif text-xl font-medium text-[#1D242B] truncate">{{ $tpl->name }}</p>
                    </div>
                    <p class="text-[11px] text-[#68645C] line-clamp-1 mt-0.5">{{ $tpl->description ?: ($tpl->category->name ?? 'Umum') }}</p>
                </div>
            </div>
        </label>
    @empty
        <p class="col-span-full text-sm text-[#68645C]">Belum ada template tersedia. Hubungi admin.</p>
    @endforelse
</div>

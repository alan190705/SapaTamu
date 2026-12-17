@props(['template', 'showCategory' => true])

@php
    $key = str_replace('templates.', '', (string) ($template->view_path ?: $template->slug));

    $presets = [
        'emerald-garden' => [
            'bg' => '#1B3328', 'accent' => '#C6A364', 'text' => '#FFFFFF',
            'frame' => 'arch', 'ornament' => 'botanical', 'photo' => null,
        ],
        'rose-blush' => [
            'bg' => '#4A242E', 'accent' => '#E5A4AF', 'text' => '#FFFFFF',
            'frame' => 'floral', 'ornament' => 'floral', 'photo' => asset('images/featured-wedding.jpg'),
        ],
        'midnight-gold' => [
            'bg' => '#0B1120', 'accent' => '#D4AF37', 'text' => '#F8FAFC',
            'frame' => 'deco', 'ornament' => 'deco', 'photo' => null,
        ],
        'rustic-olive' => [
            'bg' => '#3B4630', 'accent' => '#D8B480', 'text' => '#FFFFFF',
            'frame' => 'arch', 'ornament' => 'olive', 'photo' => asset('images/hero-wedding.jpg'),
        ],
        'pure-minimal' => [
            'bg' => '#F6F3EC', 'accent' => '#9B6B38', 'text' => '#1D242B',
            'frame' => 'editorial', 'ornament' => 'minimal', 'photo' => asset('images/hero-wedding.jpg'),
        ],
        'royal-burgundy' => [
            'bg' => '#4A1525', 'accent' => '#D6B26E', 'text' => '#FFFFFF',
            'frame' => 'arch', 'ornament' => 'crest', 'photo' => null,
        ],
    ];

    $style = $presets[$key] ?? [
        'bg' => '#1D242B', 'accent' => '#9B6B38', 'text' => '#FFFFFF',
        'frame' => 'arch', 'ornament' => 'minimal', 'photo' => null,
    ];
    $isEditorial = $style['frame'] === 'editorial';
@endphp

<div class="relative h-full w-full overflow-hidden" style="background: {{ $style['bg'] }}; color: {{ $style['text'] }};">
    @if($template->preview_image)
        <img src="{{ asset('storage/'.$template->preview_image) }}" alt="Preview template {{ $template->name }}" loading="lazy"
             class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
    @else
        @if($style['photo'])
            <img src="{{ $style['photo'] }}" alt="" class="absolute inset-0 h-full w-full object-cover {{ $isEditorial ? 'opacity-35' : 'opacity-25' }} transition duration-700 group-hover:scale-105">
            <div class="absolute inset-0" style="background: {{ $isEditorial
                ? 'linear-gradient(180deg, rgba(246,243,236,0.92) 0%, rgba(246,243,236,0.72) 55%, rgba(246,243,236,0.94) 100%)'
                : 'linear-gradient(180deg, rgba(0,0,0,0.35) 0%, rgba(0,0,0,0.68) 100%)' }};"></div>
        @else
            <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(ellipse at 50% 0%, rgba(255,255,255,0.14), transparent 65%);"></div>
        @endif

        <div class="relative h-full w-full p-4 flex items-center justify-center">
            <div class="h-full w-full flex flex-col items-center justify-center px-4 text-center border transition duration-500"
                 style="border-color: {{ $style['accent'] }}66; border-radius: {{ $style['frame'] === 'arch' ? '999px 999px 12px 12px' : ($style['frame'] === 'deco' ? '4px' : '22px') }};">
                <p class="text-[9px] uppercase tracking-[0.26em]" style="color: {{ $style['accent'] }};">Undangan</p>
                <div class="my-2.5" style="color: {{ $style['accent'] }};">
                    @include('templates.partials.ornament', ['type' => $style['ornament'], 'class' => 'h-4 w-auto mx-auto'])
                </div>
                <p class="font-serif text-3xl leading-tight font-medium">{{ $template->name }}</p>
                <p class="mt-2 font-serif italic text-xs opacity-80">Andi &amp; Sari</p>
                <span class="mt-4 inline-block rounded-full px-4 py-1 text-[10px] font-medium"
                      style="background: {{ $isEditorial ? '#1D242B' : $style['accent'] }}; color: {{ $isEditorial ? '#FFFFFF' : '#1D242B' }};">
                    Buka Undangan
                </span>
            </div>
        </div>
    @endif

    @if($showCategory)
        <span class="absolute left-3 top-3 rounded-full bg-white/92 px-3 py-1 text-[10px] font-medium text-[#1D242B] backdrop-blur shadow-sm">
            {{ $template->category->name ?? 'Umum' }}
        </span>
    @endif
</div>

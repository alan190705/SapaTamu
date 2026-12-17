@props(['type' => 'minimal', 'class' => 'h-8 w-auto mx-auto'])

@if($type === 'botanical')
    <svg viewBox="0 0 120 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" class="{{ $class }}" aria-hidden="true">
        <path d="M12 16h34M74 16h34"/>
        <path d="M60 6c-4 4-6 8-6 12 4 0 8-2 12-6-2-2-4-4-6-6z"/>
        <path d="M60 26c4-4 6-8 6-12-4 0-8 2-12 6 2 2 4 4 6 6z"/>
        <circle cx="60" cy="16" r="2" fill="currentColor"/>
    </svg>
@elseif($type === 'floral')
    <svg viewBox="0 0 120 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" class="{{ $class }}" aria-hidden="true">
        <path d="M16 16h28M76 16h28"/>
        <circle cx="60" cy="16" r="3" fill="currentColor"/>
        <circle cx="60" cy="9" r="3"/>
        <circle cx="60" cy="23" r="3"/>
        <circle cx="53" cy="16" r="3"/>
        <circle cx="67" cy="16" r="3"/>
    </svg>
@elseif($type === 'deco')
    <svg viewBox="0 0 140 28" fill="none" stroke="currentColor" stroke-width="1.2" class="{{ $class }}" aria-hidden="true">
        <path d="M8 14h46M86 14h46"/>
        <path d="M70 4l10 10-10 10-10-10z"/>
        <path d="M70 8l6 6-6 6-6-6z" fill="currentColor"/>
    </svg>
@elseif($type === 'olive')
    <svg viewBox="0 0 120 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" class="{{ $class }}" aria-hidden="true">
        <path d="M18 18c18 0 28-8 42-8s24 8 42 8"/>
        <ellipse cx="44" cy="11" rx="4" ry="2.2" transform="rotate(-25 44 11)"/>
        <ellipse cx="76" cy="11" rx="4" ry="2.2" transform="rotate(25 76 11)"/>
        <circle cx="60" cy="10" r="2.2" fill="currentColor"/>
    </svg>
@elseif($type === 'crest')
    <svg viewBox="0 0 140 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" class="{{ $class }}" aria-hidden="true">
        <path d="M12 16h40M88 16h40"/>
        <path d="M70 5l6 6-6 16-6-16 6-6z"/>
        <circle cx="57" cy="16" r="2" fill="currentColor"/>
        <circle cx="83" cy="16" r="2" fill="currentColor"/>
    </svg>
@else
    <svg viewBox="0 0 100 16" fill="none" stroke="currentColor" stroke-width="1.2" class="{{ $class }}" aria-hidden="true">
        <path d="M10 8h32M58 8h32"/>
        <circle cx="50" cy="8" r="2.5" fill="currentColor"/>
    </svg>
@endif

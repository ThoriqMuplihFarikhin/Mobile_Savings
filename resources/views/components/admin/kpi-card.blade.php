@props([
    'label' => null,
    'title' => null,
    'value',
    'sub' => null,
    'change' => null,
    'variant' => 'default', // 'default', 'warn', 'error'
    'trend' => null,
    'href' => null,
    'badge' => null,
])

@php
    $displayLabel = $label ?? $title ?? '';
    $displaySub = $sub ?? $change ?? null;
    $valueColor = match($variant) {
        'warn', 'warning', 'w' => 'text-warning-deep dark:text-warning-deep',
        'error', 'danger', 'e' => 'text-danger dark:text-danger',
        default => 'text-ink dark:text-ink',
    };
    $badgeColor = match($variant) {
        'warn', 'warning', 'w' => 'bg-warning-soft text-warning-deep',
        'error', 'danger', 'e' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
        default => 'bg-surface-2 text-mute',
    };
    $cardBase = 'group rounded-[14px] border border-hairline bg-surface p-3 sm:p-4 transition-colors flex flex-col justify-between h-full';
    if ($href) {
        $cardBase .= ' hover:border-hairline-strong hover:bg-surface-2/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';
    }
@endphp

@if($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $cardBase]) }}>
        <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] sm:text-xs font-medium leading-snug text-mute dark:text-subtle">{{ $displayLabel }}</span>
            @if($badge)
                <span class="hidden sm:inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $badgeColor }}">{{ $badge }}</span>
            @else
                <svg class="size-3.5 text-subtle group-hover:text-ink group-hover:translate-x-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            @endif
        </div>
        <b class="mt-1.5 sm:mt-2 block text-xl sm:text-2xl font-semibold tracking-[-0.02em] tabular-nums leading-tight {{ $valueColor }}">
            {{ $value }}
        </b>
        @if($displaySub)
            <small class="mt-1 sm:mt-1.5 hidden sm:block text-[11px] leading-snug sm:text-xs text-mute dark:text-subtle">{{ $displaySub }}</small>
        @endif
    </a>
@else
    <div {{ $attributes->merge(['class' => $cardBase]) }}>
        <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] sm:text-xs font-medium leading-snug text-mute dark:text-subtle">{{ $displayLabel }}</span>
            @if($badge)
                <span class="hidden sm:inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $badgeColor }}">{{ $badge }}</span>
            @endif
        </div>
        <b class="mt-1.5 sm:mt-2 block text-xl sm:text-2xl font-semibold tracking-[-0.02em] tabular-nums leading-tight {{ $valueColor }}">
            {{ $value }}
        </b>
        @if($displaySub)
            <small class="mt-1 sm:mt-1.5 hidden sm:block text-[11px] leading-snug sm:text-xs text-mute dark:text-subtle">{{ $displaySub }}</small>
        @endif
    </div>
@endif


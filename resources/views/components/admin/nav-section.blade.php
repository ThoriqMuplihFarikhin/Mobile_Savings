@props(['label', 'hasPending' => false])

<button type="button"
        @click="toggle()"
        :aria-expanded="terbuka ? 'true' : 'false'"
        class="group w-full flex items-center justify-between px-2.5 py-1.5 text-xs font-semibold text-mute hover:text-ink cursor-pointer select-none transition-colors rounded-[8px]">
    <span>{{ $label }}</span>
    <span class="flex items-center gap-1.5">
        @if($hasPending)
            <span x-show="!terbuka" class="inline-flex size-1.5 rounded-full bg-warning" aria-hidden="true" title="Ada antrean menunggu"></span>
        @endif
        <svg class="size-3.5 text-subtle opacity-60 group-hover:opacity-100 group-hover:text-ink transition-all duration-200"
             :class="terbuka ? 'rotate-180' : ''"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </span>
</button>

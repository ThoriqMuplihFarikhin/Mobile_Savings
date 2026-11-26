@props(['href', 'active' => false, 'badge' => null])

<a href="{{ $href }}" wire:navigate
   @if($active) aria-current="page" @endif
   @class([
       'group relative flex items-center gap-2.5 px-2.5 py-2 rounded-[10px] text-[13.5px] min-h-[38px] transition-colors duration-150 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary select-none',
       'bg-primary-soft text-on-primary-soft font-semibold [&_svg]:text-on-primary-soft' => $active,
       'text-body font-medium hover:bg-surface-2 hover:text-ink [&_svg]:text-mute hover:[&_svg]:text-ink' => ! $active,
   ])>
    @if($active)
        <span aria-hidden="true" class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-primary"></span>
    @endif
    {{ $slot }}
    @if($badge && $badge > 0)
        <span class="ml-auto inline-flex min-w-[22px] items-center justify-center rounded-full bg-warning-soft px-2 py-0.5 text-xs font-semibold text-warning-deep tabular-nums shrink-0">
            {{ $badge > 99 ? '99+' : $badge }}
            <span class="sr-only">antrean menunggu</span>
        </span>
    @endif
</a>

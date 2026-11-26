@props([
    'panjang' => 6,
])

@php
    /**
     * DESIGN.md §7 "Titik PIN": lingkaran 20px berjarak 12px.
     * Terisi = bulatan penuh primary dengan animasi auth-pin-pop;
     * Error = animasi auth-pin-shake horizontal;
     * Memeriksa = gelombang auth-pin-checking berurutan.
     */
@endphp

<div data-test="pin-dots"
     @click="$refs.pinInput && $refs.pinInput.focus()"
     class="flex items-center justify-center gap-3 my-5 cursor-text"
     :class="{ 'auth-pin-shake': hasError }">
    @for ($i = 0; $i < $panjang; $i++)
        <div class="h-5 w-5 rounded-full border-2 transition-colors duration-150 flex items-center justify-center"
             style="transition-delay: {{ $i * 15 }}ms;"
             :style="isSubmitting ? 'animation-delay: {{ $i * 65 }}ms;' : ''"
             :class="{
                 'border-danger bg-danger-soft text-danger-deep': hasError && pin.length > {{ $i }},
                 'border-primary bg-primary text-on-primary auth-pin-pop scale-105': !hasError && pin.length > {{ $i }},
                 'border-hairline-strong bg-transparent': pin.length <= {{ $i }},
                 'auth-pin-checking': isSubmitting
             }">
            <template x-if="pin.length > {{ $i }} && showPin">
                <span class="text-xs font-semibold leading-none tabular-nums" x-text="pin[{{ $i }}]"></span>
            </template>
            <template x-if="pin.length > {{ $i }} && !showPin">
                <span class="h-2 w-2 rounded-full bg-current block"></span>
            </template>
        </div>
    @endfor
</div>

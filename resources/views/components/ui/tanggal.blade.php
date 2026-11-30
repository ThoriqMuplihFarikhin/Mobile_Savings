@props([
    'mode' => 'tanggal',
    'min' => null,
    'max' => null,
    'placeholder' => null,
    'label' => null,
    'wajib' => false,
    'nilai' => null,
    'tanda' => null,
    'tandaModel' => null,
])

@php
    if (! in_array($mode, ['tanggal', 'bulan', 'rentang'], true)) {
        throw new \InvalidArgumentException("Mode tanggal tidak dikenal: {$mode}");
    }

    $atribut = $attributes->getAttributes();
    $wireModel = $atribut['wire:model.live'] ?? $atribut['wire:model.defer'] ?? $atribut['wire:model'] ?? null;
    $hidup = isset($atribut['wire:model.live']);
    $id = $atribut['id'] ?? 'tanggal-'.substr(md5((string) ($wireModel ?? uniqid())), 0, 8);
    $errorKey = $atribut['data-error-key'] ?? $wireModel;
    $errorBag = $errors ?? new \Illuminate\Support\ViewErrorBag;
    $hasError = $errorKey ? $errorBag->has($errorKey) : false;

    $placeholder = $placeholder ?? match ($mode) {
        'bulan' => 'Pilih bulan',
        'rentang' => 'Pilih rentang',
        default => 'Pilih tanggal',
    };

    $kelasUser = trim((string) ($attributes->get('class') ?? ''));
    $adaTinggiKustom = str_contains($kelasUser, 'h-') || str_contains($kelasUser, 'min-h-');
    $adaUkuranTeks = (bool) preg_match('/\btext-(xs|sm|base|lg|xl)\b/', $kelasUser);
    $adaBorderWarna = str_contains($kelasUser, 'border-hairline') || str_contains($kelasUser, 'border-danger');
    $kompak = str_contains($kelasUser, 'h-9') || str_contains($kelasUser, 'h-10') || str_contains($kelasUser, 'text-xs');

    $kelasDefault = implode(' ', array_filter([
        'flex w-full items-center border bg-white text-left text-ink shadow-xs transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary dark:bg-surface',
        $adaTinggiKustom ? null : 'min-h-12',
        str_contains($kelasUser, 'rounded-') ? null : 'rounded-xl',
        str_contains($kelasUser, 'px-') ? null : 'px-3.5',
        str_contains($kelasUser, 'pr-') ? null : 'pr-11',
        $adaUkuranTeks ? null : 'text-base',
        $hasError ? 'border-danger focus-visible:outline-danger' : ($adaBorderWarna ? null : 'border-hairline-strong'),
    ]));
    $kelasTrigger = trim($kelasDefault.' '.$kelasUser);

    $konfigurasi = [
        'mode' => $mode,
        'model' => $wireModel,
        'live' => $hidup,
        'tandaModel' => $tandaModel,
        'placeholder' => $placeholder,
    ];
    $wireKeyPicker = ($wireModel || isset($atribut['id'])) ? 'picker-tgl-'.$id : null;
@endphp

<div @if ($wireKeyPicker) wire:key="{{ $wireKeyPicker }}" @endif
     @if ($label !== null && $label !== '') class="flex flex-col gap-1.5" @endif
     x-data="pickerTanggal({{ \Illuminate\Support\Js::from($konfigurasi) }})"
     x-init="mulai()"
     @keydown.escape.window="if (terbuka) tutup()">
    @if ($label !== null && $label !== '')
        <label for="{{ $id }}" class="text-sm font-medium text-body">
            {{ $label }}@if ($wajib) <span aria-hidden="true" class="text-danger">*</span>@endif
        </label>
    @endif

    <span x-ref="config"
          class="hidden"
          data-nilai="{{ $nilai }}"
          data-min="{{ $min }}"
          data-max="{{ $max }}"
          @if ($tanda !== null) data-tanda="{{ \Illuminate\Support\Js::encode($tanda) }}" @endif></span>
    <div wire:ignore class="relative">
        <input type="hidden" value="{{ $nilai }}" placeholder="{{ $placeholder }}" @if($kelasUser) class="{{ $kelasUser }}" @endif />
        <button type="button"
            id="{{ $id }}"
            x-ref="trigger"
            @click="buka()"
            :aria-expanded="terbuka.toString()"
            aria-haspopup="dialog"
            @if($hasError) aria-invalid="true" @endif
            data-tanggal-picker
            class="{{ $kelasTrigger }}"
            {{ $attributes->except(['wire:model.live', 'wire:model.defer', 'wire:model', 'id', 'value', 'class', 'data-error-key']) }}>
            <span class="block truncate" :class="nilai ? 'text-ink' : 'text-mute'" x-text="labelTampil()"></span>
        </button>
        <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-mute" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" class="{{ $kompak ? 'size-4' : 'size-5' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>

        <template x-teleport="body">
            <div x-show="terbuka" x-cloak class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true" aria-label="{{ $placeholder }}">
                <div class="absolute inset-0 bg-black/45" @click="tutup()"></div>
                <div class="relative w-full sm:max-w-md rounded-t-[20px] sm:rounded-[20px] border border-hairline bg-surface p-4 shadow-md max-h-[92vh] overflow-y-auto" @click.stop>
                    <div class="mx-auto mb-3 h-1 w-10 rounded-full bg-hairline-strong/60 sm:hidden" aria-hidden="true"></div>
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <h3 class="text-sm font-semibold text-ink">{{ $placeholder }}</h3>
                        <button type="button" x-ref="tombolTutup" @click="tutup()" aria-label="Tutup" class="size-11 shrink-0 inline-flex items-center justify-center rounded-full bg-surface-inset text-mute hover:bg-hairline hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div x-ref="kalender" class="tanggal-kalender"></div>

                    <div class="mt-3 grid grid-cols-3 gap-2 border-t border-hairline pt-3">
                        <button type="button" @click="hapus()" class="min-h-11 rounded-xl border border-hairline bg-surface px-3 text-sm font-medium text-body hover:bg-surface-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Hapus</button>
                        <button type="button" @click="hariIni()" class="min-h-11 rounded-xl border border-hairline bg-surface px-3 text-sm font-medium text-body hover:bg-surface-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Hari ini</button>
                        <button type="button" @click="pilih()" :disabled="!bisaPilih()" :class="!bisaPilih() ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary-hover'" class="min-h-11 rounded-xl bg-primary px-3 text-sm font-semibold text-on-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Pilih</button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

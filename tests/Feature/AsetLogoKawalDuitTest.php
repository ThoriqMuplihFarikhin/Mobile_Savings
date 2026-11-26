<?php

it('hanya menyimpan tujuh berkas untuk enam variasi logo resmi', function () {
    $direktori = public_path('images/brand');

    $variasi = [
        'logo-primary.svg',
        'logo-horizontal.svg',
        'logo-mark.svg',
        'logo-app-icon.svg',
        'logo-monochrome-dark.svg',
        'logo-monochrome-light.svg',
        'logo-wordmark.svg',
    ];

    foreach ($variasi as $nama) {
        expect($direktori.'/'.$nama)->toBeFile();
    }

    expect($direktori.'/logo-shield.svg')->not->toBeFile();
});

it('tidak memakai green-600 yang gagal kontras di stylesheet dan komponen auth', function () {
    $css = (string) file_get_contents(resource_path('css/app.css'));
    $brandPanel = (string) file_get_contents(resource_path('views/components/auth/brand-panel.blade.php'));

    expect($css)
        ->toContain('--color-brand-600: #15803d;')
        ->not->toContain('#16a34a');

    expect($brandPanel)->not->toContain('#16a34a');
});

it('memakai subtitle standar pada logo monokrom light', function () {
    $svg = (string) file_get_contents(public_path('images/brand/logo-monochrome-light.svg'));

    expect($svg)
        ->toContain('fill="#64748B">KAWALDUIT')
        ->not->toContain('#475569');
});

it('menandai ikon logo sebagai dekoratif dan tanpa prop varian mati', function () {
    $komponen = (string) file_get_contents(resource_path('views/components/app-logo-icon.blade.php'));

    expect($komponen)
        ->toContain("'aria-hidden' => 'true'")
        ->not->toContain("'variant' => 'full'");
});

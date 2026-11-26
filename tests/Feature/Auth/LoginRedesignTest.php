<?php

test('halaman login nasabah memakai kartu terpusat hangat dan terpisah dari kolektor', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertSee('value="nasabah"', false)
        ->assertSee('name="no_hp"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="remember"', false)
        ->assertSee('data-test="label-portal"', false)
        ->assertSee('>Portal Nasabah</span>', false)
        ->assertSee('bg-canvas-warm', false)
        ->assertSee('Kawal')
        ->assertSee('Tabungan Digital')
        ->assertSee('data-test="login-button"', false)
        ->assertSee('Masuk')
        ->assertSee('auth-orbit-slow', false)
        ->assertDontSee('auth-bg-kolektor', false)
        ->assertDontSee('min-[900px]:grid-cols-2', false)
        ->assertDontSee('Saya Nasabah')
        ->assertDontSee('Saya Kolektor');
});

test('halaman login kolektor memakai split screen biru kobalt dan terpisah dari nasabah', function () {
    $response = $this->get(route('login.kolektor'));

    $response->assertOk()
        ->assertSee('value="kolektor"', false)
        ->assertSee('name="no_hp"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="remember"', false)
        ->assertSee('data-test="label-portal"', false)
        ->assertSee('>Portal Kolektor</span>', false)
        ->assertSee('auth-bg-kolektor', false)
        ->assertSee('min-[900px]:grid-cols-2', false)
        ->assertSee('Akses Petugas Lapangan')
        ->assertSee('Selamat bekerja')
        ->assertSee('data-test="login-button"', false)
        ->assertSee('auth-orbit-slow', false)
        ->assertDontSee('Saya Nasabah')
        ->assertDontSee('Saya Kolektor');
});

test('portal nasabah, kolektor, dan admin masing-masing memiliki tautan portal lain', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('data-test="tautan-portal-lain"', false)
        ->assertSee(route('login.kolektor'), false)
        ->assertSee(route('login.admin'), false);

    $this->get(route('login.kolektor'))
        ->assertOk()
        ->assertSee('data-test="tautan-portal-lain"', false)
        ->assertSee(route('login'), false)
        ->assertSee(route('login.admin'), false);
});

test('pesan locked dan idle_expired tampil pada halaman login nasabah dan kolektor', function () {
    $this->withSession(['locked' => true])
        ->get(route('login'))
        ->assertOk()
        ->assertSee('Akun terkunci karena terlalu banyak percobaan gagal');

    $this->withSession(['idle_expired' => true])
        ->get(route('login.kolektor'))
        ->assertOk()
        ->assertSee('Sesi berakhir karena tidak aktif');
});

test('portal admin tidak memuat komponen desain baru dan mempertahankan tampilan padat', function () {
    $response = $this->get(route('login.admin'));

    $response->assertOk()
        ->assertSee('value="admin"', false)
        ->assertSee('data-test="label-portal"', false)
        ->assertSee('Portal Admin')
        ->assertSee('data-test="login-button"', false)
        ->assertSee('data-test="tautan-portal-lain"', false)
        ->assertDontSee('auth-jar-fill', false)
        ->assertDontSee('auth-coin-1', false)
        ->assertDontSee('Saya Nasabah')
        ->assertDontSee('Saya Kolektor')
        ->assertDontSee('min-[900px]:grid-cols-2', false);
});

test('portal nasabah dan kolektor memiliki heading kontras gelap serta animasi responsif dan pin', function () {
    foreach (['login', 'login.kolektor'] as $rute) {
        $html = $this->get(route($rute))->assertOk()->getContent();

        expect($html)
            ->toContain('text-ink', 'Selamat')
            ->toContain('auth-enter-panel')
            ->toContain('auth-enter-lead')
            ->toContain('auth-pin-shake')
            ->toContain('auth-pin-checking');
    }
});

test('modal bantuan login teleport ke body dan tombol whatsapp memakai warna primary konsisten', function () {
    config(['services.admin_wa' => '6281234567890']);

    foreach (['login', 'login.kolektor'] as $rute) {
        $html = $this->get(route($rute))->assertOk()->getContent();

        expect($html)
            ->toContain('x-teleport="body"')
            ->toContain('Butuh Bantuan Masuk?')
            ->toContain('Hubungi WhatsApp Admin')
            ->toContain('bg-primary')
            ->not->toContain('#25D366');
    }
});

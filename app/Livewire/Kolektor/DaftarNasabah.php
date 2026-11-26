<?php

namespace App\Livewire\Kolektor;

use App\Helpers\ActivityLogger;
use App\Livewire\Concerns\AuthorizesRole;
use App\Models\NasabahProfil;
use App\Models\User;
use App\Support\NomorHp;
use App\Support\Pin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class DaftarNasabah extends Component
{
    use AuthorizesRole;

    protected function requiredRole(): string
    {
        return 'kolektor';
    }

    public bool $showForm = false;

    public bool $modeOffline = false;

    public string $nama = '';

    public string $noHp = '';

    public string $alamat = '';

    public function render(): View
    {
        $nasabahList = NasabahProfil::where('didaftarkan_oleh', Auth::id())
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('livewire.kolektor.daftar-nasabah', compact('nasabahList'));
    }

    public function updatedModeOffline(bool $value): void
    {
        if ($value) {
            $this->noHp = '';
            $this->resetValidation('noHp');
        }
    }

    public function toggleForm(): void
    {
        $this->showForm = ! $this->showForm;
        $this->reset(['nama', 'noHp', 'alamat', 'modeOffline']);
        $this->resetValidation();
    }

    public function submit(): void
    {
        $modeOffline = $this->modeOffline;

        $aturan = [
            'nama' => 'required|string|min:3',
            'alamat' => 'required|string|min:5',
        ];

        if ($modeOffline) {
            $this->validate($aturan);
        } else {
            $this->noHp = NomorHp::normalize($this->noHp);

            $this->validate($aturan + [
                'noHp' => 'required|string|unique:users,no_hp|min:10|max:15|regex:'.NomorHp::PATTERN,
            ]);
        }

        $user = DB::transaction(function () use ($modeOffline): User {
            $user = User::create([
                'name' => $this->nama,
                'no_hp' => $modeOffline ? null : $this->noHp,
                'pin_hash' => Hash::make($modeOffline ? Str::random(40) : Pin::acak()),
                'role' => 'nasabah',
                'status_akun' => 'terkunci',
                'mode_akses' => $modeOffline ? 'offline' : 'digital',
                'harus_ganti_pin' => ! $modeOffline,
            ]);

            $user->assignRole('nasabah');

            $user->nasabahProfil()->create([
                'nama' => $this->nama,
                'alamat' => $this->alamat,
                'didaftarkan_oleh' => Auth::id(),
                'status_pendaftaran' => 'pending_verifikasi',
            ]);

            return $user;
        });

        ActivityLogger::log('registrasi_nasabah', 'users', $user->id, [
            'nama' => $this->nama,
            'no_hp' => $modeOffline ? null : $this->noHp,
            'mode_akses' => $user->mode_akses,
            'didaftarkan_oleh' => Auth::id(),
        ]);

        $this->showForm = false;
        $this->reset(['nama', 'noHp', 'alamat', 'modeOffline']);
        $this->resetValidation();

        if ($modeOffline) {
            session()->flash('success', 'Nasabah offline berhasil didaftarkan! Nomor HP dikosongkan dan akun ditandai mode offline tanpa PIN awal. Menunggu verifikasi dari admin.');

            return;
        }

        session()->flash('success', 'Nasabah berhasil didaftarkan! PIN awal disimpan aman dan tidak ditampilkan ke kolektor — PIN baru dikirim ke nasabah saat admin memverifikasi. Nasabah wajib login dan mengganti PIN sebelum penarikan pertama. Menunggu verifikasi dari admin.');
    }
}

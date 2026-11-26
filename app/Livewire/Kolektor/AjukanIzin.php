<?php

namespace App\Livewire\Kolektor;

use App\Helpers\ActivityLogger;
use App\Livewire\Concerns\AuthorizesRole;
use App\Models\IzinKolektor;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.mobile')]
class AjukanIzin extends Component
{
    use AuthorizesRole;
    use WithFileUploads;

    public string $tanggalMulai = '';

    public string $tanggalSelesai = '';

    public string $alasan = '';

    public $buktiFoto = null;

    protected function requiredRole(): string
    {
        return 'kolektor';
    }

    public function ajukan(): void
    {
        $this->validate([
            'tanggalMulai' => ['required', 'date'],
            'tanggalSelesai' => ['required', 'date', 'after_or_equal:tanggalMulai'],
            'alasan' => ['required', 'string', 'max:500'],
            'buktiFoto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $buktiPath = null;

        if ($this->buktiFoto !== null) {
            $buktiPath = (string) $this->buktiFoto->store('izin', 'local');
        }

        try {
            $izin = IzinKolektor::create([
                'kolektor_id' => auth()->id(),
                'tanggal_mulai' => $this->tanggalMulai,
                'tanggal_selesai' => $this->tanggalSelesai,
                'alasan' => $this->alasan,
                'bukti_path' => $buktiPath,
                'status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            if ($buktiPath !== null) {
                Storage::disk('local')->delete($buktiPath);
            }

            throw $e;
        }

        ActivityLogger::log('ajukan_izin', 'izin_kolektor', $izin->id, [
            'kolektor_id' => auth()->id(),
            'tanggal_mulai' => $this->tanggalMulai,
            'tanggal_selesai' => $this->tanggalSelesai,
            'ada_bukti' => $buktiPath !== null,
        ]);

        $this->reset('tanggalMulai', 'tanggalSelesai', 'alasan', 'buktiFoto');

        session()->flash('success', 'Pengajuan izin terkirim. Menunggu persetujuan admin.');
    }

    public function render(): View
    {
        $daftarIzin = IzinKolektor::where('kolektor_id', auth()->id())
            ->latest()
            ->get();

        return view('livewire.kolektor.ajukan-izin', compact('daftarIzin'));
    }
}

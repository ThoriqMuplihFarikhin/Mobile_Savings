<?php

namespace App\Livewire\Kolektor;

use App\Actions\Penarikan\VerifikasiPenarikanOfflineAction;
use App\Livewire\Concerns\AuthorizesRole;
use App\Livewire\Concerns\ValidatesKolektorNasabah;
use App\Models\TransaksiPenarikan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.mobile')]
class VerifikasiPenarikan extends Component
{
    use AuthorizesRole;
    use ValidatesKolektorNasabah;
    use WithPagination;

    protected function requiredRole(): string
    {
        return 'kolektor';
    }

    public ?int $penarikanId = null;

    public $pin = '';

    public $showModal = false;

    public function render()
    {
        $kolektorId = Auth::id();

        $penarikan = TransaksiPenarikan::with(['nasabah', 'produk'])
            ->where('lokasi_pengambilan', 'rumah_kolektor')
            ->where('status', 'approved')
            ->whereIn('nasabah_id', function ($query) use ($kolektorId) {
                $query->select('nasabah_id')
                    ->from('kolektor_nasabah')
                    ->where('kolektor_id', $kolektorId)
                    ->where('status', 'aktif');
            })
            ->latest()
            ->paginate(10);

        $penarikanAktif = $this->penarikanId
            ? TransaksiPenarikan::with(['nasabah', 'produk'])
                ->where('lokasi_pengambilan', 'rumah_kolektor')
                ->where('status', 'approved')
                ->whereIn('nasabah_id', function ($query) use ($kolektorId) {
                    $query->select('nasabah_id')
                        ->from('kolektor_nasabah')
                        ->where('kolektor_id', $kolektorId)
                        ->where('status', 'aktif');
                })
                ->find($this->penarikanId)
            : null;

        return view('livewire.kolektor.verifikasi-penarikan', compact('penarikan', 'penarikanAktif'));
    }

    public function bukaModal(int $id)
    {
        $penarikan = TransaksiPenarikan::find($id);
        if (! $penarikan || ! $this->isNasabahBinaan((int) $penarikan->nasabah_id)) {
            abort(403);
        }

        $this->penarikanId = $id;
        $this->pin = '';
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->penarikanId = null;
        $this->pin = '';
    }

    public function konfirmasi(VerifikasiPenarikanOfflineAction $action)
    {
        $this->validate([
            'pin' => 'required|digits:6',
        ], [], ['pin' => 'PIN nasabah']);

        $penarikan = TransaksiPenarikan::findOrFail($this->penarikanId);

        if (! $this->isNasabahBinaan((int) $penarikan->nasabah_id)) {
            $this->pin = '';
            $this->addError('pin', 'Nasabah ini bukan tanggung jawab Anda.');

            return;
        }

        try {
            $action->execute($penarikan, $this->pin, Auth::user());

            $this->tutupModal();
            session()->flash('success', 'Verifikasi berhasil! Penarikan dinyatakan selesai.');
        } catch (\DomainException $e) {
            $this->pin = '';
            $this->addError('pin', $e->getMessage());
        } catch (\Throwable $e) {
            $this->pin = '';
            report($e);
            $this->addError('pin', 'Gagal memverifikasi penarikan. Silakan coba lagi.');
        }
    }
}

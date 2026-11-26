<?php

namespace App\Livewire\Admin;

use App\Helpers\ActivityLogger;
use App\Livewire\Concerns\AuthorizesRole;
use App\Models\Komplain;
use App\Support\JenisNotifikasi;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class AntrianKomplain extends Component
{
    use AuthorizesRole;
    use WithPagination;

    protected function requiredRole(): string
    {
        return 'admin';
    }

    public string $statusFilter = 'semua';

    public string $search = '';

    public ?int $selectedId = null;

    public string $catatan = '';

    public bool $tampilDetail = false;

    /** @var array<string, string> */
    protected $listeners = ['komplainUpdated' => '$refresh'];

    public static function labelKategori(?string $kategori): string
    {
        return match ($kategori) {
            'penarikan', 'penarikan_tabungan' => 'Penarikan tabungan',
            'saldo', 'permasalahan_saldo' => 'Permasalahan saldo',
            'barang_paket', 'pencairan_paket', 'paket' => 'Pencairan paket / barang',
            'setoran' => 'Setoran tabungan',
            'lainnya' => 'Lainnya',
            default => ucfirst(str_replace('_', ' ', (string) $kategori)),
        };
    }

    public function getSelectedKomplainProperty(): ?Komplain
    {
        if (! $this->selectedId) {
            return null;
        }

        return Komplain::with(['nasabah', 'transaksiTerkait.produk', 'ditanganiOleh'])
            ->find($this->selectedId);
    }

    public function render(): View
    {
        $query = Komplain::with('nasabah');

        if ($this->statusFilter !== 'semua' && in_array($this->statusFilter, ['baru', 'diproses', 'selesai'], true)) {
            $query->where('status', $this->statusFilter);
        }

        $search = trim($this->search);
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('nasabah', function ($nasabahQuery) use ($search): void {
                        $nasabahQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
            });
        }

        $komplains = $query->latest('tanggal_dibuat')->paginate(10);

        $ringkasanStatus = [
            'baru' => Komplain::where('status', 'baru')->count(),
            'diproses' => Komplain::where('status', 'diproses')->count(),
            'selesai' => Komplain::where('status', 'selesai')->count(),
        ];

        $selectedKomplain = $this->selectedId
            ? Komplain::with(['nasabah', 'transaksiTerkait.produk', 'ditanganiOleh'])->find($this->selectedId)
            : null;

        return view('livewire.admin.antrian-komplain', [
            'komplains' => $komplains,
            'ringkasanStatus' => $ringkasanStatus,
            'selectedKomplain' => $selectedKomplain,
        ]);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->reset(['search']);
        $this->statusFilter = 'semua';
        $this->resetPage();
    }

    public function setStatusFilter(string $status): void
    {
        if (in_array($status, ['semua', 'baru', 'diproses', 'selesai'], true)) {
            $this->statusFilter = $status;
            $this->resetPage();
        }
    }

    public function showDetail(int $id): void
    {
        $this->selectedId = $id;
        $this->tampilDetail = true;
        $this->catatan = '';
    }

    public function proses(int $id): void
    {
        try {
            $komplain = DB::transaction(function () use ($id) {
                $komplain = Komplain::whereKey($id)->lockForUpdate()->first();

                if (! $komplain) {
                    throw new \DomainException('Komplain tidak ditemukan.');
                }

                if ($komplain->status !== 'baru') {
                    throw new \DomainException('Hanya komplain berstatus baru yang dapat diproses.');
                }

                $komplain->update(['status' => 'diproses']);

                return $komplain;
            });
        } catch (\DomainException $e) {
            session()->flash('error', $e->getMessage());

            return;
        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'Gagal memproses komplain. Silakan coba lagi.');

            return;
        }

        if ($komplain->nasabah_id) {
            try {
                ActivityLogger::notify(
                    $komplain->nasabah_id,
                    'Komplain Diproses',
                    'Komplain Anda sedang diproses oleh tim kami. Mohon tunggu informasi selanjutnya.',
                    JenisNotifikasi::InApp
                );
            } catch (\Exception $e) {
                \Log::error('Gagal kirim notifikasi komplain diproses', [
                    'komplain_id' => $id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        session()->flash('success', 'Komplain ditandai sedang diproses!');
    }

    public function selesai(?int $id = null): void
    {
        $id = $id ?? $this->selectedId;

        if (! $id) {
            return;
        }

        $this->validate(['catatan' => 'required|string|min:3']);

        try {
            $komplain = DB::transaction(function () use ($id) {
                $komplain = Komplain::whereKey($id)->lockForUpdate()->first();

                if (! $komplain) {
                    throw new \DomainException('Komplain tidak ditemukan.');
                }

                if ($komplain->status !== 'diproses') {
                    throw new \DomainException('Hanya komplain berstatus diproses yang dapat diselesaikan.');
                }

                $komplain->update([
                    'status' => 'selesai',
                    'catatan_penyelesaian' => $this->catatan,
                    'tanggal_selesai' => now(),
                    'ditangani_oleh' => auth()->id(),
                ]);

                return $komplain;
            });
        } catch (\DomainException $e) {
            session()->flash('error', $e->getMessage());

            return;
        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'Gagal menyelesaikan komplain. Silakan coba lagi.');

            return;
        }

        ActivityLogger::log('selesai_komplain', 'komplain', $id, [
            'nasabah_id' => $komplain->nasabah_id,
        ]);

        if ($komplain->nasabah_id) {
            try {
                ActivityLogger::notify(
                    $komplain->nasabah_id,
                    'Komplain Selesai',
                    'Komplain Anda telah diselesaikan. Catatan: '.$this->catatan,
                    JenisNotifikasi::Both
                );
            } catch (\Exception $e) {
                \Log::error('Gagal kirim notifikasi komplain selesai', [
                    'komplain_id' => $id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->tampilDetail = false;
        $this->selectedId = null;
        $this->catatan = '';
        session()->flash('success', 'Komplain berhasil diselesaikan!');
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }
}

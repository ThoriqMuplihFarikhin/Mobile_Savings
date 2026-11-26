<?php

namespace App\Livewire\Admin;

use App\Helpers\ActivityLogger;
use App\Livewire\Concerns\AuthorizesRole;
use App\Models\AbsensiKolektor;
use App\Models\IzinKolektor;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring Absensi')]
class MonitoringAbsensi extends Component
{
    use AuthorizesRole;

    protected function requiredRole(): string
    {
        return 'admin';
    }

    public string $tanggal;

    public string $search = '';

    public string $statusFilter = '';

    public ?int $selectedKolektorId = null;

    /** @var array<int, string> */
    public array $catatanIzin = [];

    public int $jumlahIzin = 0;

    public int $jumlahBelumAbsen = 0;

    public function mount(): void
    {
        $this->tanggal = now()->toDateString();
    }

    public function updatedTanggal(): void
    {
        if (trim($this->tanggal) === '') {
            $this->tanggal = now()->toDateString();
        }

        $this->selectedKolektorId = null;
    }

    public function keHariIni(): void
    {
        $this->tanggal = now()->toDateString();
        $this->selectedKolektorId = null;
    }

    public function resetFilter(): void
    {
        $this->reset(['search', 'statusFilter']);
    }

    public function selectKolektor(?int $id): void
    {
        $this->selectedKolektorId = $id;
    }

    public function prosesIzin(int $id, string $status): void
    {
        if (! in_array($status, ['disetujui', 'ditolak'], true)) {
            return;
        }

        $izin = DB::transaction(function () use ($id, $status) {
            $izin = IzinKolektor::whereKey($id)->lockForUpdate()->first();

            if (! $izin || $izin->status !== 'pending') {
                return null;
            }

            $catatan = trim((string) ($this->catatanIzin[$id] ?? ''));

            $izin->update([
                'status' => $status,
                'diproses_oleh' => auth()->id(),
                'catatan_admin' => $catatan !== '' ? $catatan : null,
            ]);

            return $izin;
        });

        if (! $izin) {
            session()->flash('error', 'Pengajuan izin tidak dapat diproses.');

            return;
        }

        ActivityLogger::log('proses_izin', 'izin_kolektor', $izin->id, [
            'kolektor_id' => $izin->kolektor_id,
            'status' => $status,
        ]);

        session()->flash('success', 'Pengajuan izin berhasil '.($status === 'disetujui' ? 'disetujui' : 'ditolak').'.');
    }

    public function render(): View
    {
        $tanggalAktif = trim($this->tanggal) !== '' ? $this->tanggal : now()->toDateString();
        $tanggalCarbon = Carbon::parse($tanggalAktif);
        $tanggalStr = $tanggalCarbon->toDateString();

        $kolektors = User::where('role', 'kolektor')
            ->orderBy('name')
            ->get();

        $absensi = AbsensiKolektor::whereIn('kolektor_id', $kolektors->pluck('id'))
            ->where('tanggal', $tanggalStr)
            ->get()
            ->keyBy('kolektor_id');

        $izinHariIniDetail = IzinKolektor::whereIn('kolektor_id', $kolektors->pluck('id'))
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggalStr)
            ->where('tanggal_selesai', '>=', $tanggalStr)
            ->get()
            ->keyBy('kolektor_id');

        $izinHariIni = $izinHariIniDetail->keys();

        $this->jumlahIzin = $izinHariIni->reject(fn ($id) => $absensi->has($id))->count();
        $this->jumlahBelumAbsen = max(0, $kolektors->count() - $absensi->count() - $this->jumlahIzin);

        $searchNeedle = mb_strtolower(trim($this->search));
        $daftarKolektor = $kolektors
            ->filter(function (User $kolektor) use ($searchNeedle, $absensi, $izinHariIni): bool {
                if ($searchNeedle !== '') {
                    $nama = mb_strtolower((string) $kolektor->name);
                    $noHp = mb_strtolower((string) ($kolektor->no_hp ?? ''));
                    if (! str_contains($nama, $searchNeedle) && ! str_contains($noHp, $searchNeedle)) {
                        return false;
                    }
                }

                $sudahAbsen = $absensi->has($kolektor->id);
                $sedangIzin = ! $sudahAbsen && $izinHariIni->contains($kolektor->id);

                return match ($this->statusFilter) {
                    'hadir' => $sudahAbsen,
                    'izin' => $sedangIzin,
                    'belum' => ! $sudahAbsen && ! $sedangIzin,
                    default => true,
                };
            })
            ->values();

        $izinPending = IzinKolektor::with('kolektor')
            ->whereIn('kolektor_id', $kolektors->pluck('id'))
            ->where('status', 'pending')
            ->latest()
            ->get();

        $selectedAbsen = $this->selectedKolektorId
            ? $absensi->get($this->selectedKolektorId)
            : null;

        $tanggalAbsen = AbsensiKolektor::whereIn('kolektor_id', $kolektors->pluck('id'))
            ->select('tanggal')
            ->selectRaw('count(distinct kolektor_id) as total')
            ->groupBy('tanggal')
            ->get()
            ->mapWithKeys(fn ($item) => [Carbon::parse($item->tanggal)->format('Y-m-d') => (int) $item->total])
            ->toArray();

        $tanggalIzin = [];
        $semuaIzin = IzinKolektor::whereIn('kolektor_id', $kolektors->pluck('id'))
            ->where('status', 'disetujui')
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        foreach ($semuaIzin as $izin) {
            $mulai = Carbon::parse($izin->tanggal_mulai);
            $selesai = Carbon::parse($izin->tanggal_selesai);
            while ($mulai->lte($selesai)) {
                $key = $mulai->format('Y-m-d');
                $tanggalIzin[$key] = ($tanggalIzin[$key] ?? 0) + 1;
                $mulai->addDay();
            }
        }

        $tandaKalender = [];
        $semuaTanggal = array_unique(array_merge(array_keys($tanggalAbsen), array_keys($tanggalIzin)));
        foreach ($semuaTanggal as $tgl) {
            $tandaKalender[$tgl] = [
                'absen' => $tanggalAbsen[$tgl] ?? 0,
                'izin' => $tanggalIzin[$tgl] ?? 0,
            ];
        }

        return view('livewire.admin.monitoring-absensi', compact(
            'kolektors',
            'daftarKolektor',
            'absensi',
            'tanggalCarbon',
            'selectedAbsen',
            'izinHariIni',
            'izinHariIniDetail',
            'izinPending',
            'tandaKalender',
        ));
    }
}

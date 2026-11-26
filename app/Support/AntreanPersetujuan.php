<?php

namespace App\Support;

use App\Models\IzinKolektor;
use App\Models\KepesertaanPaket;
use App\Models\Komplain;
use App\Models\NasabahProfil;
use App\Models\SetoranKolektorKantor;
use App\Models\TransaksiPenarikan;
use Illuminate\Http\Request;

class AntreanPersetujuan
{
    /**
     * Cache internal per-request untuk mencegah pengulangan 21 query COUNT
     * saat sidebar, topbar, dan bottom-nav di-render pada request yang sama.
     *
     * @var array{penarikan: int, verifikasi: int, setoran_kantor: int, komplain: int, izin: int, bermasalah: int, tinjauan: int}|null
     */
    protected static ?array $memoizedRingkas = null;

    /**
     * Hitungan tiap antrean persetujuan admin: satu query agregat per antrean.
     * Menggunakan in-request cache agar konsisten dan ringan dalam satu siklus render.
     *
     * @return array{penarikan: int, verifikasi: int, setoran_kantor: int, komplain: int, izin: int, bermasalah: int, tinjauan: int}
     */
    public static function ringkas(bool $fresh = false): array
    {
        if (! $fresh) {
            if (app()->bound('request') && ($request = request()) instanceof Request) {
                $cached = $request->attributes->get('__memoized_antrean_ringkas');
                if (is_array($cached)) {
                    return $cached;
                }
            } elseif (static::$memoizedRingkas !== null) {
                return static::$memoizedRingkas;
            }
        }

        $ringkas = [
            'penarikan' => TransaksiPenarikan::where('status', 'pending')->count(),
            'verifikasi' => NasabahProfil::where('status_pendaftaran', 'pending_verifikasi')->count(),
            'setoran_kantor' => SetoranKolektorKantor::where('status', 'pending')->count(),
            'komplain' => Komplain::where('status', 'baru')->count(),
            'izin' => IzinKolektor::where('status', 'pending')->count(),
            'bermasalah' => KepesertaanPaket::where('status_alert', 'perlu_review')->count(),
            'tinjauan' => TransaksiPenarikan::where('metode_verifikasi', 'tanpa_verifikasi_offline')
                ->whereNull('hasil_tinjauan')->count(),
        ];

        if (app()->bound('request') && ($request = request()) instanceof Request) {
            $request->attributes->set('__memoized_antrean_ringkas', $ringkas);
        }

        return static::$memoizedRingkas = $ringkas;
    }

    /**
     * Reset cache in-request (berguna pada unit/feature test).
     */
    public static function reset(): void
    {
        static::$memoizedRingkas = null;
        if (app()->bound('request') && ($request = request()) instanceof Request) {
            $request->attributes->remove('__memoized_antrean_ringkas');
        }
    }

    /**
     * Total antrean untuk lencana jumlah pada navigasi.
     */
    public static function total(bool $fresh = false): int
    {
        return array_sum(static::ringkas($fresh));
    }
}

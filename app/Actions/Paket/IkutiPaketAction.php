<?php

namespace App\Actions\Paket;

use App\Models\AdminSetting;

class IkutiPaketAction
{
    /**
     * Teks komitmen bila admin belum menyetel `teks_komitmen_paket`.
     */
    public const TEKS_KOMITMEN_DEFAULT = 'Saya menyatakan mengikuti paket tabungan ini secara sukarela, '
        .'memahami aturan setoran harian, ketentuan tunggakan, dan waktu pencairan paket, '
        .'serta bersedia mematuhi seluruh ketentuan yang berlaku.';

    /**
     * Teks komitmen yang berlaku: setelan admin, bila belum ada memakai default kode.
     */
    public static function teksKomitmen(): string
    {
        return AdminSetting::get('teks_komitmen_paket', self::TEKS_KOMITMEN_DEFAULT)
            ?? self::TEKS_KOMITMEN_DEFAULT;
    }
}

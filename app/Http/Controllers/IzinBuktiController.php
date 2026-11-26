<?php

namespace App\Http\Controllers;

use App\Models\IzinKolektor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IzinBuktiController extends Controller
{
    public function show(IzinKolektor $izin): StreamedResponse
    {
        $user = Auth::user();

        abort_unless($user !== null, 403);

        $berwenang = $user->isAdmin() || (int) $izin->kolektor_id === (int) $user->id;
        abort_unless($berwenang, 403);

        $path = $izin->bukti_path;

        if ($path === null || ! Storage::disk('local')->exists($path)) {
            if ($path !== null && Storage::disk('public')->exists($path)) {
                report(new \RuntimeException("Berkas bukti izin masih berada di disk public: {$path}"));
            }

            abort(404);
        }

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

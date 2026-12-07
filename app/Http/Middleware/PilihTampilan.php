<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memilih tampilan website publik: "baru" (resources/views/baru) atau "lama" (file asli).
 *
 * - Bawaan diatur di .env:  TAMPILAN=baru  atau  TAMPILAN=lama
 * - Untuk membandingkan di browser: buka ?tampilan=lama atau ?tampilan=baru sekali,
 *   pilihan itu diingat selama sesi browser tersebut.
 *
 * File tampilan lama tidak diubah sama sekali, jadi kembali ke tampilan lama cukup ganti .env.
 * Halaman admin tidak terpengaruh.
 */
class PilihTampilan
{
    public const PILIHAN = ['baru', 'lama'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin', 'admin/*')) {
            $tampilan = config('app.tampilan', 'baru');

            if ($request->hasSession()) {
                $pilih = $request->query('tampilan');
                if (in_array($pilih, self::PILIHAN, true)) {
                    $request->session()->put('tampilan', $pilih);
                }
                $tampilan = $request->session()->get('tampilan', $tampilan);
            }

            if ($tampilan === 'baru') {
                // View di resources/views/baru dipakai lebih dulu; yang tidak ada di sana tetap memakai file asli.
                View::getFinder()->prependLocation(resource_path('views/baru'));
            }
        }

        return $next($request);
    }
}

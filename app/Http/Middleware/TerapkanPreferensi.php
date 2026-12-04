<?php

namespace App\Http\Middleware;

use App\Http\Controllers\PreferensiController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menerapkan pilihan bahasa dan tema dari cookie di setiap halaman.
 * Didaftarkan di bootstrap/app.php.
 */
class TerapkanPreferensi
{
    public function handle(Request $request, Closure $next): Response
    {
        // Bahasa: jika cookie berisi kode yang dikenal, pakai bahasa itu.
        // Jika tidak, tetap memakai APP_LOCALE dari file .env (Bahasa Indonesia).
        $bahasa = $request->cookie('bahasa');
        if (array_key_exists((string) $bahasa, PreferensiController::BAHASA)) {
            app()->setLocale($bahasa);
        }

        // Tema: dikirim ke semua view sebagai variabel $tema
        $tema = $request->cookie('tema');
        View::share('tema', in_array($tema, PreferensiController::TEMA, true) ? $tema : 'system');

        return $next($request);
    }
}

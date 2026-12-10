<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi seluruh halaman admin.
 * Jika belum ada session login, pengguna diarahkan ke halaman login.
 */
class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        if (! $request->session()->get('admin_logged_in') || ! $adminId || ! User::whereKey($adminId)->exists()) {
            $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email']);

            if ($request->isMethod('get')) {
                $request->session()->put('url.intended', $request->fullUrl());
            }

            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $response = $next($request);

        // Mencegah halaman admin tampil dari cache browser setelah logout (tombol Back).
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}

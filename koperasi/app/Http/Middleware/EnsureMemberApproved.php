<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Anggota yang pendaftarannya belum disetujui admin tidak boleh
 * mengajukan pinjaman atau konfirmasi pembayaran.
 */
class EnsureMemberApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isApproved()) {
            return redirect()->route('dashboard')
                ->with('warning', 'Akun Anda belum disetujui admin. Fitur pinjaman belum dapat digunakan.');
        }

        return $next($request);
    }
}

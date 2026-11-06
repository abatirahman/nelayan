<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pastikan user terautentikasi dan memiliki salah satu role yang diizinkan.
     *
     * Contoh pemakaian: ->middleware('role:admin') atau ->middleware('role:admin,petugas')
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk tindakan ini.');
        }

        return $next($request);
    }
}

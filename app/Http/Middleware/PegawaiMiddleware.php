<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PegawaiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && in_array(auth()->user()->role, ['admin', 'pegawai'])) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Hanya pegawai atau admin yang dapat mengakses halaman ini.');
    }
}
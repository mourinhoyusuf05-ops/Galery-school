<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Allow only visitors with the admin role.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('visitor.role') !== 'admin') {
            abort(403, 'Halaman ini hanya dapat diakses oleh admin sekolah.');
        }

        return $next($request);
    }
}

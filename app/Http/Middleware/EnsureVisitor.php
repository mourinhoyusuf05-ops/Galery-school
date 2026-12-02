<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVisitor
{
    /**
     * Allow only guests who already entered as a member or an admin.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('visitor.token')) {
            return redirect()
                ->route('login')
                ->with('status', 'Silakan masuk terlebih dahulu untuk melihat galeri.');
        }

        return $next($request);
    }
}

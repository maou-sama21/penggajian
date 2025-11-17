<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRolePresensi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
    if (in_array(auth()->user()->role, ['sales', 'staff'])) {
        $presensi = \App\Models\Presensi::whereDate('created_at', now())
            ->where('user_id', auth()->id())
            ->exists();

        if (!$presensi) {
            return redirect()->route('presensi.foto');
        }
    }

    return $next($request);
}

}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMagasinier
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->isMagasinier()) {
            abort(403, 'Accès réservé au magasinier.');
        }

        return $next($request);
    }
}
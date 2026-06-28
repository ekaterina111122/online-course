<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CheckTutorVerif
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && $user->role === 'tutor' && $user->verif_status !== 'approved') {
            return redirect()->route('tutor.pending');
        }
        return $next($request);
    }
}
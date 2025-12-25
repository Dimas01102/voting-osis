<?php

namespace App\Http\Middleware;

use App\Models\VotingSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VotingActiveMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $votingSetting = VotingSetting::current();

        if (!$votingSetting->isVotingActive()) {
            return redirect()->route('siswa.voting')->with('error', 'Voting sedang tidak aktif.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckWalletBalance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $patient = $request->route('patient');
        $visit = $request->route('visit');

        if (!$patient && $visit) {
            $patient = $visit->patient;
        }

        if ($patient) {
            $wallet = $patient->wallet;
            $minBalance = $patient->wallet_minimum_balance ?? 0;

            if (!$wallet || $wallet->balance < $minBalance) {
                return redirect()->route('doctor.portal.dashboard')->with('error', "Cannot open patient file: Wallet balance ({$wallet->balance}) is below the minimum required balance ({$minBalance}).");
            }
        }

        return $next($request);
    }
}

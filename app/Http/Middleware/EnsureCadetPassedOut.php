<?php

namespace App\Http\Middleware;

use App\Models\Cadet;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCadetPassedOut
{
    /**
     * Allow certificate generation only for cadets with "Passed Out" status.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cadet = $request->route('cadet');

        if (! $cadet instanceof Cadet && $cadet !== null) {
            $cadet = Cadet::find($cadet);
        }

        if (! $cadet) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Cadet record not found.',
                ], 404);
            }

            $fallbackRoute = $request->user()?->isUser() ? 'user.portal' : 'cadets.index';

            return redirect()->route($fallbackRoute)
                ->with('error', 'Cadet record not found.');
        }

        if ($cadet->status !== 'Passed Out') {
            $message = "Certificate cannot be generated for \"{$cadet->name}\" because current status is \"{$cadet->status}\". Only \"Passed Out\" cadets are eligible.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => $message,
                ], 403);
            }

            if ($request->user()?->isUser()) {
                return redirect()->route('user.portal')
                    ->with('error', $message);
            }

            return redirect()->route('cadets.show', $cadet)
                ->with('error', $message);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserPortalController extends Controller
{
    /**
     * Display the logged-in cadet's personal portal.
     */
    public function dashboard(): View
    {
        $user = Auth::user()->load('cadet.unit');
        $cadet = $user->cadet;

        return view('user.portal', compact('user', 'cadet'));
    }

    /**
     * Display the logged-in cadet's own printable certificate (if Passed Out).
     */
    public function certificate(Request $request): View|RedirectResponse
    {
        $cadet = Auth::user()->cadet?->load('unit');

        if (! $cadet) {
            return redirect()->route('user.portal')
                ->with('error', 'No cadet profile is linked to your account. Please contact the Admin.');
        }

        if (! $cadet->is_passed_out) {
            $message = "Certificate cannot be generated because your current status is \"{$cadet->status}\". Only \"Passed Out\" cadets are eligible.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()->route('user.portal')
                ->with('error', $message);
        }

        return view('cadets.certificate', compact('cadet'));
    }

    /**
     * Update the logged-in user's own password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Please enter your current password.',
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'New password must be at least 6 characters long.',
            'password.confirmed' => 'New password confirmation does not match.',
            'password.different' => 'New password must be different from your current password.',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('user.portal')
            ->with('success', 'Your password has been updated successfully.');
    }
}

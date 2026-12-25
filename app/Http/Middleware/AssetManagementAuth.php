<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AssetManagementAuth
{
    /**
     * Memeriksa autentikasi khusus Asset Management.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        /*
         * VR-AM-ACCESS-001
         * VR-AM-ACCESS-002
         * VR-AM-ACCESS-003
         * VR-AM-ACCESS-004
         * VR-AM-AUTH-007
         */

        // Pertahankan session Asset Management yang sudah aktif.
        if ($request->session()->get('asset_management_authenticated')) {
            return $next($request);
        }

        // Pulihkan autentikasi melalui Remember Me.
        if (Auth::check()) {
            $user = Auth::user();

            if ($user && $user->role === 'admin') {
                $request->session()->put([
                    'asset_management_authenticated' => true,
                    'asset_management_user_id' => $user->id,
                ]);

                return $next($request);
            }

            Auth::logout();
        }

        return redirect()->route('auth.login');
    }
}

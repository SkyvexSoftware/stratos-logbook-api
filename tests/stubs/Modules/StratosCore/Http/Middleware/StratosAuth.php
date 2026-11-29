<?php

namespace Modules\StratosCore\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Test mirror of Modules\StratosCore\Http\Middleware\StratosAuth, so this
 * module's suite can run without Stratos Core installed. Keep in sync with
 * the real class in SkyvexSoftware/stratos-core-api-phpvms7, which extends
 * phpVMS's ApiAuth: the Bearer token is copied to X-API-KEY and the pilot is
 * found by users.api_key.
 */
class StratosAuth
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->bearerToken() !== null) {
            $request->headers->set('X-API-KEY', $request->bearerToken());
        }

        $key = $request->header('X-API-KEY');
        $user = $key ? User::where('api_key', $key)->first() : null;

        if ($user === null) {
            return response()->json(['error' => ['code' => '401', 'message' => 'Invalid or missing API key']], 401);
        }

        Auth::setUser($user);

        return $next($request);
    }
}

<?php

namespace Modules\StratosCore\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Test mirror of Modules\StratosCore\Http\Middleware\StratosHeaders, so this
 * module's suite can run without Stratos Core installed. Keep in sync with
 * the real class in SkyvexSoftware/stratos-core-api-phpvms7.
 */
class StratosHeaders
{
    private const HEADERS = [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
        'Access-Control-Allow-Headers' => 'Authorization, Content-Type, Accept, X-Requested-With, X-Stratos-Version, X-Stratos-Cache',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $request->isMethod('OPTIONS') ? response()->noContent() : $next($request);

        foreach (self::HEADERS as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }
}

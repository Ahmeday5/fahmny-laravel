<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Forces every request that passes through it to be treated as expecting
 * a JSON response, regardless of its `Accept` header.
 *
 * Applied to the `api` middleware group (see `bootstrap/app.php`) so that
 * validation failures, authentication redirects, and any other
 * framework-level response Laravel would otherwise render as HTML for a
 * browser-like request always come back as JSON on API routes — matching
 * the unified response format from the API Foundation.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}

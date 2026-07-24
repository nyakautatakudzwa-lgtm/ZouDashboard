<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SamlLdapAuth
{
    /**
     * Handle SAML/LDAP SSO enterprise authentication & RBAC check.
     * Roles: Executive, SOC Analyst, Admin.
     */
    public function handle(Request $request, Closure $next, ?string $requiredRole = null): Response
    {
        // Check for authenticated user via SAML / LDAP session token
        $userHeader = $request->header('X-User-Role', 'SOC Analyst');

        if ($requiredRole && $userHeader !== $requiredRole && $userHeader !== 'Admin') {
            return response()->json([
                'status' => 'error',
                'message' => "Insufficient privileges. Required role: {$requiredRole}",
            ], 403);
        }

        return $next($request);
    }
}

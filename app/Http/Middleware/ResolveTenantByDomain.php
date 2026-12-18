<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantByDomain
{
    /**
     * Handle an incoming request and resolve the active portfolio tenant.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rawHost = $request->getHost();
        $normalizedHost = strtolower(trim(preg_replace('/^www\./i', '', $rawHost)));

        // 1. Determinar si el host coincide con un dominio personalizado registrado
        $customTenant = User::findByHost($normalizedHost);
        $isCustomTenant = false;

        $defaultHosts = ['localhost', '127.0.0.1', 'portfolio.test'];
        $defaultAppHost = strtolower(parse_url(config('app.url', ''), PHP_URL_HOST) ?: '');
        if ($defaultAppHost) {
            $defaultHosts[] = $defaultAppHost;
        }

        if ($customTenant && ! in_array($normalizedHost, $defaultHosts, true)) {
            $tenant = $customTenant;
            $isCustomTenant = true;
        } else {
            // Fallback al cliente primario en el dominio por defecto / local
            $tenant = $customTenant ?? User::getPrimaryClient();
            $isCustomTenant = false;
        }

        // 2. Registrar el inquilino activo en el contenedor de servicios y vistas
        if ($tenant) {
            app()->instance('currentTenant', $tenant);
            app()->instance('isCustomTenant', $isCustomTenant);
            $request->attributes->set('tenant', $tenant);
            $request->attributes->set('isCustomTenant', $isCustomTenant);

            View::share('tenant', $tenant);
            View::share('primaryAuthor', $tenant);
            View::share('isCustomTenant', $isCustomTenant);
        }

        return $next($request);
    }
}

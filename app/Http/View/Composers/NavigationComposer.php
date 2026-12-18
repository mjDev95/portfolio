<?php

namespace App\Http\View\Composers;

use App\Models\ContentType;
use App\Models\User;
use App\Services\PortfolioCacheService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NavigationComposer
{
    /**
     * Bind public active content types to the view.
     */
    public function compose(View $view): void
    {
        $existing = $view->getData()['navContentTypes'] ?? null;
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();
        $isCustomTenant = app()->bound('isCustomTenant') ? (bool) app('isCustomTenant') : false;

        $cacheKey = $isCustomTenant ? ($tenant?->id ?? 'default') : 'platform_default';

        $rawTypes = $existing ?? PortfolioCacheService::rememberTenantPublicContentTypes($cacheKey, function () use ($tenant, $isCustomTenant) {
            if (! Schema::hasTable('content_types')) {
                return [];
            }

            $query = ContentType::query()->where('is_public', true);

            // En un dominio de cliente personalizado, filtrar estrictamente los CPTs de ese cliente
            if ($isCustomTenant && $tenant) {
                $tenantUserIds = $tenant->getTenantUserIds();
                $query->where(function ($q) use ($tenantUserIds) {
                    $q->whereIn('user_id', $tenantUserIds)
                        ->orWhereHas('users', fn ($u) => $u->whereIn('users.id', $tenantUserIds));
                });
            }

            return $query->orderBy('order')
                ->get()
                ->map(fn (ContentType $type) => [
                    'name' => $type->name,
                    'slug' => $type->slug,
                    'public_route_slug' => $type->public_route_slug,
                ])
                ->all();
        });

        $navContentTypes = collect($rawTypes)->map(function ($item) {
            if ($item instanceof \__PHP_Incomplete_Class) {
                return null;
            }

            if ($item instanceof ContentType) {
                return (object) [
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'public_route_slug' => $item->public_route_slug,
                ];
            }

            if (is_array($item)) {
                $slug = $item['public_route_slug'] ?? $item['slug'] ?? '';
                if (empty($slug) || str_contains((string) $slug, '\\')) {
                    return null;
                }

                return (object) [
                    'name' => $item['name'] ?? ucfirst($slug),
                    'slug' => $item['slug'] ?? $slug,
                    'public_route_slug' => $slug,
                ];
            }

            if (is_object($item)) {
                $slug = $item->public_route_slug ?? $item->slug ?? '';
                if (empty($slug) || str_contains((string) $slug, '\\')) {
                    return null;
                }

                return (object) [
                    'name' => $item->name ?? ucfirst($slug),
                    'slug' => $item->slug ?? $slug,
                    'public_route_slug' => $slug,
                ];
            }

            $str = trim((string) $item);
            if (empty($str) || str_contains($str, '\\')) {
                return null;
            }

            return (object) [
                'name' => ucfirst($str),
                'slug' => $str,
                'public_route_slug' => $str,
            ];
        })->filter(fn ($item) => ! empty($item?->public_route_slug))->values();

        $view->with('navContentTypes', $navContentTypes);
        $view->with('primaryAuthor', $tenant);
        $view->with('tenant', $tenant);
    }
}

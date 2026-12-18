<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\ContentType;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();
        $isCustom = app()->bound('isCustomTenant') ? (bool) app('isCustomTenant') : false;
        $tenantUserIds = $tenant ? $tenant->getTenantUserIds() : [];

        $cptProyectos = ContentType::where('slug', Project::TYPE_SLUG)
            ->where('is_public', true)
            ->first();

        $blogCpt = ContentType::where('slug', Post::TYPE_SLUG)
            ->where('is_public', true)
            ->first();

        $projects = Project::when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->showcase(6)
            ->get();

        $latestPosts = Post::when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->latestEditorial(1)
            ->get();

        return view('home', [
            'projects' => $projects,
            'featuredProjects' => $projects,
            'featuredContents' => $projects,
            'cptProyectos' => $cptProyectos,
            'latestPosts' => $latestPosts,
            'blogCpt' => $blogCpt,
            'tenant' => $tenant,
        ]);
    }
}

<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();

        return view('about', [
            'tenant' => $tenant,
            'author' => $tenant,
        ]);
    }
}

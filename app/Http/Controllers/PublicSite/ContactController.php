<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSite\StoreContactMessageRequest;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Muestra la vista breve de contacto (Foto + Formulario).
     */
    public function show(Request $request): View
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();

        return view('contact', [
            'tenant' => $tenant,
            'author' => $tenant,
        ]);
    }

    /**
     * Compatibilidad invocable para rutas heredadas.
     */
    public function __invoke(Request $request): View
    {
        return $this->show($request);
    }

    /**
     * Procesa y almacena el mensaje de contacto.
     */
    public function store(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();

        Message::create([
            'user_id' => $tenant?->id,
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'budget_range' => $request->validated('budget_range'),
            'message' => $request->validated('message'),
            'ip_address' => $request->ip(),
        ]);

        $successMessage = '¡Gracias por tu mensaje! Me pondré en contacto contigo a la brevedad.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ], 200);
        }

        return back()->with('success', $successMessage);
    }
}

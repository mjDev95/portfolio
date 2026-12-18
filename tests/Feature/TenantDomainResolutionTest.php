<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\ContentType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantDomainResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Asegurar roles base
        Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Super Administrador']);
        Role::firstOrCreate(['slug' => 'user'], ['name' => 'Cliente']);
    }

    public function test_default_host_resolves_primary_author_mario_galicia(): void
    {
        $primaryUser = User::where('email', 'mjgaliciab@gmail.com')->first();
        if (! $primaryUser) {
            $primaryUser = User::factory()->create([
                'name' => 'Mario Galicia',
                'email' => 'mjgaliciab@gmail.com',
                'slug' => 'mario-galicia',
                'custom_domain' => 'portfolio.test',
                'is_active' => true,
            ]);
        } else {
            $primaryUser->update([
                'slug' => 'mario-galicia',
                'custom_domain' => 'portfolio.test',
                'is_active' => true,
            ]);
        }

        $response = $this->withServerVariables(['HTTP_HOST' => 'portfolio.test'])
            ->get('/');

        $response->assertOk();
        $this->assertEquals($primaryUser->id, app('currentTenant')->id);
    }

    public function test_custom_domain_resolves_specific_tenant_and_their_content(): void
    {
        $tenantA = User::factory()->create([
            'name' => 'Estudio Creativo Alpha',
            'email' => 'alpha@estudio.com',
            'slug' => 'estudio-alpha',
            'custom_domain' => 'alpha.design',
            'is_active' => true,
        ]);

        $tenantB = User::factory()->create([
            'name' => 'Consultora Beta',
            'email' => 'beta@consultora.com',
            'slug' => 'consultora-beta',
            'custom_domain' => 'beta.agency',
            'is_active' => true,
        ]);

        $cpt = ContentType::firstOrCreate(
            ['slug' => 'proyectos'],
            [
                'user_id' => $tenantA->id,
                'name' => 'Proyectos',
                'singular_name' => 'Proyecto',
                'public_slug' => 'proyectos',
                'is_public' => true,
                'order' => 1,
            ]
        );

        $tenantA->assignedContentTypes()->syncWithoutDetaching([$cpt->id]);
        $tenantB->assignedContentTypes()->syncWithoutDetaching([$cpt->id]);

        Content::create([
            'user_id' => $tenantA->id,
            'content_type_id' => $cpt->id,
            'title' => 'Proyecto Exclusivo de Alpha',
            'slug' => 'proyecto-exclusivo-alpha',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Content::create([
            'user_id' => $tenantB->id,
            'content_type_id' => $cpt->id,
            'title' => 'Proyecto Exclusivo de Beta',
            'slug' => 'proyecto-exclusivo-beta',
            'status' => 'published',
            'published_at' => now(),
        ]);

        // 1. Petición al dominio de Alpha
        $responseAlpha = $this->get('http://alpha.design/proyectos');

        $responseAlpha->assertOk();
        $responseAlpha->assertSee('Proyecto Exclusivo de Alpha');
        $responseAlpha->assertDontSee('Proyecto Exclusivo de Beta');

        // 2. Petición al dominio de Beta
        $responseBeta = $this->get('http://beta.agency/proyectos');

        $responseBeta->assertOk();
        $responseBeta->assertSee('Proyecto Exclusivo de Beta');
        $responseBeta->assertDontSee('Proyecto Exclusivo de Alpha');
    }

    public function test_custom_domain_renders_personalized_branding_and_identity(): void
    {
        $tenantCustom = User::factory()->create([
            'name' => 'Valentina Rossi',
            'email' => 'valentina@rossidesign.com',
            'slug' => 'valentina-rossi',
            'custom_domain' => 'rossidesign.com',
            'headline' => 'Alta Costura & Dirección Creativa',
            'is_active' => true,
        ]);

        $response = $this->get('http://rossidesign.com/');

        $response->assertOk();
        $response->assertSee('Soy Valentina');
        $response->assertSee('valentina@rossidesign.com');
        $response->assertSee('Alta Costura &amp; Dirección Creativa', false);
        $response->assertDontSee('Soy Mario');
        $response->assertDontSee('mjgaliciab@gmail.com');
    }

    public function test_suspended_tenant_returns_401_on_their_domain(): void
    {
        User::factory()->create([
            'name' => 'Cliente Moroso',
            'email' => 'moroso@cliente.com',
            'slug' => 'cliente-moroso',
            'custom_domain' => 'clientesuspendido.com',
            'is_active' => false,
        ]);

        $activeUser = User::where('email', 'mjgaliciab@gmail.com')->first();
        if ($activeUser) {
            $activeUser->update([
                'slug' => 'mario-galicia',
                'custom_domain' => 'portfolio.test',
                'is_active' => true,
            ]);
        }

        // Petición al dominio suspendido debe responder 401
        $responseSuspended = $this->get('http://clientesuspendido.com/');

        $responseSuspended->assertStatus(401);

        // Petición al dominio activo debe responder 200
        $responseActive = $this->get('http://portfolio.test/');

        $responseActive->assertOk();
    }

    public function test_admin_can_update_user_slug_and_custom_domain(): void
    {
        $admin = User::where('email', 'admin@admin.com')->first();
        if (! $admin) {
            $admin = User::factory()->create([
                'email' => 'admin@admin.com',
                'role_id' => 1,
                'is_active' => true,
            ]);
        }

        $client = User::factory()->create([
            'name' => 'Cliente Original',
            'email' => 'cliente_nuevo@test.com',
            'role_id' => 2,
            'slug' => 'cliente-original',
            'custom_domain' => null,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.users.update', $client->id), [
                'name' => 'Cliente Renombrado',
                'email' => 'cliente_nuevo@test.com',
                'slug' => 'cliente-renombrado',
                'custom_domain' => 'https://mi-dominio-propio.com/',
                'role_id' => 2,
                'is_active' => true,
            ]);

        $response->assertRedirect(route('admin.users.index'));

        $client->refresh();
        $this->assertEquals('cliente-renombrado', $client->slug);
        // Debe haberse limpiado el protocolo https:// y la barra final
        $this->assertEquals('mi-dominio-propio.com', $client->custom_domain);
    }
}

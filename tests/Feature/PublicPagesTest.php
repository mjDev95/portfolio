<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Hola');
        $response->assertSee('Sitios web lanzados');
        $response->assertSee('Años de experiencia');
        $response->assertSee('Inicio');
        $response->assertSee('Sobre mí');
        $response->assertSee('Contacto');
    }

    public function test_about_page_renders_successfully_with_schema_org_and_stack(): void
    {
        $response = $this->get('/sobre-mi');

        $response->assertOk();
        $response->assertSee('Mario Joaquín Galicia Blanco');
        $response->assertSee('Mario Galicia');
        $response->assertSee('instant-photo-card');
        $response->assertSee('Follow me');
        $response->assertSee('data-services-ribbon', false);
        $response->assertSee('data-services-marquee', false);
        $response->assertSee('Full-Stack Developer');
        $response->assertSee('Product Designer');
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type": "Person"', false);
        $response->assertSee('"@type": "ProfilePage"', false);
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('FAQ');
        $response->assertSee('¿Cómo es el proceso de trabajo desde el primer contacto hasta el lanzamiento?');
        $response->assertSee('Stack Tecnológico &amp; Especialidades', false);
        $response->assertSee('PHP 8.4 Nativo');
        $response->assertSee('Barba.js v2 SPA');
        $response->assertSee('Figma UI/UX Systems');
        $response->assertSee('Experiencia');
        $response->assertSee('Educación');
        $response->assertSee('Denumeris Interactive');
        $response->assertSee('Universidad Tecnológica de Huejotzingo');
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_renders_briefly_with_form_and_photo(): void
    {
        $response = $this->get('/contacto');

        $response->assertOk();
        $response->assertSee('¡SUENA LA', false);
        $response->assertSee('CAMPANA!', false);
        $response->assertSee('RELLENA ESTE FORMULARIO', false);
        $response->assertSee('Enviar ahora');
        $response->assertSee('contact-photo-clean');
        $response->assertSee('data-contact-form', false);
        $response->assertSee('data-contact-feedback', false);
        $response->assertSee('name="company"', false);
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="message"', false);

        // Verifica que no haya breadcrumbs ni cajas redundantes
        $response->assertDontSee('data-detail-breadcrumbs');
        $response->assertDontSee('WordPress Architecture');
        $response->assertDontSee('Scope of Work');
        $response->assertDontSee('contact-portrait-card');
        $response->assertDontSee('contact-form-card');
    }

    public function test_contact_form_submits_message_successfully_via_json(): void
    {
        $payload = [
            'name' => 'Ana Martínez',
            'email' => 'ana@example.com',
            'message' => 'Hola, me gustaría cotizar el desarrollo de un portal editorial a la medida.',
        ];

        $response = $this->postJson('/contacto', $payload);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('messages', [
            'name' => 'Ana Martínez',
            'email' => 'ana@example.com',
            'message' => 'Hola, me gustaría cotizar el desarrollo de un portal editorial a la medida.',
        ]);
    }

    public function test_contact_form_validation_fails_when_fields_are_missing(): void
    {
        $response = $this->postJson('/contacto', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_honeypot_rejects_spambots(): void
    {
        $payload = [
            'name' => 'Spambot 3000',
            'email' => 'bot@spammer.com',
            'message' => 'Buy cheap links now',
            'company' => 'Bot Enterprise LLC',
        ];

        $response = $this->postJson('/contacto', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['company']);
        $this->assertDatabaseMissing('messages', [
            'email' => 'bot@spammer.com',
        ]);
    }
}

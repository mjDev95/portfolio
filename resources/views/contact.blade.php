@extends('layouts.app')

@section('title', 'Contacto — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'))
@section('meta_description', 'Contáctanos y creemos algo increíble juntos. ¡Alcancemos la grandeza!')
@section('canonical', url()->current())
@section('og_title', 'Contacto — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'))
@section('og_description', 'Contáctanos y creemos algo increíble juntos. ¡Alcancemos la grandeza!')
@section('og_type', 'website')
@section('namespace', 'contact')

@push('head')
{{-- Datos Estructurados Schema.org (ContactPage) --}}
@php
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => 'Contacto — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'),
        'description' => 'Canales de contacto directo: formulario de contacto y correo electrónico.',
        'url' => route('contact'),
        'mainEntity' => [
            '@type' => 'Person',
            'name' => $author->name ?? 'Mario Joaquín Galicia Blanco',
            'email' => $author->email ?? 'mjgaliciab@gmail.com',
            'jobTitle' => $author->headline ?? 'WordPress Architect & Front-End Engineer',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Ciudad de México',
                'addressCountry' => 'MX',
            ],
            'sameAs' => !empty($isCustomTenant) ? [] : [
                'https://github.com/mariojoaquingalicia',
                'https://www.linkedin.com/in/mario-joaquin-galicia/',
                'https://www.awwwards.com',
            ],
        ],
    ];

    $contactPhoto = (!empty($isCustomTenant) && !empty($author?->avatar)) 
        ? $author->avatar_url 
        : (file_exists(public_path('images/contact-hero.webp')) ? asset('images/contact-hero.webp') : asset('storage/media/library/2026/09/principal.webp'));
@endphp
<script type="application/ld+json">
{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="contact-page-wrapper w-100 overflow-hidden min-vh-100 d-flex flex-column justify-content-center">
    <div class="hero-editorial-content py-4 py-lg-5">
        {{-- Contenedor Principal Centrado Fiel a la Referencia --}}
        <div class="contact-hero-wrap">
            <div class="row g-4 g-xl-5 align-items-stretch">
                {{-- Columna Izquierda: Encabezado + Formulario --}}
                <div class="col-12 col-lg-6 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <h1 class="contact-title-monumental mb-2">
                            ¡SUENA LA<br>CAMPANA!
                        </h1>
                        <p class="contact-subtitle-clean m-0">
                            Contáctanos y creemos algo increíble juntos. ¡Alcancemos la grandeza!
                        </p>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" data-contact-form class="d-flex flex-column gap-3">
                        @csrf
                        {{-- Honeypot anti-spam invisible --}}
                        <div class="d-none" aria-hidden="true">
                            <label for="contact-company-trap">Empresa</label>
                            <input type="text" id="contact-company-trap" name="company" tabindex="-1" autocomplete="off">
                        </div>

                        <span class="contact-kicker-clean">
                            RELLENA ESTE FORMULARIO
                        </span>

                        {{-- Nombre --}}
                        <div class="w-100">
                            <label for="contact-name" class="visually-hidden">Nombre*</label>
                            <input type="text" 
                                   id="contact-name" 
                                   name="name" 
                                   required 
                                   class="contact-input-dark" 
                                   placeholder="Nombre*" 
                                   value="{{ old('name') }}"
                                   autocomplete="name">
                        </div>

                        {{-- Correo Electrónico --}}
                        <div class="w-100">
                            <label for="contact-email" class="visually-hidden">Correo electrónico*</label>
                            <input type="email" 
                                   id="contact-email" 
                                   name="email" 
                                   required 
                                   class="contact-input-dark" 
                                   placeholder="Correo electrónico*" 
                                   value="{{ old('email') }}"
                                   autocomplete="email">
                        </div>

                        {{-- Mensaje --}}
                        <div class="w-100">
                            <label for="contact-message" class="visually-hidden">Mensaje*</label>
                            <textarea id="contact-message" 
                                      name="message" 
                                      required 
                                      rows="4" 
                                      class="contact-input-dark" 
                                      placeholder="Mensaje*">{{ old('message') }}</textarea>
                        </div>

                        {{-- Feedback / Mensaje de Estado (Accesible) --}}
                        <div data-contact-feedback class="font-mono text-fluid-xs" role="status" aria-live="polite">
                            @if (session('success'))
                                <span class="text-success">{{ session('success') }}</span>
                            @endif
                        </div>

                        {{-- Botón Ancho Completo estilo "Enviar ahora" --}}
                        <div class="pt-1 w-100">
                            <button type="submit" class="contact-btn-submit" data-magnetic data-magnetic-strength="0.15">
                                Enviar ahora
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Columna Derecha: Foto Fiel a la Referencia --}}
                <div class="col-12 col-lg-6 d-flex align-items-stretch">
                    <div class="contact-photo-clean">
                        <img src="{{ $contactPhoto }}" 
                             alt="{{ $author->name ?? 'Mario Galicia' }}" 
                             loading="eager">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

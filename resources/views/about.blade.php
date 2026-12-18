@extends('layouts.app')

@section('title', 'Sobre mí — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'))
@section('meta_description', 'Perfil profesional y trayectoria de ' . ($author->name ?? 'Mario Joaquín Galicia Blanco') . ': ' . ($author->headline ?? 'Senior Frontend Engineer & Web Architect') . '.')
@section('canonical', url()->current())
@section('og_title', 'Sobre mí — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'))
@section('og_description', ($author->headline ?? 'Senior Frontend Engineer & Web Architect') . '. ' . ($author->bio ? \Illuminate\Support\Str::limit($author->bio, 100) : 'Código limpio y diseño fluido.'))
@section('og_type', 'profile')
@section('namespace', 'about')

@push('head')
{{-- Datos Estructurados Schema.org (@graph: Person, ProfilePage & FAQPage) --}}
@php
    $faqs = [
        [
            'question' => '¿Cómo es el proceso de trabajo desde el primer contacto hasta el lanzamiento?',
            'answer' => 'Comenzamos con una sesión de descubrimiento para entender a fondo tus objetivos de negocio, el alcance y los plazos. A partir de ahí, divido el proyecto en fases claras: alineación de requerimientos, diseño e iteraciones visuales, construcción interactiva y control de calidad. Cada fase cuenta con entregables visibles para que siempre tengas certeza del avance antes de publicar.',
        ],
        [
            'question' => '¿Cómo nos comunicamos y damos seguimiento al avance del proyecto?',
            'answer' => 'Priorizo una comunicación fluida, directa y sin fricciones. Mantenemos canales ágiles (Slack, correo o WhatsApp) para resolver dudas cotidianas y sesiones breves de revisión por videollamada para evaluar avances en entornos de prueba en vivo, asegurando que el feedback se aplique de inmediato.',
        ],
        [
            'question' => '¿Qué sucede si necesitamos realizar ajustes o cambios sobre la marcha?',
            'answer' => 'La flexibilidad es parte esencial del proceso. Al trabajar mediante entregas por fases, revisamos y ajustamos cada etapa antes de avanzar a la siguiente. Si surge una nueva funcionalidad o cambio de alcance, lo analizamos juntos de forma transparente, evaluando su impacto en tiempo y presupuesto sin sorpresas.',
        ],
        [
            'question' => '¿Trabajas con equipos que ya cuentan con sus propios diseñadores o directores de arte?',
            'answer' => 'Sí, es una de mis modalidades de colaboración más habituales. Me integro con naturalidad a flujos de trabajo existentes en Figma, colaborando estrechamente con diseñadores y líderes de producto para garantizar que cada intención visual, detalle tipográfico y animación se traslade al navegador con total fidelidad.',
        ],
        [
            'question' => '¿Cómo es la entrega final y el soporte una vez publicado el sitio?',
            'answer' => 'La entrega incluye la puesta en marcha completa en tu infraestructura, pruebas finales de funcionamiento y una sesión de traspaso con guías claras para que tu equipo pueda gestionar el contenido de forma autónoma. Además, ofrezco un periodo de acompañamiento post-lanzamiento para resolver cualquier duda y asegurar estabilidad operativa.',
        ],
    ];

    $aboutGraph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => route('about') . '#person',
                'name' => $author->name ?? 'Mario Joaquín Galicia Blanco',
                'alternateName' => !empty($isCustomTenant) ? ($author->name ?? 'Autor') : 'Mario Galicia',
                'jobTitle' => $author->headline ?? 'Senior Frontend Engineer & Web Architect',
                'description' => $author->bio ?? ($author->headline ?? 'Perfil profesional.'),
                'url' => route('about'),
                'image' => !empty($isCustomTenant) && !empty($author?->avatar) ? $author->avatar_url : asset('images/avatar.png'),
                'email' => 'mailto:' . ($author->email ?? 'mjgaliciab@gmail.com'),
                'telephone' => !empty($isCustomTenant) ? null : '+525628425556',
                'sameAs' => !empty($isCustomTenant) ? [] : [
                    'https://github.com/mariojoaquingalicia',
                    'https://www.linkedin.com/in/mario-joaquin-galicia/',
                    'https://www.awwwards.com',
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Ciudad de México',
                    'addressRegion' => 'CDMX',
                    'addressCountry' => 'MX',
                ],
            ],
            [
                '@type' => 'ProfilePage',
                '@id' => route('about') . '#webpage',
                'url' => route('about'),
                'name' => 'Sobre mí — ' . ($author->name ?? 'Mario Joaquín Galicia Blanco'),
                'mainEntity' => [
                    '@id' => route('about') . '#person',
                ],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => route('about') . '#faq',
                'mainEntity' => array_map(function ($faq) {
                    return [
                        '@type' => 'Question',
                        'name' => $faq['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq['answer'],
                        ],
                    ];
                }, $faqs),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($aboutGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="about-page-wrapper w-100 overflow-hidden min-vh-100">

    {{-- ─────────────────────────────────────────────────────────────
       HERO EDITORIAL & INSTANT PHOTO (Fiel a la dirección visual de referencia)
       ───────────────────────────────────────────────────────────── --}}
    <div class="container pt-3xl pb-xl">

        {{-- Breadcrumbs Estables (24px constantes sin salto) --}}
        <div class="mb-xl" data-detail-breadcrumbs>
            <x-breadcrumbs :items="[
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Sobre mí', 'url' => null]
            ]" />
        </div>

        {{-- Fila del Hero a 3 Columnas --}}
        <div class="row g-4 g-lg-5 align-items-stretch mb-2xl" data-reveal>
            {{-- Columna Izquierda: Saludo + Scroll Down --}}
            <div class="col-12 col-md-3 d-flex flex-column justify-content-between">
                <div>
                    <span class="font-sans text-fluid-base text-secondary d-block mb-2xs">Hola, soy</span>
                    <h1 class="display-5 font-heading fw-bold text-primary m-0 tracking-tight" data-blur-reveal>
                        {{ $author->name ?? 'Mario Galicia' }}
                    </h1>
                </div>
                <div class="pt-lg pt-md-0 d-none d-md-block">
                    <span class="font-mono text-fluid-xs text-muted text-uppercase tracking-wider">
                        Scroll Down &darr;
                    </span>
                </div>
            </div>

            {{-- Columna Central: Instant Photo Card (Polaroid) --}}
            <div class="col-12 col-md-5 d-flex justify-content-center align-items-center">
                <div class="instant-photo-card w-100 position-relative user-select-none mx-auto d-flex flex-column align-items-center justify-content-center" data-reveal>
                    <div class="instant-photo-frame w-100 overflow-hidden">
                        <img src="{{ !empty($isCustomTenant) && !empty($author?->avatar) ? $author->avatar_url : asset('storage/media/library/2026/09/principal.webp') }}" 
                             alt="{{ $author->name ?? 'Mario Joaquín Galicia Blanco' }} — {{ $author->headline ?? 'Developer & Designer' }}" 
                             class="w-100 h-100 object-fit-cover d-block" 
                             loading="eager">
                    </div>
                    <div class="d-flex justify-content-between align-items-center w-100 my-auto">
                        <span class="font-heading text-fluid-xs fw-bold text-dark m-0 uppercase">Follow me</span>
                        <div class="d-flex align-items-center gap-2xs">
                            @if (!empty($isCustomTenant))
                                <a href="mailto:{{ $author->email }}" 
                                   class="instant-photo-btn rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none font-sans text-fluid-xs fw-bold cursor-pointer" 
                                   title="Email" 
                                   aria-label="Email"
                                   data-magnetic>
                                    @
                                </a>
                                <a href="{{ route('contact') }}" 
                                   class="instant-photo-btn rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none font-sans text-fluid-xs fw-bold cursor-pointer" 
                                   title="Contacto" 
                                   aria-label="Contacto"
                                   data-magnetic>
                                    &nearr;
                                </a>
                            @else
                                <a href="https://www.linkedin.com/in/mario-joaquin-galicia/" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="instant-photo-btn rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none font-sans text-fluid-xs fw-bold cursor-pointer" 
                                   title="LinkedIn" 
                                   aria-label="LinkedIn"
                                   data-magnetic>
                                    in
                                </a>
                                <a href="https://github.com/mariojoaquingalicia" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="instant-photo-btn rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none font-sans text-fluid-xs fw-bold cursor-pointer" 
                                   title="GitHub" 
                                   aria-label="GitHub"
                                   data-magnetic>
                                    gh
                                </a>
                                <a href="https://wa.me/525628425556" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="instant-photo-btn rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none font-sans text-fluid-xs fw-bold cursor-pointer" 
                                   title="WhatsApp" 
                                   aria-label="WhatsApp"
                                   data-magnetic>
                                    wa
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Columna Derecha: Narrativa + Métricas Clave --}}
            <div class="col-12 col-md-4 d-flex flex-column justify-content-between">
                <div>
                    <p class="font-sans text-fluid-base text-secondary lh-relaxed m-0 mb-md">
                        {{ !empty($isCustomTenant) ? ($author->bio ?? $author->headline) : 'Diseño y desarrollo experiencias digitales intuitivas y plataformas web de alto rendimiento que resuelven problemas reales y generan impacto medible.' }}
                    </p>
                </div>
                <div class="d-flex flex-row justify-content-between align-items-end pt-sm border-top-subtle gap-sm">
                    <div>
                        <div class="font-mono text-fluid-sm fw-bold text-brand mb-2xs">★★★★★ {{ !empty($isCustomTenant) ? '5.0' : '4.9/5' }}</div>
                        <p class="font-sans text-fluid-xs text-secondary lh-base m-0">
                            {{ !empty($isCustomTenant) ? 'Compromiso y excelencia' : '21+ Plataformas en producción' }}
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="font-fluid-stat-number text-primary lh-1 mb-2xs" 
                             data-stat-counter 
                             data-stat-target="5" 
                             data-stat-suffix="+">5+</div>
                        <p class="font-sans text-fluid-xs text-secondary lh-base m-0">
                            Años de trayectoria
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────
       CINTA HORIZONTAL MONUMENTAL: DEVELOPER - DESIGNER (Marquee Ribbon)
       ───────────────────────────────────────────────────────────── --}}
    @php
        if (!empty($isCustomTenant)) {
            $aboutDisciplines = [
                'Alta Costura',
                'Dirección Creativa',
                'Patronaje Experimental',
                'Diseño Textil',
                'Pasarela & Editorial',
                'Colecciones Exclusivas',
            ];
        } else {
            $aboutDisciplines = [
                'Full-Stack Developer',
                'Product Designer',
                'Creative Developer',
                'WordPress Architect',
                'UI/UX Systems',
                'Core Web Vitals',
            ];
        }
    @endphp
    <section class="position-relative w-100 py-lg overflow-hidden user-select-none border-top-subtle border-bottom-subtle mb-3xl" data-services-ribbon>
        <div class="marquee-horizontal-viewport position-relative w-100 overflow-hidden d-flex align-items-center" aria-label="Especialidades y disciplinas de servicios">
            <div class="infinite-strip-wrapper d-inline-flex align-items-center flex-shrink-0 text-nowrap will-change-transform lh-1" data-services-marquee>
                {{-- Bloque 1 --}}
                <div class="d-inline-flex align-items-center">
                    @foreach ($aboutDisciplines as $disc)
                        <span class="marquee-discipline font-heading text-primary fw-bold">{{ $disc }}</span>
                        <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                            <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                        </svg>
                    @endforeach
                </div>

                {{-- Bloque 2 (Duplicado idéntico para continuidad infinita sin saltos) --}}
                <div class="d-inline-flex align-items-center" aria-hidden="true">
                    @foreach ($aboutDisciplines as $disc)
                        <span class="marquee-discipline font-heading text-primary fw-bold">{{ $disc }}</span>
                        <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                            <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                        </svg>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Contenedor de Secciones Secundarias --}}
    <div class="container pb-3xl">

    {{-- ─────────────────────────────────────────────────────────────
       SECCIÓN DE EXPERIENCIA & TRAYECTORIA
       ───────────────────────────────────────────────────────────── --}}
    <div class="py-2xl border-top-subtle mb-3xl" data-reveal>
        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-xl">
            
            <h2 class="display-4 font-heading fw-bold text-primary text-uppercase m-0" data-blur-reveal>
                Experiencia
            </h2>
        </div>

        <div class="row g-4 g-lg-5 align-items-center">
            {{-- Columna Visual Izquierda (Next in Line Management) --}}
            <div class="col-12 col-lg-5">
                <div class="aspect-1-1 rounded-3 overflow-hidden bg-surface-subtle">
                    <img src="{{ asset('storage/media/library/f2dc907e-7a47-4e96-b747-a0cac0018f99.webp') }}" 
                         alt="Next in Line Management — Plataforma Editorial" 
                         class="w-100 h-100 object-fit-cover d-block"
                         loading="lazy">
                </div>
            </div>

            {{-- Columna de Listado Editorial Derecha --}}
            <div class="col-12 col-lg-7 d-flex flex-column">
                {{-- Fila 1: Denumeris --}}
                <div class="about-exp-row">
                    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-2xs">
                        <h3 class="font-heading text-fluid-h4 text-primary m-0">
                            Senior Web Developer &amp; Technical Lead
                        </h3>
                        <span class="font-mono text-fluid-xs text-muted">
                            Tiempo Completo &bull; 2021 – Presente
                        </span>
                    </div>
                    <div class="font-sans text-fluid-sm text-brand fw-semibold mb-xs">Denumeris Interactive</div>
                    <p class="font-sans text-fluid-xs text-secondary lh-relaxed m-0">
                        Liderazgo técnico en plataformas de misión crítica para Centro Médico ABC, FLACSO México, Saavi Energía, Corazón Raíz y Grupo Médico San José. Modelado de datos en PHP 8.4 nativo y CPTs desacoplados.
                    </p>
                </div>

                {{-- Fila 2: Práctica Independiente --}}
                <div class="about-exp-row border-bottom-subtle">
                    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-2xs">
                        <h3 class="font-heading text-fluid-h4 text-primary m-0">
                            Consultor Frontend &amp; Creative Technologist
                        </h3>
                        <span class="font-mono text-fluid-xs text-muted">
                            Remoto &bull; 2019 – Presente
                        </span>
                    </div>
                    <div class="font-sans text-fluid-sm text-brand fw-semibold mb-xs">Práctica Independiente</div>
                    <p class="font-sans text-fluid-xs text-secondary lh-relaxed m-0">
                        Consultoría estratégica en ingeniería frontend, auditorías Core Web Vitals y diseño de sistemas en Figma para agencias creativas y startups en México, EE.UU. y LATAM.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────
       SECCIÓN DE EDUCACIÓN & FORMACIÓN ACADÉMICA
       ───────────────────────────────────────────────────────────── --}}
    <div class="py-2xl border-top-subtle mb-3xl" data-reveal>
        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-xl">
            <h2 class="display-4 font-heading fw-bold text-primary text-uppercase m-0" data-blur-reveal>
                Educación
            </h2>
            <span class="font-mono text-fluid-xs text-muted">
                Formación Profesional &bull; Ingeniería &amp; Especialización
            </span>
        </div>

        <div class="row g-4 g-lg-5">
            {{-- Columna 1: Carrera Universitaria --}}
            <div class="col-12 col-lg-6">
                <div class="p-lg-xl p-md bg-surface-subtle rounded-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-xs">
                            <span class="font-mono text-fluid-xs text-brand fw-bold text-uppercase">Grado de Ingeniería</span>
                            <span class="font-mono text-fluid-xs text-muted">2019 – 2023</span>
                        </div>
                        <h3 class="font-heading text-fluid-h4 text-primary fw-bold m-0 mb-xs">
                            Ing. en Entornos Virtuales y Negocios Digitales
                        </h3>
                        <div class="font-sans text-fluid-sm text-brand fw-semibold mb-sm">
                            Universidad Tecnológica de Huejotzingo
                        </div>
                        <p class="font-sans text-fluid-xs text-secondary lh-relaxed m-0">
                            Formación integral en ingeniería de software, arquitectura web cliente-servidor, modelado relacional de bases de datos, sistemas interactivos y metodologías ágiles de desarrollo.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Columna 2: Especializaciones & Aprendizaje Continuo --}}
            <div class="col-12 col-lg-6">
                <div class="p-lg-xl p-md bg-surface-subtle rounded-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-xs">
                            <span class="font-mono text-fluid-xs text-brand fw-bold text-uppercase">Especialización Continua</span>
                            <span class="font-mono text-fluid-xs text-muted">Constante</span>
                        </div>
                        <h3 class="font-heading text-fluid-h4 text-primary fw-bold m-0 mb-xs">
                            Arquitectura Web, Accesibilidad &amp; UI Systems
                        </h3>
                        <div class="font-sans text-fluid-sm text-brand fw-semibold mb-sm">
                            Práctica Profesional &amp; Estándares de la Industria
                        </div>
                        <p class="font-sans text-fluid-xs text-secondary lh-relaxed m-0">
                            Especialización continua en optimización de rendimiento Core Web Vitals, accesibilidad web bajo lineamientos WCAG 2.1/2.2 AA, tokenización matemática fluida y cinemática interactiva con GSAP 3.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────
       SECCIÓN "¿POR QUÉ TRABAJAR CONMIGO?" & STACK TECNOLÓGICO
       ───────────────────────────────────────────────────────────── --}}
    <div class="py-2xl border-top-subtle mb-3xl" data-reveal>
        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-xl">
            
            <h2 class="display-4 font-heading fw-bold text-primary text-uppercase m-0" data-blur-reveal>
                ¿Por qué elegirme a mí?
            </h2>
        </div>

        {{-- 3 Puntos Diferenciadores --}}
        <div class="row g-4 g-lg-5 mb-2xl">
            <div class="col-12 col-md-4">
                <div class="border-top-subtle pt-md h-100 d-flex flex-column">
                    <div class="d-flex align-items-baseline gap-xs mb-xs">
                        <span class="font-mono text-brand fw-bold text-fluid-base">01</span>
                        <h3 class="font-heading text-fluid-h4 text-primary m-0">Arquitectura Sostenible</h3>
                    </div>
                    <p class="font-sans text-fluid-sm text-secondary lh-relaxed m-0">
                        Modelado de datos en PHP 8.4 nativo con Custom Post Types y metaboxes propios. Cero dependencias frágiles, código auditable y eliminación radical de deuda técnica.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="border-top-subtle pt-md h-100 d-flex flex-column">
                    <div class="d-flex align-items-baseline gap-xs mb-xs">
                        <span class="font-mono text-brand fw-bold text-fluid-base">02</span>
                        <h3 class="font-heading text-fluid-h4 text-primary m-0">Paridad Diseño–Código</h3>
                    </div>
                    <p class="font-sans text-fluid-sm text-secondary lh-relaxed m-0">
                        Traducción de sistemas en Figma a tokens CSS matemáticos fluidos con <code>clamp()</code>. Fidelidad subpíxel, consistencia multidispositivo y accesibilidad WCAG 2.1.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="border-top-subtle pt-md h-100 d-flex flex-column">
                    <div class="d-flex align-items-baseline gap-xs mb-xs">
                        <span class="font-mono text-brand fw-bold text-fluid-base">03</span>
                        <h3 class="font-heading text-fluid-h4 text-primary m-0">Rendimiento Core Web Vitals</h3>
                    </div>
                    <p class="font-sans text-fluid-sm text-secondary lh-relaxed m-0">
                        Tiempos de carga ultrarrápidos con LCP &lt; 1.2s, recursos no bloqueantes y puntajes verdes garantizados en Lighthouse para maximizar conversión y SEO.
                    </p>
                </div>
            </div>
        </div>

        {{-- Bloque Conciso de Capacidades Técnicas (Stack) --}}
        <div class="p-lg-xl p-md bg-surface-subtle rounded-3">
            <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-xs mb-md">
                <div>
                    <span class="font-mono text-fluid-xs text-brand fw-bold text-uppercase d-block mb-2xs">
                        Capacidades Principales
                    </span>
                    <h3 class="h4 font-heading fw-bold text-primary m-0">
                        Stack Tecnológico &amp; Especialidades
                    </h3>
                </div>
                <span class="font-mono text-fluid-xs text-muted">
                    PHP 8.4 &bull; ESNext &bull; Figma &bull; Core Web Vitals
                </span>
            </div>

            <ul class="list-unstyled d-flex flex-wrap gap-xs mb-0">
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">PHP 8.4 Nativo</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">WordPress Architecture</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">CPTs &amp; Taxonomías</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Laravel Blade</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">JavaScript Moderno (ESNext)</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">GSAP 3 + ScrollTrigger</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Barba.js v2 SPA</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Lenis Smooth Scroll</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Figma UI/UX Systems</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Fluid CSS (Tokens clamp)</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Accesibilidad (WCAG 2.1)</span></li>
                <li><span class="btn-universal btn-surface btn-sm pointer-events-none">Core Web Vitals</span></li>
            </ul>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────
       SECCIÓN DE PREGUNTAS FRECUENTES (FAQ)
       ───────────────────────────────────────────────────────────── --}}
    <div class="py-2xl border-top-subtle mb-3xl" data-reveal>
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Columna Izquierda: Título Monumental & Descripción --}}
            <div class="col-12 col-lg-4">
                <h2 class="display-2 font-heading fw-bold text-primary text-uppercase m-0 lh-none tracking-tight mb-md" data-blur-reveal>
                    FAQ
                </h2>
                <p class="font-sans text-fluid-sm text-secondary lh-relaxed m-0">
                    ¿Tienes dudas sobre mi proceso de trabajo, tecnologías o modalidad de colaboración? Aquí respondo a las consultas más frecuentes para iniciar con claridad.
                </p>
            </div>

            {{-- Columna Derecha: Acordeón de Preguntas con Hairlines --}}
            <div class="col-12 col-lg-8">
                <div class="d-flex flex-column">
                    @foreach ($faqs as $faq)
                        <details class="faq-item border-top-subtle {{ $loop->last ? 'border-bottom-subtle' : '' }}">
                            <summary class="faq-summary d-flex justify-content-between align-items-center py-md cursor-pointer user-select-none list-unstyled">
                                <h3 class="font-heading text-fluid-h4 fw-bold text-primary m-0 pe-sm lh-snug">
                                    {{ $faq['question'] }}
                                </h3>
                                <span class="faq-icon font-mono text-fluid-h3 text-muted fw-light flex-shrink-0" aria-hidden="true">+</span>
                            </summary>
                            <div class="faq-body pb-md">
                                <p class="font-sans text-fluid-sm text-secondary lh-relaxed m-0">
                                    {{ $faq['answer'] }}
                                </p>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    </div>

</div>
@endsection

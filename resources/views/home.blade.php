@extends('layouts.app')

@section('title', !empty($isCustomTenant) ? ($primaryAuthor->name . ' — ' . ($primaryAuthor->headline ?? config('app.name'))) : 'Mario Joaquín Galicia — WordPress Architect & Front-End Engineer')
@section('meta_description', !empty($isCustomTenant) ? ('Portafolio de ' . $primaryAuthor->name . ': ' . ($primaryAuthor->headline ?? 'Proyectos y trayectoria profesional.')) : 'Portafolio de Mario Joaquín Galicia: WordPress Architect & Front-End Engineer. Custom Themes en PHP nativo, sistemas de diseño en Figma y optimización Core Web Vitals.')
@section('namespace', 'home')

@section('content')
<div class="position-relative">
    {{-- 0. Hero Curtain: Split-Screen Inverted ScrollTrigger Reveal con Portal Zoom --}}
    @include('partials.home.hero-curtain')

    {{-- 1. Hero Editorial & Estadísticas Monumentales (Flujo natural con margen negativo fluido) --}}
    @include('partials.home.hero-editorial')

    {{-- 2. Servicios / What I do? (Editorial Cards Stack) --}}
    @include('partials.home.services')

    {{-- 3. Casos Seleccionados (Editorial Rows & CMS CPTs) --}}
    @include('partials.home.selected-cases')

    {{-- 4. Metodología & Trayectoria en 4 Pasos (Wabi-Sabi) --}}
    @include('partials.home.methodology')

    {{-- 5. Widget Flotante de Última Publicación (Latest News Pill) --}}
    @include('partials.home.latest-news-pill')
</div>
@endsection

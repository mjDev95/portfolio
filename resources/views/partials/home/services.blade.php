{{-- 
  Sección: Cinta Horizontal de Servicios (Services Ribbon / Marquee)
  Diseño editorial minimalista continuo con tipografía display monumental,
  separadores de estrella en cruz de 4 puntas en color de acento (--accent)
  y desplazamiento infinito continuo con reacción a la dirección del scroll.
--}}
@if (!empty($isCustomTenant))
    @php
        $disciplines = [
            'Alta Costura',
            'Dirección Creativa',
            'Patronaje Experimental',
            'Diseño Textil',
            'Pasarela & Editorial',
            'Colecciones Exclusivas',
        ];
    @endphp
    <section class="position-relative w-100 py-xl bg-primary overflow-hidden user-select-none z-index-2" id="services" data-services-ribbon>
        <div class="marquee-horizontal-viewport position-relative w-100 overflow-hidden d-flex align-items-center" aria-label="Especialidades y disciplinas de servicios">
            <div class="infinite-strip-wrapper d-inline-flex align-items-center flex-shrink-0 text-nowrap will-change-transform lh-1" data-services-marquee>
                <div class="d-inline-flex align-items-center">
                    @foreach ($disciplines as $disc)
                        <span class="marquee-discipline font-heading text-primary">{{ $disc }}</span>
                        <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                            <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                        </svg>
                    @endforeach
                </div>
                <div class="d-inline-flex align-items-center" aria-hidden="true">
                    @foreach ($disciplines as $disc)
                        <span class="marquee-discipline font-heading text-primary">{{ $disc }}</span>
                        <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                            <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                        </svg>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@else
    <section class="position-relative w-100 py-xl bg-primary overflow-hidden user-select-none z-index-2" id="services" data-services-ribbon>
        <div class="marquee-horizontal-viewport position-relative w-100 overflow-hidden d-flex align-items-center" aria-label="Especialidades y disciplinas de servicios">
            <div class="infinite-strip-wrapper d-inline-flex align-items-center flex-shrink-0 text-nowrap will-change-transform lh-1" data-services-marquee>
                
                {{-- Bloque 1 --}}
                <div class="d-inline-flex align-items-center">
                    <span class="marquee-discipline font-heading text-primary">WordPress Architecture</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Core Web Vitals</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">UI/UX &amp; Design Systems</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Frontend Engineering</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Desarrollo Web</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                </div>

                {{-- Bloque 2 (Duplicado idéntico para continuidad infinita sin fisuras) --}}
                <div class="d-inline-flex align-items-center" aria-hidden="true">
                    <span class="marquee-discipline font-heading text-primary">WordPress Architecture</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Core Web Vitals</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">UI/UX &amp; Design Systems</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Frontend Engineering</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                    <span class="marquee-discipline font-heading text-primary">Desarrollo Web</span>
                    <svg class="marquee-star-icon d-inline-block flex-shrink-0" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M46 0 H54 V28 Q54 46 72 46 H100 V54 H72 Q54 54 54 72 V100 H46 V72 Q46 54 28 54 H0 V46 H28 Q46 46 46 28 Z" />
                    </svg>
                </div>

            </div>
        </div>
    </section>
@endif

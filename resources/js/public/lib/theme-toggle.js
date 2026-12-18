/**
 * Theme Toggle Handler (Wabi-Sabi Warm Paper vs. Refined Dark Mode)
 * Persists user preference in localStorage and toggles 'dark' / 'light' class on <html>
 * with an organic radial sweep transition powered by the View Transitions API.
 */

let isThemeTransitioning = false;

/**
 * Aplica las clases de tema y sincroniza preferencias
 */
export function setThemeClasses(theme) {
    const root = document.documentElement;
    root.classList.remove('light', 'dark');
    root.classList.add(theme);

    try {
        localStorage.setItem('portfolio-theme', theme);
        localStorage.setItem('theme', theme);
    } catch (e) {
        // En caso de modo incógnito o storage restringido
    }

    const isDark = theme === 'dark';
    const toggleButtons = document.querySelectorAll('#theme-toggle, #mobile-island-theme-toggle, [data-theme-toggle]');
    toggleButtons.forEach((btn) => {
        btn.setAttribute('aria-label', isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
        btn.setAttribute('title', isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
    });

    window.dispatchEvent(new CustomEvent('portfolio:theme-changed', {
        detail: { theme }
    }));
}

/**
 * Transición de barrido radial orgánico desde el punto exacto de interacción
 */
export function switchThemeWithWave(targetTheme, event) {
    const root = document.documentElement;
    if (root.classList.contains(targetTheme)) return;
    if (isThemeTransitioning) return;

    // Si el usuario prefiere reducir el movimiento o el navegador no soporta View Transitions API
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !document.startViewTransition) {
        setThemeClasses(targetTheme);
        return;
    }

    isThemeTransitioning = true;

    // Coordenadas exactas del clic o centro del botón desencadenante
    let x = window.innerWidth / 2;
    let y = window.innerHeight / 2;

    const target = event?.currentTarget || (event?.target?.closest ? event.target.closest('#theme-toggle, #mobile-island-theme-toggle, [data-theme-toggle]') : null);
    if (target && typeof target.getBoundingClientRect === 'function') {
        const rect = target.getBoundingClientRect();
        x = (typeof event?.clientX === 'number' && event.clientX > 0)
            ? event.clientX
            : (rect.left + rect.width / 2);
        y = (typeof event?.clientY === 'number' && event.clientY > 0)
            ? event.clientY
            : (rect.top + rect.height / 2);
    } else if (typeof event?.clientX === 'number' && event.clientX > 0) {
        x = event.clientX;
        y = event.clientY;
    }

    // Radio máximo hasta la esquina más lejana de la pantalla para garantizar cobertura total
    const endRadius = Math.ceil(
        Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y)
        )
    ) + 4;

    root.classList.add('theme-transitioning');

    try {
        const transition = document.startViewTransition(() => {
            setThemeClasses(targetTheme);
        });

        transition.ready.then(() => {
            try {
                const anim = document.documentElement.animate(
                    {
                        clipPath: [
                            `circle(0px at ${x}px ${y}px)`,
                            `circle(${endRadius}px at ${x}px ${y}px)`
                        ]
                    },
                    {
                        duration: 650,
                        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                        pseudoElement: '::view-transition-new(root)'
                    }
                );

                anim.onfinish = () => {
                    root.classList.remove('theme-transitioning');
                    isThemeTransitioning = false;
                };
            } catch (animErr) {
                root.classList.remove('theme-transitioning');
                isThemeTransitioning = false;
            }
        }).catch(() => {
            root.classList.remove('theme-transitioning');
            isThemeTransitioning = false;
        });

        transition.finished.finally(() => {
            root.classList.remove('theme-transitioning');
            isThemeTransitioning = false;
        });
    } catch (err) {
        setThemeClasses(targetTheme);
        root.classList.remove('theme-transitioning');
        isThemeTransitioning = false;
    }
}

/**
 * Inicializa los botones de alternancia de tema (Desktop + Móvil / Drawer)
 */
export function initThemeToggle() {
    const toggleButtons = document.querySelectorAll('#theme-toggle, #mobile-island-theme-toggle, [data-theme-toggle]');
    if (!toggleButtons.length) return;

    toggleButtons.forEach((btn) => {
        if (btn.dataset.themeBound === 'true') return;
        btn.dataset.themeBound = 'true';

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isDark = document.documentElement.classList.contains('dark');
            const nextTheme = isDark ? 'light' : 'dark';
            switchThemeWithWave(nextTheme, e);
        });
    });
}

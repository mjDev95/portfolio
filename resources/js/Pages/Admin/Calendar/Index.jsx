import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { ChevronLeft, ChevronRight, Minus, Plus, Users, Loader2, Check, FileDown, Sparkles } from 'lucide-react';

const CLEANING_INSTRUCTIONS = [
    'Limpiar la estufa',
    'Lavar y dejar limpia la tarja',
    'Limpiar mesas y superficies',
    'Barrer y trapear el piso',
    'Revisar que no haya basura acumulada y sacarla',
];

const MONTH_NAMES = [
    'Enero',
    'Febrero',
    'Marzo',
    'Abril',
    'Mayo',
    'Junio',
    'Julio',
    'Agosto',
    'Septiembre',
    'Octubre',
    'Noviembre',
    'Diciembre',
];

const WEEKDAYS = ['D', 'L', 'M', 'M', 'J', 'V', 'S'];

const REFERENCE_COLORS = ['#10b981', '#ff5a5f', '#f59e0b', '#3b82f6', '#8b5cf6'];

const WHEEL_STOPS = [
    [155, 82, 40], // Emerald
    [192, 88, 44], // Cyan
    [217, 91, 58], // Blue
    [242, 80, 60], // Indigo
    [268, 86, 62], // Violet
    [302, 80, 54], // Magenta
    [332, 84, 56], // Hot Pink
    [358, 95, 62], // Coral Red
    [22, 94, 54],  // Orange
    [43, 92, 50],  // Amber Gold
    [84, 78, 43],  // Lime
];

function gcd(a, b) {
    while (b !== 0) {
        const t = a % b;
        a = b;
        b = t;
    }
    return a;
}

function hslToHex(h, s, l) {
    s /= 100;
    l /= 100;
    const c = (1 - Math.abs(2 * l - 1)) * s;
    const x = c * (1 - Math.abs(((h / 60) % 2) - 1));
    const m = l - c / 2;

    let r = 0;
    let g = 0;
    let b = 0;
    if (h < 60) {
        [r, g, b] = [c, x, 0];
    } else if (h < 120) {
        [r, g, b] = [x, c, 0];
    } else if (h < 180) {
        [r, g, b] = [0, c, x];
    } else if (h < 240) {
        [r, g, b] = [0, x, c];
    } else if (h < 300) {
        [r, g, b] = [x, 0, c];
    } else {
        [r, g, b] = [c, 0, x];
    }

    const toHex = (v) =>
        Math.round((v + m) * 255)
            .toString(16)
            .padStart(2, '0');
    return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
}

function tintHex(hex, alpha) {
    const clean = hex.replace('#', '');
    const r = parseInt(clean.slice(0, 2), 16);
    const g = parseInt(clean.slice(2, 4), 16);
    const b = parseInt(clean.slice(4, 6), 16);
    const mix = (ch) =>
        Math.round(ch * alpha + 255 * (1 - alpha))
            .toString(16)
            .padStart(2, '0');
    return {
        light: `#${mix(r)}${mix(g)}${mix(b)}`,
        dark: `rgba(${r}, ${g}, ${b}, 0.25)`,
    };
}

function generatePersonPalettes(peopleCount) {
    const count = Math.max(1, Math.min(20, peopleCount));

    if (count <= 5) {
        return REFERENCE_COLORS.slice(0, count).map((hex) => {
            const band = tintHex(hex, 0.16);
            return { badge: hex, bandLight: band.light, bandDark: band.dark };
        });
    }

    const stopCount = WHEEL_STOPS.length;
    const sampled = [];

    for (let i = 0; i < count; i++) {
        const pos = (i / count) * stopCount;
        const idxA = Math.floor(pos) % stopCount;
        const idxB = (idxA + 1) % stopCount;
        const frac = pos - Math.floor(pos);

        const [h1, s1, l1] = WHEEL_STOPS[idxA];
        const [h2, s2, l2] = WHEEL_STOPS[idxB];

        let dh = h2 - h1;
        if (dh > 180) dh -= 360;
        else if (dh < -180) dh += 360;

        const h = (h1 + dh * frac + 360) % 360;
        const s = s1 + (s2 - s1) * frac;
        let l = l1 + (l2 - l1) * frac;

        if (count > 11 && i % 2 === 1) {
            l = Math.max(34, Math.min(64, l + (l > 50 ? -7 : 7)));
        }

        const hex = hslToHex(h, s, l);
        const band = tintHex(hex, 0.16);
        sampled.push({ badge: hex, bandLight: band.light, bandDark: band.dark });
    }

    let stride = Math.max(1, Math.round(count * 0.381966));
    while (gcd(stride, count) !== 1) {
        stride++;
    }

    const ordered = [];
    for (let i = 0; i < count; i++) {
        ordered.push(sampled[(i * stride) % count]);
    }
    return ordered;
}

const MS_PER_DAY = 86_400_000;

function buildAnnualCalendar(year, peopleCount) {
    const janFirst = new Date(Date.UTC(year, 0, 1));
    const janFirstDay = janFirst.getUTCDay();
    const firstSundayOffset = janFirstDay === 0 ? 0 : 7 - janFirstDay;
    const firstSundayUtc = Date.UTC(year, 0, 1 + firstSundayOffset);

    return MONTH_NAMES.map((name, monthIndex) => {
        const firstDayOfMonth = new Date(Date.UTC(year, monthIndex, 1)).getUTCDay();
        const daysInMonth = new Date(Date.UTC(year, monthIndex + 1, 0)).getUTCDate();

        const cells = [];
        for (let i = 0; i < firstDayOfMonth; i++) {
            cells.push({ empty: true, key: `empty-${monthIndex}-${i}` });
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const currentUtc = Date.UTC(year, monthIndex, day);
            const dayOfWeek = new Date(currentUtc).getUTCDay();
            const diffDays = Math.floor((currentUtc - firstSundayUtc) / MS_PER_DAY);

            let personIndex = null;
            if (diffDays >= 0) {
                const weekIndex = Math.floor(diffDays / 7);
                personIndex = weekIndex % peopleCount;
            }

            const isSegmentStart = day === 1 || dayOfWeek === 0;
            const isSegmentEnd = day === daysInMonth || dayOfWeek === 6;
            const isWeekEdge = dayOfWeek === 0 || dayOfWeek === 6;

            cells.push({
                empty: false,
                key: `${monthIndex}-${day}`,
                day,
                personIndex,
                isWeekEdge,
                isSegmentStart,
                isSegmentEnd,
            });
        }

        while (cells.length < 42) {
            cells.push({ empty: true, key: `pad-${monthIndex}-${cells.length}` });
        }

        return {
            name,
            monthIndex,
            cells,
        };
    });
}

export default function Index({ settings = { year: 2027, people_count: 10 } }) {
    const [year, setYear] = useState(settings.year ?? 2027);
    const [peopleCount, setPeopleCount] = useState(settings.people_count ?? 10);
    const [highlightedPerson, setHighlightedPerson] = useState(null);
    const [saveStatus, setSaveStatus] = useState('idle'); // idle | saving | saved

    const months = useMemo(
        () => buildAnnualCalendar(year, Math.max(1, Math.min(20, peopleCount))),
        [year, peopleCount]
    );

    const palettes = useMemo(
        () => generatePersonPalettes(peopleCount),
        [peopleCount]
    );

    const persistSettings = (nextYear, nextPeopleCount) => {
        setSaveStatus('saving');
        router.patch(
            route('admin.calendar.update'),
            {
                year: nextYear,
                people_count: nextPeopleCount,
            },
            {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    setSaveStatus('saved');
                    setTimeout(() => setSaveStatus('idle'), 1800);
                },
                onError: () => {
                    setSaveStatus('idle');
                },
            }
        );
    };

    const handleYearChange = (nextYear) => {
        const clamped = Math.max(2020, Math.min(2050, nextYear));
        if (clamped === year) return;
        setYear(clamped);
        persistSettings(clamped, peopleCount);
    };

    const handlePeopleChange = (nextCount) => {
        const clamped = Math.max(1, Math.min(20, nextCount));
        if (clamped === peopleCount) return;
        setPeopleCount(clamped);
        if (highlightedPerson !== null && highlightedPerson >= clamped) {
            setHighlightedPerson(null);
        }
        persistSettings(year, clamped);
    };

    return (
        <>
            <Head title={`Rol Limpieza Cocina ${year} — Admin`} />

            <div className="relative max-w-[1056px] mx-auto space-y-6 pb-8 print:space-y-3">
                {/* Marca de agua del año en esquina superior derecha */}
                <div
                    aria-hidden="true"
                    className="pointer-events-none select-none absolute top-0 right-0 z-0"
                >
                    <span className="text-6xl sm:text-7xl font-heading font-black text-[#b9002c] dark:text-rose-400 tracking-tighter opacity-15 leading-none">
                        {year}
                    </span>
                </div>

                {/* Encabezado del Calendario + Controles Dinámicos */}
                <div className="relative z-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div>
                        <h2 className="text-2xl sm:text-3xl font-heading font-bold text-slate-900 dark:text-white print:text-slate-900">
                            Rol Limpieza Cocina
                        </h2>
                        <p className="text-sm text-slate-500 dark:text-slate-400 font-medium print:text-slate-500">
                            Enero — Diciembre
                        </p>
                    </div>

                    {/* Controles persistidos en BD */}
                    <div className="flex flex-wrap items-center gap-3 print:hidden">
                        {saveStatus === 'saving' && (
                            <span className="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                                <Loader2 className="h-3.5 w-3.5 animate-spin text-[#b9002c]" />
                                Guardando...
                            </span>
                        )}
                        {saveStatus === 'saved' && (
                            <span className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                                <Check className="h-3.5 w-3.5" />
                                Guardado
                            </span>
                        )}

                        {/* Selector de Año */}
                        <div className="inline-flex items-center rounded-full border border-slate-200 bg-white px-1.5 py-1 shadow-2xs dark:border-slate-800 dark:bg-[#161b24]">
                            <button
                                type="button"
                                onClick={() => handleYearChange(year - 1)}
                                disabled={year <= 2020}
                                className="flex h-7 w-7 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 disabled:opacity-30 dark:text-slate-300 dark:hover:bg-slate-800 transition"
                                aria-label="Año anterior"
                            >
                                <ChevronLeft className="h-4 w-4" />
                            </button>
                            <input
                                type="number"
                                min={2020}
                                max={2050}
                                value={year}
                                onChange={(e) => {
                                    const val = parseInt(e.target.value, 10);
                                    if (!Number.isNaN(val) && val >= 2020 && val <= 2050) {
                                        handleYearChange(val);
                                    }
                                }}
                                aria-label="Año del calendario"
                                className="w-16 border-0 bg-transparent p-0 text-center font-heading text-sm font-extrabold text-slate-900 focus:ring-0 dark:text-white [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            />
                            <button
                                type="button"
                                onClick={() => handleYearChange(year + 1)}
                                disabled={year >= 2050}
                                className="flex h-7 w-7 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 disabled:opacity-30 dark:text-slate-300 dark:hover:bg-slate-800 transition"
                                aria-label="Año siguiente"
                            >
                                <ChevronRight className="h-4 w-4" />
                            </button>
                        </div>

                        {/* Selector de Número de Personas */}
                        <div className="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1 shadow-2xs dark:border-slate-800 dark:bg-[#161b24]">
                            <Users className="h-3.5 w-3.5 text-[#b9002c] dark:text-rose-400" />
                            <span className="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                Personas:
                            </span>
                            <button
                                type="button"
                                onClick={() => handlePeopleChange(peopleCount - 1)}
                                disabled={peopleCount <= 1}
                                className="flex h-6 w-6 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 disabled:opacity-30 dark:text-slate-300 dark:hover:bg-slate-800 transition"
                                aria-label="Reducir número de personas"
                            >
                                <Minus className="h-3.5 w-3.5" />
                            </button>
                            <span className="min-w-[1.5rem] text-center font-heading text-sm font-extrabold text-slate-900 dark:text-white">
                                {peopleCount}
                            </span>
                            <button
                                type="button"
                                onClick={() => handlePeopleChange(peopleCount + 1)}
                                disabled={peopleCount >= 20}
                                className="flex h-6 w-6 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 disabled:opacity-30 dark:text-slate-300 dark:hover:bg-slate-800 transition"
                                aria-label="Aumentar número de personas"
                            >
                                <Plus className="h-3.5 w-3.5" />
                            </button>
                        </div>

                        {/* Botón Exportar PDF Tabloide */}
                        <a
                            href={route('admin.calendar.pdf')}
                            className="inline-flex items-center gap-1.5 rounded-full bg-[#b9002c] px-4 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:opacity-90"
                            title="Descargar calendario vectorial en PDF Tabloide (11 × 17 in)"
                        >
                            <FileDown className="h-3.5 w-3.5" />
                            <span>Exportar PDF</span>
                        </a>

                        {/* Botón Exportar Círculos 5cm PDF Carta */}
                        <a
                            href={route('admin.calendar.badges-pdf')}
                            className="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-[#161b24] dark:text-slate-200 dark:hover:bg-slate-800"
                            title="Descargar círculos numerados de 5 cm en PDF tamaño Carta"
                        >
                            <FileDown className="h-3.5 w-3.5 text-[#b9002c] dark:text-rose-400" />
                            <span>Círculos 5cm (Carta)</span>
                        </a>
                    </div>
                </div>

                {/* Contenido Principal: 3 meses por fila + Instrucciones + Leyenda hasta abajo */}
                <div className="space-y-8">
                    {/* Fila 1: 12 Meses (Adaptativa al ancho de pantalla) */}
                    <div className="grid grid-cols-1 gap-4 sm:[grid-template-columns:repeat(auto-fill,minmax(260px,1fr))]">
                        {months.map((month) => (
                            <div
                                key={month.name}
                                className="calendar-print-card h-full bg-white dark:bg-[#161b24] rounded-xl border border-slate-200/70 dark:border-slate-800 shadow-sm transition-all hover:shadow-md p-0"
                            >
                                <h4 className="font-heading font-extrabold text-[#b9002c] dark:text-rose-400 mb-2 text-sm uppercase tracking-widest px-3 pt-3">
                                    {month.name}
                                </h4>

                                <div className="grid grid-cols-7 gap-[2px] text-center text-[10px] font-bold text-zinc-500 dark:text-zinc-400 mb-1 px-3">
                                    {WEEKDAYS.map((wd, idx) => (
                                        <span key={`${month.name}-wd-${idx}`}>{wd}</span>
                                    ))}
                                </div>

                                <div className="grid grid-cols-7 gap-y-1 gap-x-0 text-center text-xs px-3 pb-3">
                                    {month.cells.map((cell) => {
                                        if (cell.empty) {
                                            return <div key={cell.key} className="aspect-square" />;
                                        }

                                        if (cell.personIndex === null) {
                                            return (
                                                <div
                                                    key={cell.key}
                                                    className="aspect-square flex items-center justify-center font-normal text-slate-800 dark:text-slate-200"
                                                >
                                                    {cell.day}
                                                </div>
                                            );
                                        }

                                        const palette = palettes[cell.personIndex % palettes.length];
                                        const isDimmed =
                                            highlightedPerson !== null && highlightedPerson !== cell.personIndex;
                                        const isSingleDay = cell.isSegmentStart && cell.isSegmentEnd;

                                        let bandPositionClass = 'inset-0';
                                        if (cell.isSegmentStart && !cell.isSegmentEnd) {
                                            bandPositionClass = cell.isWeekEdge
                                                ? 'inset-y-0 left-1/2 right-0'
                                                : 'inset-0 rounded-l-full';
                                        } else if (!cell.isSegmentStart && cell.isSegmentEnd) {
                                            bandPositionClass = cell.isWeekEdge
                                                ? 'inset-y-0 left-0 right-1/2'
                                                : 'inset-0 rounded-r-full';
                                        }

                                        return (
                                            <div
                                                key={cell.key}
                                                title={`Persona ${cell.personIndex + 1}`}
                                                className={`relative aspect-square flex items-center justify-center font-normal transition-opacity duration-200 ${
                                                    isDimmed ? 'opacity-25' : 'opacity-100'
                                                }`}
                                            >
                                                {!isSingleDay && (
                                                    <span
                                                        aria-hidden="true"
                                                        style={{
                                                            '--band-light': palette.bandLight,
                                                            '--band-dark': palette.bandDark,
                                                        }}
                                                        className={`absolute pointer-events-none ${bandPositionClass} bg-[var(--band-light)] dark:bg-[var(--band-dark)]`}
                                                    />
                                                )}

                                                {cell.isWeekEdge ? (
                                                    <span
                                                        style={{ backgroundColor: palette.badge }}
                                                        className="relative z-10 w-full h-full rounded-full text-white font-normal flex items-center justify-center"
                                                    >
                                                        {cell.day}
                                                    </span>
                                                ) : (
                                                    <span className="relative z-10 text-slate-900 dark:text-slate-100 font-normal print:text-slate-900">
                                                        {cell.day}
                                                    </span>
                                                )}
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Fila 2: Instrucciones de Limpieza en bloque #f7f7f7 ancho completo (sin sub-cajas) */}
                    <section className="rounded-2xl bg-[#f7f7f7] dark:bg-[#161b24] p-6">
                        <div className="flex items-center gap-2.5 mb-4">
                            <Sparkles className="h-5 w-5 text-[#b9002c] dark:text-rose-400 fill-current shrink-0" />
                            <h3 className="font-heading font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">
                                Instrucciones de Limpieza
                            </h3>
                        </div>

                        <ul className="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2.5">
                            {CLEANING_INSTRUCTIONS.map((text) => (
                                <li key={text} className="flex items-center gap-3 py-1">
                                    <span
                                        aria-hidden="true"
                                        className="w-2 h-2 rounded-full bg-[#b9002c] dark:bg-rose-400 shrink-0"
                                    />
                                    <span className="text-sm font-medium leading-snug text-slate-700 dark:text-slate-300">
                                        {text}
                                    </span>
                                </li>
                            ))}
                        </ul>
                    </section>

                    {/* Fila 3: Leyenda (1 a N) sin caja contenedora, hasta abajo */}
                    <div className="flex flex-col items-center gap-2.5 pt-2">
                        <div className="flex flex-wrap gap-2.5 items-center justify-center">
                            {palettes.map((palette, idx) => {
                                const isActive = highlightedPerson === idx;
                                return (
                                    <button
                                        key={`legend-${idx + 1}`}
                                        type="button"
                                        onClick={() => setHighlightedPerson(isActive ? null : idx)}
                                        onMouseEnter={() => setHighlightedPerson(idx)}
                                        onMouseLeave={() => setHighlightedPerson(null)}
                                        style={{ backgroundColor: palette.badge }}
                                        className={`w-7 h-7 rounded-full flex items-center justify-center text-xs font-medium text-white transition ${
                                            isActive ? 'ring-2 ring-offset-2 ring-slate-400 dark:ring-slate-500 dark:ring-offset-[#0e121a] scale-110' : 'hover:scale-105'
                                        }`}
                                        title={`Resaltar turnos de Persona ${idx + 1}`}
                                    >
                                        {idx + 1}
                                    </button>
                                );
                            })}
                        </div>
                        <p className="text-xs font-medium text-slate-600 dark:text-slate-400 text-center">
                            La semana que te corresponde está marcada en el calendario con el color asignado a tu número
                        </p>
                    </div>
                </div>
            </div>
        </>
    );
}

Index.layout = (page) => <AuthenticatedLayout>{page}</AuthenticatedLayout>;

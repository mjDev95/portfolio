<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCalendarSettingsRequest;
use App\Models\EditorialCalendarSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    /**
     * Display the editorial calendar view for the super admin.
     */
    public function index(): Response
    {
        $settings = EditorialCalendarSetting::current();

        return Inertia::render('Admin/Calendar/Index', [
            'settings' => [
                'year' => $settings->year,
                'people_count' => $settings->people_count,
            ],
        ]);
    }

    /**
     * Update the editorial calendar year and number of people in database.
     */
    public function update(UpdateCalendarSettingsRequest $request): RedirectResponse
    {
        $settings = EditorialCalendarSetting::current();
        $settings->update($request->validated());

        return back();
    }

    /**
     * Export the editorial calendar as a vector Tabloid Portrait PDF (3 months per row).
     */
    public function pdf(): HttpResponse
    {
        $settings = EditorialCalendarSetting::current();
        $data = self::buildCalendarData($settings->year, $settings->people_count);

        $pdf = Pdf::loadView('pdf.editorial-calendar', $data)->setPaper('tabloid', 'portrait');

        return $pdf->download("calendario-editorial-{$data['year']}.pdf");
    }

    /**
     * Export the numbered 5cm person circles as a Letter-size PDF.
     */
    public function badgesPdf(): HttpResponse
    {
        $settings = EditorialCalendarSetting::current();
        $peopleCount = max(1, min(20, $settings->people_count));
        $palettes = self::palettesForCount($peopleCount);

        $pdf = Pdf::loadView('pdf.calendar-badges', [
            'year' => $settings->year,
            'peopleCount' => $peopleCount,
            'palettes' => $palettes,
        ])->setPaper('letter', 'portrait');

        return $pdf->download("circulos-limpieza-{$settings->year}.pdf");
    }

    /**
     * Return perceptually distinct color palettes for the configured number of people.
     *
     * @return array<int, array{band: string, badge: string}>
     */
    public static function palettesForCount(int $peopleCount): array
    {
        $peopleCount = max(1, min(20, $peopleCount));

        $reference = [
            '#10b981', // 1. Verde esmeralda
            '#ff5a5f', // 2. Coral vibrante
            '#f59e0b', // 3. Ámbar dorado
            '#3b82f6', // 4. Azul cielo
            '#8b5cf6', // 5. Violeta vibrante
        ];

        if ($peopleCount <= 5) {
            return array_map(
                fn (string $hex): array => [
                    'badge' => $hex,
                    'band' => self::tintHex($hex, 0.16),
                ],
                array_slice($reference, 0, $peopleCount)
            );
        }

        // Perceptually balanced wheel stops [H, S, L] avoiding duplicate greens/purples
        $stops = [
            [155.0, 82.0, 40.0], // Emerald
            [192.0, 88.0, 44.0], // Cyan
            [217.0, 91.0, 58.0], // Blue
            [242.0, 80.0, 60.0], // Indigo
            [268.0, 86.0, 62.0], // Violet
            [302.0, 80.0, 54.0], // Magenta
            [332.0, 84.0, 56.0], // Hot Pink
            [358.0, 95.0, 62.0], // Coral Red
            [22.0, 94.0, 54.0],  // Orange
            [43.0, 92.0, 50.0],  // Amber Gold
            [84.0, 78.0, 43.0],  // Lime
        ];

        $stopCount = count($stops);
        $sampled = [];

        for ($i = 0; $i < $peopleCount; $i++) {
            $pos = ($i / $peopleCount) * $stopCount;
            $idxA = (int) floor($pos) % $stopCount;
            $idxB = ($idxA + 1) % $stopCount;
            $frac = $pos - floor($pos);

            [$h1, $s1, $l1] = $stops[$idxA];
            [$h2, $s2, $l2] = $stops[$idxB];

            $dh = $h2 - $h1;
            if ($dh > 180.0) {
                $dh -= 360.0;
            } elseif ($dh < -180.0) {
                $dh += 360.0;
            }

            $h = fmod($h1 + $dh * $frac + 360.0, 360.0);
            $s = $s1 + ($s2 - $s1) * $frac;
            $l = $l1 + ($l2 - $l1) * $frac;

            if ($peopleCount > 11 && ($i % 2 === 1)) {
                $l = max(34.0, min(64.0, $l + ($l > 50.0 ? -7.0 : 7.0)));
            }

            $hex = self::hslToHex($h, $s, $l);
            $sampled[] = [
                'badge' => $hex,
                'band' => self::tintHex($hex, 0.16),
            ];
        }

        // Permute by a stride coprime to $peopleCount so adjacent weeks contrast strongly
        $stride = max(1, (int) round($peopleCount * 0.381966));
        while (self::gcd($stride, $peopleCount) !== 1) {
            $stride++;
        }

        $ordered = [];
        for ($i = 0; $i < $peopleCount; $i++) {
            $ordered[] = $sampled[($i * $stride) % $peopleCount];
        }

        return $ordered;
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            $t = $a % $b;
            $a = $b;
            $b = $t;
        }

        return $a;
    }

    private static function hslToHex(float $h, float $s, float $l): string
    {
        $s /= 100.0;
        $l /= 100.0;
        $c = (1.0 - abs(2.0 * $l - 1.0)) * $s;
        $x = $c * (1.0 - abs(fmod($h / 60.0, 2.0) - 1.0));
        $m = $l - $c / 2.0;

        if ($h < 60.0) {
            [$r, $g, $b] = [$c, $x, 0.0];
        } elseif ($h < 120.0) {
            [$r, $g, $b] = [$x, $c, 0.0];
        } elseif ($h < 180.0) {
            [$r, $g, $b] = [0.0, $c, $x];
        } elseif ($h < 240.0) {
            [$r, $g, $b] = [0.0, $x, $c];
        } elseif ($h < 300.0) {
            [$r, $g, $b] = [$x, 0.0, $c];
        } else {
            [$r, $g, $b] = [$c, 0.0, $x];
        }

        return sprintf(
            '#%02x%02x%02x',
            (int) round(($r + $m) * 255),
            (int) round(($g + $m) * 255),
            (int) round(($b + $m) * 255)
        );
    }

    private static function tintHex(string $hex, float $alpha): string
    {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $mixR = (int) round($r * $alpha + 255 * (1.0 - $alpha));
        $mixG = (int) round($g * $alpha + 255 * (1.0 - $alpha));
        $mixB = (int) round($b * $alpha + 255 * (1.0 - $alpha));

        return sprintf('#%02x%02x%02x', $mixR, $mixG, $mixB);
    }

    /**
     * Build the 12-month calendar matrix and color palettes for PDF rendering.
     *
     * @return array{year: int, peopleCount: int, palettes: array<int, array{band: string, badge: string}>, monthRows: array<int, array<int, mixed>>}
     */
    public static function buildCalendarData(int $year, int $peopleCount): array
    {
        $peopleCount = max(1, min(20, $peopleCount));
        $palettes = self::palettesForCount($peopleCount);

        $monthNames = [
            'Enero', 'Febrero', 'Marzo', 'Abril',
            'Mayo', 'Junio', 'Julio', 'Agosto',
            'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
        ];

        $janFirst = CarbonImmutable::create($year, 1, 1);
        $firstSundayOffset = $janFirst->dayOfWeek === 0 ? 0 : 7 - $janFirst->dayOfWeek;
        $firstSunday = $janFirst->addDays($firstSundayOffset);

        $months = [];
        for ($monthIndex = 0; $monthIndex < 12; $monthIndex++) {
            $monthStart = CarbonImmutable::create($year, $monthIndex + 1, 1);
            $daysInMonth = $monthStart->daysInMonth;
            $leadingEmpty = $monthStart->dayOfWeek;

            $cells = [];
            for ($i = 0; $i < $leadingEmpty; $i++) {
                $cells[] = ['empty' => true];
            }

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $current = CarbonImmutable::create($year, $monthIndex + 1, $day);
                $dayOfWeek = $current->dayOfWeek;
                $diffDays = (int) $firstSunday->diffInDays($current, false);

                $personIndex = null;
                if ($diffDays >= 0) {
                    $weekIndex = intdiv($diffDays, 7);
                    $personIndex = $weekIndex % $peopleCount;
                }

                $isSegmentStart = $day === 1 || $dayOfWeek === 0;
                $isSegmentEnd = $day === $daysInMonth || $dayOfWeek === 6;
                $isWeekEdge = $dayOfWeek === 0 || $dayOfWeek === 6;

                $cells[] = [
                    'empty' => false,
                    'day' => $day,
                    'personIndex' => $personIndex,
                    'isSegmentStart' => $isSegmentStart,
                    'isSegmentEnd' => $isSegmentEnd,
                    'isSingleDay' => $isSegmentStart && $isSegmentEnd,
                    'isWeekEdge' => $isWeekEdge,
                    'palette' => $personIndex !== null ? $palettes[$personIndex % count($palettes)] : null,
                ];
            }

            while (count($cells) % 7 !== 0) {
                $cells[] = ['empty' => true];
            }

            $weeks = array_chunk($cells, 7);
            while (count($weeks) < 6) {
                $weeks[] = array_fill(0, 7, ['empty' => true]);
            }

            $months[] = [
                'name' => $monthNames[$monthIndex],
                'weeks' => $weeks,
            ];
        }

        return [
            'year' => $year,
            'peopleCount' => $peopleCount,
            'palettes' => array_slice($palettes, 0, $peopleCount),
            'monthRows' => array_chunk($months, 3),
        ];
    }
}

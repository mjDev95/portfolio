<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Rol Limpieza Cocina {{ $year }}</title>
    <style>
        @font-face {
            font-family: 'Bricolage Grotesque';
            font-style: normal;
            font-weight: 700;
            src: url('{{ storage_path('fonts/BricolageGrotesque-700.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Bricolage Grotesque';
            font-style: normal;
            font-weight: 800;
            src: url('{{ storage_path('fonts/BricolageGrotesque-800.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 400;
            src: url('{{ storage_path('fonts/Poppins-400.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 500;
            src: url('{{ storage_path('fonts/Poppins-500.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            src: url('{{ storage_path('fonts/Poppins-600.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 700;
            src: url('{{ storage_path('fonts/Poppins-700.ttf') }}') format('truetype');
        }
        @page {
            size: 11in 17in;
            margin: 22pt 24pt;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            color: #0f172a;
        }
        .watermark-year {
            position: fixed;
            top: -4pt;
            right: 0;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 56pt;
            font-weight: 800;
            color: #f3cfd7;
            line-height: 0.85;
            letter-spacing: -2pt;
            z-index: 0;
        }
        .header-wrap {
            margin-bottom: 12pt;
        }
        .header-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 21pt;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.15;
            letter-spacing: -0.4pt;
        }
        .header-subtitle {
            font-size: 10.5pt;
            font-weight: 500;
            color: #64748b;
            margin: 2pt 0 0 0;
        }
        .months-grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
        }
        .month-cell {
            width: 33.3333%;
            padding: 4pt 4.5pt;
            vertical-align: top;
        }
        .month-card {
            border: 0.75pt solid #e2e8f0;
            border-radius: 9pt;
            padding: 7pt 9pt 7.5pt 9pt;
            background: #ffffff;
        }
        .month-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 10.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8pt;
            color: #b9002c;
            margin: 0 0 4pt 2pt;
        }
        .days-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .weekday-th {
            font-size: 7.5pt;
            font-weight: 700;
            color: #71717a;
            text-align: center;
            padding-bottom: 3pt;
        }
        .day-td {
            height: 22pt;
            padding: 1pt 0;
            text-align: center;
            vertical-align: middle;
        }
        .day-box {
            position: relative;
            width: 100%;
            height: 21pt;
        }
        .day-band-bg {
            position: absolute;
            top: 0;
            bottom: 0;
        }
        .band-full {
            left: 0;
            right: 0;
        }
        .band-half-right {
            left: 50%;
            right: 0;
        }
        .band-half-left {
            left: 0;
            right: 50%;
        }
        .band-round-left {
            border-top-left-radius: 10.5pt;
            border-bottom-left-radius: 10.5pt;
        }
        .band-round-right {
            border-top-right-radius: 10.5pt;
            border-bottom-right-radius: 10.5pt;
        }
        .day-num-div {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 18.5pt;
            padding-top: 2.5pt;
            text-align: center;
            font-size: 9pt;
            line-height: 1;
            font-weight: 400;
            color: #0f172a;
        }
        .day-num-neutral {
            width: 100%;
            height: 18.5pt;
            padding-top: 2.5pt;
            text-align: center;
            font-size: 9pt;
            line-height: 1;
            font-weight: 400;
            color: #1e293b;
        }
        .badge-div {
            position: relative;
            z-index: 3;
            width: 21pt;
            height: 18.5pt;
            padding-top: 2.5pt;
            margin: 0 auto;
            border-radius: 10.5pt;
            text-align: center;
            font-size: 9pt;
            line-height: 1;
            font-weight: 400;
            color: #ffffff;
        }
        .instructions-panel {
            margin-top: 12pt;
            background: #f7f7f7;
            border-radius: 12pt;
            padding: 12pt 16pt;
        }
        .instructions-header {
            border-collapse: collapse;
            margin-bottom: 8pt;
        }
        .instructions-icon-td {
            width: 20pt;
            vertical-align: middle;
        }
        .instructions-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 14.5pt;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            line-height: 1.15;
            letter-spacing: -0.3pt;
        }
        .instructions-grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .instructions-col {
            width: 50%;
            padding: 3.5pt 8pt 3.5pt 0;
            vertical-align: middle;
        }
        .instructions-item-table {
            width: 100%;
            border-collapse: collapse;
        }
        .instructions-circle-td {
            width: 14pt;
            vertical-align: middle;
        }
        .instructions-circle {
            width: 6pt;
            height: 6pt;
            border-radius: 3pt;
            background: #b9002c;
            margin: 0 auto;
        }
        .instructions-text-td {
            vertical-align: middle;
            font-size: 10.5pt;
            font-weight: 500;
            color: #1e293b;
            line-height: 1.25;
            padding-bottom: 1pt;
        }
        .legend-wrap {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 2;
            text-align: center;
        }
        .legend-row {
            display: inline-block;
        }
        .legend-item {
            display: inline-block;
            margin: 0 4pt;
            vertical-align: middle;
        }
        .legend-badge {
            width: 21pt;
            height: 18.5pt;
            padding-top: 2.5pt;
            border-radius: 10.5pt;
            text-align: center;
            font-size: 9pt;
            line-height: 1;
            font-weight: 500;
            color: #ffffff;
        }
        .legend-caption {
            font-size: 9.5pt;
            font-weight: 500;
            color: #475569;
            margin: 7pt 0 0 0;
        }
    </style>
</head>
<body>
    <div class="watermark-year">{{ $year }}</div>

    <div class="header-wrap">
        <h1 class="header-title">Rol Limpieza Cocina</h1>
        <p class="header-subtitle">Enero — Diciembre</p>
    </div>

    <table class="months-grid">
        @foreach ($monthRows as $row)
            <tr>
                @foreach ($row as $month)
                    <td class="month-cell">
                        <div class="month-card">
                            <p class="month-title">{{ $month['name'] }}</p>
                            <table class="days-table">
                                <thead>
                                    <tr>
                                        <th class="weekday-th">D</th>
                                        <th class="weekday-th">L</th>
                                        <th class="weekday-th">M</th>
                                        <th class="weekday-th">M</th>
                                        <th class="weekday-th">J</th>
                                        <th class="weekday-th">V</th>
                                        <th class="weekday-th">S</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($month['weeks'] as $week)
                                        <tr>
                                            @foreach ($week as $cell)
                                                <td class="day-td">
                                                    @if ($cell['empty'])
                                                        <div class="day-box"></div>
                                                    @elseif ($cell['personIndex'] === null)
                                                        <div class="day-box">
                                                            <div class="day-num-neutral">{{ $cell['day'] }}</div>
                                                        </div>
                                                    @else
                                                        @php
                                                            $band = $cell['palette']['band'];
                                                            $badge = $cell['palette']['badge'];
                                                            $bgClasses = ['day-band-bg'];
                                                            if ($cell['isSegmentStart'] && !$cell['isSegmentEnd']) {
                                                                $bgClasses[] = $cell['isWeekEdge'] ? 'band-half-right' : 'band-full band-round-left';
                                                            } elseif (!$cell['isSegmentStart'] && $cell['isSegmentEnd']) {
                                                                $bgClasses[] = $cell['isWeekEdge'] ? 'band-half-left' : 'band-full band-round-right';
                                                            } else {
                                                                $bgClasses[] = 'band-full';
                                                            }
                                                        @endphp
                                                        <div class="day-box">
                                                            @if (! $cell['isSingleDay'])
                                                                <div class="{{ implode(' ', $bgClasses) }}" style="background-color: {{ $band }};"></div>
                                                            @endif

                                                            @if ($cell['isWeekEdge'])
                                                                <div class="badge-div" style="background-color: {{ $badge }};">{{ $cell['day'] }}</div>
                                                            @else
                                                                <div class="day-num-div">{{ $cell['day'] }}</div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </td>
                @endforeach
            </tr>
        @endforeach
    </table>

    <div class="instructions-panel">
        <table class="instructions-header">
            <tr>
                <td class="instructions-icon-td">
                    @php
                        $sparkleSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#b9002c" d="M12 2L14.2 8.8L21 11L14.2 13.2L12 20L9.8 13.2L3 11L9.8 8.8L12 2Z"/><path fill="#b9002c" d="M19.5 2L20.4 4.6L23 5.5L20.4 6.4L19.5 9L18.6 6.4L16 5.5L18.6 4.6L19.5 2Z"/><path fill="#b9002c" d="M5 16L5.7 18.3L8 19L5.7 19.7L5 22L4.3 19.7L2 19L4.3 18.3L5 16Z"/></svg>';
                    @endphp
                    <img src="data:image/svg+xml;base64,{{ base64_encode($sparkleSvg) }}" width="15" height="15" style="display: block;" alt="" />
                </td>
                <td style="vertical-align: middle;">
                    <h2 class="instructions-title">Instrucciones de Limpieza</h2>
                </td>
            </tr>
        </table>
        @php
            $instructions = [
                'Limpiar la estufa',
                'Lavar y dejar limpia la tarja',
                'Limpiar mesas y superficies',
                'Barrer y trapear el piso',
                'Revisar que no haya basura acumulada y sacarla',
            ];
            $instructionRows = array_chunk($instructions, 2);
        @endphp
        <table class="instructions-grid">
            @foreach ($instructionRows as $pair)
                <tr>
                    @foreach ($pair as $instruction)
                        <td class="instructions-col" @if (count($pair) === 1) colspan="2" @endif>
                            <table class="instructions-item-table">
                                <tr>
                                    <td class="instructions-circle-td">
                                        <div class="instructions-circle"></div>
                                    </td>
                                    <td class="instructions-text-td">{{ $instruction }}</td>
                                </tr>
                            </table>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    </div>

    <div class="legend-wrap">
        <div class="legend-row">
            @foreach ($palettes as $idx => $palette)
                <span class="legend-item">
                    <div class="legend-badge" style="background-color: {{ $palette['badge'] }};">{{ $idx + 1 }}</div>
                </span>
            @endforeach
        </div>
        <p class="legend-caption">La semana que te corresponde está marcada en el calendario con el color asignado a tu número</p>
    </div>
</body>
</html>

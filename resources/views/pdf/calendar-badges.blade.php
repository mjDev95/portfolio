<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Círculos Limpieza Cocina {{ $year }}</title>
    <style>
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 700;
            src: url('{{ storage_path('fonts/Poppins-700.ttf') }}') format('truetype');
        }
        @page {
            size: letter portrait;
            margin: 1cm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
        }
        .badges-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .badge-cell {
            width: 33.3333%;
            padding: 0.25cm 0.15cm;
            text-align: center;
            vertical-align: middle;
        }
        .badge-circle {
            width: 141.73pt;
            height: 121.73pt;
            padding-top: 20pt;
            border-radius: 70.87pt;
            margin: 0 auto;
            text-align: center;
            color: #ffffff;
            font-size: 60pt;
            font-weight: 700;
            line-height: 1;
        }
    </style>
</head>
<body>
    @php
        $items = [];
        foreach ($palettes as $idx => $palette) {
            $items[] = [
                'number' => $idx + 1,
                'badge' => $palette['badge'],
            ];
        }
        $rows = array_chunk($items, 3);
    @endphp

    <table class="badges-table">
        @foreach ($rows as $row)
            <tr>
                @foreach ($row as $item)
                    <td class="badge-cell">
                        <div class="badge-circle" style="background-color: {{ $item['badge'] }};">{{ $item['number'] }}</div>
                    </td>
                @endforeach
                @for ($i = count($row); $i < 3; $i++)
                    <td class="badge-cell"></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>
</html>

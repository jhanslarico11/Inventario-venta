<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas - {{ now()->format('m/Y') }}</title>
    <style>
        /* Configuraciones de página */
        @page { margin: 1cm; }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
        }

        /* Encabezado */
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header table { border: none; }
        .header td { border: none; text-align: left; padding: 0; }

        .title {
            font-size: 24px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
        }

        .meta-info { text-align: right !important; font-size: 10px; color: #64748b; }

        /* Resumen de totales */
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .summary-title { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .summary-value { font-size: 20px; color: #16a34a; font-weight: bold; }

        /* Tabla de datos */
        table { width: 100%; border-collapse: collapse; font-size: 11px; }

        th {
            background-color: #4f46e5;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px;
            border: none;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        tr:nth-child(even) { background-color: #f1f5f9; }

        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .price { color: #2563eb; }
        .profit { color: #16a34a; font-weight: bold; }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td class="title">Reporte Mensual de Ventas</td>
                <td class="meta-info">
                    <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
                    <strong>Periodo:</strong> {{ now()->translatedFormat('F Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="summary-box">
        <table style="width: 100%; border:none;">
            <tr>
                <td style="border:none; width: 50%;">
                    <div class="summary-title">Ganancia Total del Mes</div>
                    <div class="summary-value">S/ {{ number_format($totalGanado, 2) }}</div>
                </td>
                <td style="border:none; width: 50%; text-align: right;">
                    <div class="summary-title">Total de Operaciones</div>
                    <div class="summary-value" style="color: #4f46e5;">{{ $ventas->count() }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-left">Producto</th>
                <th>Cant.</th>
                <th>P. Unitario</th>
                <th>Total Venta</th>
                <th>Ganancia</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td class="text-left font-bold">{{ $venta->producto->nombre }}</td>
                <td>{{ $venta->cantidad }}</td>
                <td class="price">S/ {{ number_format($venta->precio_venta / $venta->cantidad, 2) }}</td>
                <td>S/ {{ number_format($venta->precio_venta, 2) }}</td>
                <td class="profit">S/ {{ number_format($venta->ganancia_total, 2) }}</td>
                <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Sistema de Inventario - Reporte generado automáticamente
    </div>

</body>
</html>

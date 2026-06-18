<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Cargas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #1e293b;
            background: #f8fafc;
            padding: 24px;
        }

        /* ── ENCABEZADO ── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1d4ed8;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .header-left h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -0.3px;
        }

        .header-left p {
            color: #64748b;
            font-size: 11px;
            margin-top: 3px;
        }

        .header-right {
            text-align: right;
            font-size: 11px;
            color: #64748b;
            line-height: 1.7;
        }

        .header-right strong {
            color: #1e293b;
        }

        /* ── FILTROS APLICADOS ── */
        .filtros {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .filtro-badge {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 10.5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .filtro-badge span {
            color: #3b82f6;
            font-weight: 700;
        }

        /* ── RESUMEN TOTAL ── */
        .resumen {
            display: flex;
            gap: 14px;
            margin-bottom: 22px;
        }

        .resumen-card {
            flex: 1;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #1d4ed8;
            border-radius: 8px;
            padding: 12px 16px;
        }

        .resumen-card.accent {
            border-top-color: #0369a1;
        }

        .resumen-card .label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .resumen-card .value {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        /* ── TABLA DE RESUMEN POR VOLQUETE ── */
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            padding-left: 2px;
            border-left: 3px solid #1d4ed8;
            padding-left: 8px;
        }

        .table-resumen {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table-resumen thead tr {
            background: #1e3a5f;
            color: #fff;
        }

        .table-resumen thead th {
            padding: 9px 12px;
            text-align: left;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .table-resumen thead th:last-child {
            text-align: center;
        }

        .table-resumen tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .table-resumen tbody tr:last-child {
            border-bottom: none;
        }

        .table-resumen tbody td {
            padding: 8px 12px;
            color: #334155;
        }

        .table-resumen tbody td:last-child {
            text-align: center;
        }

        .badge-count {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 11px;
            padding: 2px 10px;
            border-radius: 12px;
        }

        .placa-tag {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            font-size: 11.5px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            border-radius: 4px;
            letter-spacing: 1px;
            color: #0f172a;
        }

        /* ── TABLA DETALLE ── */
        .table-detalle {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table-detalle thead tr {
            background: #1e3a5f;
            color: #fff;
        }

        .table-detalle thead th {
            padding: 9px 12px;
            text-align: left;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .table-detalle tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .table-detalle tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .table-detalle tbody tr:last-child {
            border-bottom: none;
        }

        .table-detalle tbody td {
            padding: 8px 12px;
            color: #334155;
            vertical-align: top;
        }

        .table-detalle tfoot tr {
            background: #f1f5f9;
            font-weight: 700;
            border-top: 2px solid #cbd5e1;
        }

        .table-detalle tfoot td {
            padding: 9px 12px;
            color: #1e293b;
            font-size: 11.5px;
        }

        .obs-text {
            color: #64748b;
            font-style: italic;
            font-size: 11px;
        }

        /* ── FOOTER ── */
        .footer {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #94a3b8;
        }

        /* ── PRINT ── */
        @media print {
            body {
                background: #fff;
                padding: 16px;
                font-size: 11px;
            }
            .resumen-card,
            .table-resumen,
            .table-detalle {
                break-inside: avoid;
            }
            .header {
                border-bottom-color: #1d4ed8 !important;
            }
        }
    </style>
</head>
<body>

    {{-- ══ ENCABEZADO ══ --}}
    <div class="header">
        <div class="header-left">
            <h1>Reporte de Cargas</h1>
            <p>Detalle completo de cargas registradas en el sistema</p>
        </div>
        <div class="header-right">
            <div>Generado: <strong>{{ now()->format('d/m/Y H:i:s') }}</strong></div>
            <div>Desde: <strong>{{ request('fechaInicio') ?: 'Todas las fechas' }}</strong></div>
            <div>Hasta: <strong>{{ request('fechaFin') ?: 'Todas las fechas' }}</strong></div>
            @if(request('search'))
                <div>Búsqueda: <strong>{{ request('search') }}</strong></div>
            @endif
        </div>
    </div>

    {{-- ══ FILTROS BADGE ══ --}}
    <div class="filtros">
        <div class="filtro-badge">
            Período: <span>{{ request('fechaInicio') ? request('fechaInicio').' → '.request('fechaFin') : 'Sin filtro de fecha' }}</span>
        </div>
        @if(request('search'))
            <div class="filtro-badge">
                Búsqueda: <span>{{ request('search') }}</span>
            </div>
        @endif
        <div class="filtro-badge">
            Total registros: <span>{{ $cargas->count() }}</span>
        </div>
    </div>

    {{-- ══ TARJETAS RESUMEN ══ --}}
    @php
        $totalCargas = $cargas->count();
        $porVolquete = $cargas->groupBy(fn($c) => $c->volquete?->placa ?? 'Sin placa');
        $totalVolquetes = $porVolquete->count();
    @endphp

    <div class="resumen">
        <div class="resumen-card">
            <div class="label">Total de Cargas</div>
            <div class="value">{{ $totalCargas }}</div>
        </div>
        <div class="resumen-card accent">
            <div class="label">Volquetes Involucrados</div>
            <div class="value">{{ $totalVolquetes }}</div>
        </div>
        <div class="resumen-card">
            <div class="label">Promedio por Volquete</div>
            <div class="value">{{ $totalVolquetes > 0 ? number_format($totalCargas / $totalVolquetes, 1) : '0' }}</div>
        </div>
    </div>

    {{-- ══ RESUMEN POR VOLQUETE ══ --}}
    <div class="section-title">Cargas por Volquete</div>

    <table class="table-resumen">
        <thead>
            <tr>
                <th>#</th>
                <th>Placa</th>
                <th>Total Cargas</th>
                <th>% del Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($porVolquete->sortByDesc(fn($g) => $g->count()) as $placa => $grupo)
                <tr>
                    <td style="color:#94a3b8; width:36px;">{{ $loop->iteration }}</td>
                    <td><span class="placa-tag">{{ strtoupper($placa) }}</span></td>
                    <td><span class="badge-count">{{ $grupo->count() }}</span></td>
                    <td>
                        @php $pct = $totalCargas > 0 ? ($grupo->count() / $totalCargas) * 100 : 0; @endphp
                        <div style="display:flex; align-items:center; gap:6px;">
                            <div style="flex:1; background:#e2e8f0; border-radius:4px; height:6px; overflow:hidden;">
                                <div style="width:{{ round($pct) }}%; background:#1d4ed8; height:100%; border-radius:4px;"></div>
                            </div>
                            <span style="font-weight:600; color:#475569; min-width:34px;">{{ number_format($pct, 1) }}%</span>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══ DETALLE DE CARGAS ══ --}}
    <div class="section-title">Detalle de Cargas</div>

    <table class="table-detalle">
        <thead>
            <tr>
                <th style="width:48px;">ID</th>
                <th style="width:110px;">Placa</th>
                <th>Material</th>
                <th>Observaciones</th>
                <th style="width:130px;">Fecha / Hora</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cargas as $carga)
                <tr>
                    <td style="color:#94a3b8; font-size:11px;">{{ $carga->id }}</td>
                    <td><span class="placa-tag">{{ strtoupper($carga->volquete?->placa ?? '—') }}</span></td>
                    <td style="font-weight:500;">{{ $carga->material }}</td>
                    <td>
                        @if($carga->observaciones)
                            <span class="obs-text">{{ $carga->observaciones }}</span>
                        @else
                            <span style="color:#cbd5e1;">—</span>
                        @endif
                    </td>
                    <td style="font-size:11px; color:#475569; white-space:nowrap;">
                        {{ \Carbon\Carbon::parse($carga->fecha_hora)->format('d/m/Y H:i') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;">TOTAL DE CARGAS:</td>
                <td style="text-align:center; font-size:14px; color:#1d4ed8;">{{ $totalCargas }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ══ FOOTER ══ --}}
    <div class="footer">
        <span>Sistema de Gestión de Volquetes</span>
        <span>Reporte generado automáticamente — {{ now()->format('d/m/Y H:i:s') }}</span>
    </div>

</body>
</html>
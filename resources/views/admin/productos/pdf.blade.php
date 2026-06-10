<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Ejecutivo de Stock</title>
    <style>
        /* Tipografía y Reseteo básico */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 0; padding: 20px; color: #333; }
        
        /* Cabecera del Reporte */
        .header { border-bottom: 4px solid #dc2626; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 32px; font-weight: 900; font-style: italic; color: #111; letter-spacing: -2px; text-transform: uppercase; }
        .title { color: #dc2626; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; margin-top: 5px; }
        .date-info { text-align: right; font-size: 12px; color: #666; margin-top: -40px; }
        
        /* Información del Estudiante (Evaluación) */
        .student-info { background-color: #f8f9fa; border: 1px solid #e5e7eb; padding: 15px; margin-bottom: 30px; border-radius: 4px; }
        .student-table { width: 100%; font-size: 12px; }
        .student-table td { padding: 4px 0; }
        .label { font-weight: bold; color: #dc2626; text-transform: uppercase; width: 120px; }
        .value { font-weight: bold; color: #111; text-transform: uppercase; }
        
        /* Tabla de Productos */
        .products-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 12px; }
        .products-table th { background-color: #111; color: white; text-transform: uppercase; font-weight: bold; padding: 12px 10px; text-align: left; font-size: 11px; letter-spacing: 1px; }
        .products-table td { border-bottom: 1px solid #e5e7eb; padding: 12px 10px; vertical-align: middle; }
        .products-table tr:nth-child(even) td { background-color: #f9fafb; }
        
        /* Imágenes en el PDF */
        .img-container { width: 50px; height: 50px; background-color: #fff; border: 1px solid #ddd; text-align: center; }
        .img-container img { max-width: 100%; max-height: 100%; object-fit: contain; }
        
        /* Totales y Footer */
        .total-row td { background-color: #fef2f2; font-weight: bold; color: #dc2626; font-size: 14px; border-top: 2px solid #dc2626; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 40px; border-top: 1px solid #eee; padding-top: 10px; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">SK8 LIFE</div>
        <div class="title">// Reporte de Auditoría de Inventario</div>
        <div class="date-info">
            Emisión: {{ $fechaEmision ?? date('d/m/Y') }}<br>
            Hora: {{ $horaEmision ?? date('H:i A') }}
        </div>
    </div>

    <h3 style="font-size: 14px; text-transform: uppercase; color: #111; border-bottom: 2px solid #111; padding-bottom: 5px; margin-bottom: 15px;">
        Existencias Consolidadas en Base de Datos
    </h3>

    <table class="products-table">
        <thead>
            <tr>
                <th style="width: 5%;">REF</th>
                <th style="width: 15%;">Miniatura</th>
                <th style="width: 25%;">Nombre Técnico</th>
                <th style="width: 35%;">Descripción Operativa</th>
                <th style="width: 10%; text-align: center;">Precio</th>
                <th style="width: 10%; text-align: center;">Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            <tr>
                <td style="color: #888;">#{{ $producto->id }}</td>
                <td>
                    <div class="img-container">
                        @if($producto->imagen)
                            <img src="{{ public_path('storage/' . $producto->imagen) }}" alt="img">
                        @else
                            <span style="font-size: 9px; color:#999; display:block; padding-top:15px;">SIN FOTO</span>
                        @endif
                    </div>
                </td>
                <td style="font-weight: bold; text-transform: uppercase;">{{ $producto->nombre }}</td>
                <td style="color: #555;">{{ Str::limit($producto->descripcion ?? 'Sin descripción.', 60) }}</td>
                <td style="text-align: center; font-weight: bold;">${{ number_format($producto->precio, 2) }}</td>
                <td style="text-align: center; font-weight: bold; color: {{ $producto->stock > 0 ? '#111' : '#dc2626' }};">
                    {{ $producto->stock ?? 0 }} uds
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: #dc2626; font-weight: bold;">NO HAY PRODUCTOS EN INVENTARIO</td>
            </tr>
            @endforelse
            
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL UNIDADES EN STOCK:</td>
                <td colspan="2" style="text-align: center;">{{ $productos->sum('stock') }} uds</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        ITCA - FEPADE Centro Santa Tecla | Teléfono 2222 - 2222 | Documento Autogenerado por Sistema
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inventario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Reporte de Inventario</h2>
        <p>Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Cantidad</th>
                <th>Metro</th>
                <th>Fecha de Escaneo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($escaneos as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->sku }}</td>
                <td>{{ $item->cantidad }}</td>
                <td>{{ $item->metro }}</td>
                <td>{{ $item->fecha }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
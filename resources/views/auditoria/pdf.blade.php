<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Auditoría del Sistema</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #f0f0f0; }
        pre { white-space: pre-wrap; word-wrap: break-word; }
    </style>
</head>
<body>
    <h2>Auditoría del Sistema</h2>
    <table>
        <thead>
            <tr>
                <th>Evento</th>
                <th>Modelo</th>
                <th>ID</th>
                <th>Usuario</th>
                <th>Antes</th>
                <th>Después</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($audits as $item)
            <tr>
                <td>{{ $item->event }}</td>
                <td>{{ class_basename($item->auditable_type) }}</td>
                <td>{{ $item->auditable_id }}</td>
                <td>{{ $item->user?->name }}</td>
                <td><pre>{{ json_encode($item->old_values, JSON_PRETTY_PRINT) }}</pre></td>
                <td><pre>{{ json_encode($item->new_values, JSON_PRETTY_PRINT) }}</pre></td>
                <td>{{ $item->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

<h2>Reporte de Usuarios Completos</h2>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Estado</th>
            <th>Roles</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->id }}</td>
            <td>{{ $usuario->name }}</td>
            <td>{{ $usuario->estado }}</td>
            <td>{{ implode(', ', $usuario->roles->pluck('name')->toArray()) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

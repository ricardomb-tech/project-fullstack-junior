<h2>Reporte de Todas las Facturas</h2>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($facturas as $factura)
        <tr>
            <td>{{ $factura->id }}</td>
            <td>{{ $factura->client_id }}</td>
            <td>{{ $factura->created_at }}</td>
            <td>${{ number_format($factura->total_amount, 2) }}</td>
            <td>{{ $factura->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h2>Reporte Anual de Ingresos</h2>
<table border="1" width="100%">
	<thead>
		<tr>
			<th>Año</th>
			<th>Total de Facturas</th>
			<th>Total Ingresos</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>{{ \Carbon\Carbon::now()->year }}</td>
			<td>{{ $totalFacturas ?? '-' }}</td>
			<td>${{ number_format($ingresos, 2) }}</td>
		</tr>
	</tbody>
</table>

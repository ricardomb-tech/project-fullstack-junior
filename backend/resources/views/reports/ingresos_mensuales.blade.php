<h2>Reporte de Ingresos Mensuales</h2>
<table border="1" width="100%">
	<thead>
		<tr>
			<th>Mes</th>
			<th>Total de Facturas</th>
			<th>Total Ingresos</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>{{ \Carbon\Carbon::now()->format('F Y') }}</td>
			<td>{{ $totalFacturas ?? '-' }}</td>
			<td>${{ number_format($ingresos, 2) }}</td>
		</tr>
	</tbody>
</table>

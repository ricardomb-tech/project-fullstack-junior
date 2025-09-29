<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px 18px 18px 18px;
            color: #333;
            line-height: 1.5;
            background: #fff;
        }

        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }

        .company-info {
            flex: 1;
        }

        .logo {
            flex: 0 0 120px;
            text-align: right;
        }

        .logo img {
            max-height: 60px;
            max-width: 120px;
            object-fit: contain;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #1e40af;
            margin: 0;
        }

        .company-details {
            margin-top: 8px;
            color: #666;
            font-size: 13px;
        }

        .invoice-header {
            background-color: #f8fafc;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            gap: 24px;
        }

        .invoice-info {
            flex: 1;
        }

        .client-info {
            flex: 1;
        }

        .invoice-title {
            font-size: 22px;
            font-weight: bold;
            color: #1e40af;
            margin: 0 0 12px 0;
        }

        .info-row {
            margin-bottom: 8px;
        }

        .label {
            font-weight: bold;
            color: #374151;
            display: inline-block;
            width: 120px;
        }

        .value {
            color: #6b7280;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
            margin: 18px 0 10px 0;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 4px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            font-size: 12px;
        }

        .items-table th {
            background-color: #1e40af;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 13px;
        }

        .items-table th.text-right {
            text-align: right;
        }

        .items-table td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .items-table td.text-right {
            text-align: right;
        }

        .items-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .totals-section {
            margin-top: 18px;
            display: flex;
            gap: 24px;
        }

        .totals-content {
            flex: 1;
        }

        .totals-table {
            flex: 1;
        }

        .totals {
            background-color: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 8px;
        }

        .total-row.final {
            border-top: 2px solid #1e40af;
            padding-top: 8px;
            margin-top: 12px;
            font-size: 15px;
            font-weight: bold;
            color: #1e40af;
        }

        .total-label {
            font-weight: bold;
        }

        .total-value {
            text-align: right;
            font-weight: bold;
        }

        .notes-section {
            margin-top: 30px;
            background-color: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #1e40af;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-draft { background-color: #f3f4f6; color: #374151; }
        .status-pending { background-color: #fef3c7; color: #d97706; }
        .status-sent { background-color: #dbeafe; color: #2563eb; }
        .status-paid { background-color: #d1fae5; color: #059669; }
        .status-overdue { background-color: #fee2e2; color: #dc2626; }
        .status-cancelled { background-color: #f3f4f6; color: #6b7280; }

        .footer {
            margin-top: 32px;
            padding-top: 14px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 11px;
        }

        .currency {
            font-family: 'Courier New', monospace;
        }

        @page {
            margin: 18mm 12mm;
            size: A4;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="company-info">
            <h1 class="company-name">IGM BILLING</h1>
            <div class="company-details">
                Sistema de Facturación Integral<br>
                www.igmbilling.com<br>
                info@igmbilling.com
            </div>
        </div>
        <div class="logo">
            @if(file_exists(public_path('logo.png')))
                <img src="{{ public_path('logo.png') }}" alt="IGM Billing Logo" style="max-width: 110px; max-height: 50px;">
            @else
                <span style="color: #6b7280; font-size: 12px;">Sin logo</span>
            @endif
        </div>
    </div>

    <!-- Invoice Information -->
    <div class="invoice-header">
        <div class="invoice-info">
            <h2 class="invoice-title">FACTURA</h2>
            <div class="info-row">
                <span class="label">Número:</span>
                <span class="value">#{{ $invoice->invoice_number }}</span>
            </div>
            <div class="info-row">
                <span class="label">Fecha Emisión:</span>
                <span class="value">{{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Fecha Vencimiento:</span>
                <span class="value">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Estado:</span>
                <span class="status-badge status-{{ $invoice->status }}">
                    @switch($invoice->status)
                        @case('draft') Borrador @break
                        @case('pending') Pendiente @break
                        @case('sent') Enviada @break
                        @case('paid') Pagada @break
                        @case('overdue') Vencida @break
                        @case('cancelled') Cancelada @break
                        @default {{ ucfirst($invoice->status) }}
                    @endswitch
                </span>
            </div>
        </div>

        <div class="client-info">
        @if($invoice->client)
            <h3 class="section-title">Facturar A:</h3>
            <div style="font-weight: bold; font-size: 16px; margin-bottom: 10px;">
                {{ $invoice->client->name ?? 'Sin nombre' }}
            </div>
            <div class="info-row">
                <span class="label">Documento:</span>
                <span class="value">{{ $invoice->client->document_type ?? '' }} {{ $invoice->client->document_number ?? '' }}</span>
            </div>
            @if(!empty($invoice->client->email))
            <div class="info-row">
                <span class="label">Email:</span>
                <span class="value">{{ $invoice->client->email }}</span>
            </div>
            @endif
            @if(!empty($invoice->client->phone))
            <div class="info-row">
                <span class="label">Teléfono:</span>
                <span class="value">{{ $invoice->client->phone }}</span>
            </div>
            @endif
            @if(!empty($invoice->client->address))
            <div class="info-row">
                <span class="label">Dirección:</span>
                <span class="value">{{ $invoice->client->address }}</span>
            </div>
            @endif
        @else
            <h3 class="section-title">Facturar A:</h3>
            <div style="font-weight: bold; font-size: 16px; margin-bottom: 10px;">Sin cliente</div>
        @endif
    </div>

    @if($invoice->description)
    <div style="margin-bottom: 30px;">
        <h3 class="section-title">Descripción</h3>
        <p>{{ $invoice->description }}</p>
    </div>
    @endif

    <!-- Invoice Items -->
    <h3 class="section-title">Detalle de Items</h3>
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 35%;">Descripción</th>
                <th class="text-right" style="width: 15%;">Cantidad</th>
                <th class="text-right" style="width: 20%;">Precio Unitario</th>
                <th class="text-right" style="width: 15%;">IVA</th>
                <th class="text-right" style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->name }}</strong>
                    @if($item->description)
                        <br><small style="color: #6b7280;">{{ $item->description }}</small>
                    @endif
                </td>
                <td class="text-right">{{ number_format($item->quantity, 0) }}</td>
                <td class="text-right currency">${{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right">
                    @if($item->tax_rate > 0)
                        {{ number_format($item->tax_rate, 0) }}%<br>
                        <small class="currency">${{ number_format($item->tax_amount, 2) }}</small>
                    @else
                        -
                    @endif
                </td>
                <td class="text-right currency">${{ number_format($item->total ?: ($item->quantity * $item->unit_price + $item->tax_amount), 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals Section -->
    <div class="totals-section">
        <div class="totals-content">
            @if($invoice->notes)
            <div class="notes-section">
                <h4 style="margin: 0 0 10px 0; color: #1e40af;">Notas:</h4>
                <p style="margin: 0;">{{ $invoice->notes }}</p>
            </div>
            @endif
        </div>

        <div class="totals-table">
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Subtotal:</div>
                    <div class="total-value currency">${{ number_format($invoice->subtotal, 2) }}</div>
                </div>

                @if($invoice->tax_amount > 0)
                <div class="total-row">
                    <div class="total-label">IVA (19%):</div>
                    <div class="total-value currency">${{ number_format($invoice->tax_amount, 2) }}</div>
                </div>
                @endif

                <div class="total-row final">
                    <div class="total-label">TOTAL:</div>
                    <div class="total-value currency">${{ number_format($invoice->total_amount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>
            <strong>IGM BILLING</strong> - Sistema de Facturación Integral<br>
            Documento generado electrónicamente el {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
        </p>
    </div>
</body>
</html>

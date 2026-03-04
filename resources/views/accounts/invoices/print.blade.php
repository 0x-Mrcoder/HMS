<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; color: #333; margin: 0; padding: 20px; line-height: 1.5; font-size: 14px; }
        .receipt-header { display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .hospital-info h2 { margin: 0; color: #0d6efd; }
        .receipt-title { font-size: 24px; font-weight: bold; color: #666; }
        .billing-info { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .invoice-table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 1px solid #dee2e6; }
        .invoice-table td { padding: 12px; border-bottom: 1px solid #fee; }
        .text-end { text-align: right; }
        .total-row td { font-size: 18px; font-weight: bold; border-top: 2px solid #dee2e6; }
        .footer { text-align: center; margin-top: 60px; color: #999; font-size: 12px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Print Again</button>
        <button onclick="window.close()">Close Window</button>
    </div>

    <div class="receipt-header">
        <div class="hospital-info">
            <h2>{{ config('hms.hospital.name', 'CYBERHAUSA CLINIC') }}</h2>
            <p>123 Medical Avenue, Kano State, Nigeria<br>Phone: +234 812 345 6789</p>
        </div>
        <div class="receipt-title">PAYMENT RECEIPT</div>
    </div>

    <div class="billing-info">
        <div>
            <strong>BILL TO:</strong><br>
            {{ $invoice->patient->full_name }}<br>
            ID: {{ $invoice->patient->hospital_id }}<br>
            Tel: {{ $invoice->patient->phone }}
        </div>
        <div class="text-end">
            <strong>INVOICE #:</strong> {{ $invoice->invoice_number }}<br>
            <strong>DATE:</strong> {{ $invoice->created_at->format('d M Y') }}<br>
            <strong>STATUS:</strong> {{ strtoupper($invoice->status) }}
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">₦{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">₦{{ number_format($item->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-end">TOTAL PAID</td>
                <td class="text-end">₦{{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Thank you for choosing {{ config('hms.hospital.name', 'our hospital') }}. This is a computer-generated receipt.</p>
        <p>Generated at: {{ now()->format('d M Y, h:i A') }}</p>
    </div>
</body>
</html>

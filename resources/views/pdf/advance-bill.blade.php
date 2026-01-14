<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #000;
        }
        .invoice-box {
            max-width: 400px;
            margin: 20px auto;
            border: 1px dashed #000;
            padding: 15px;
            text-align: left;
        }
        .invoice-box h2 {
            text-align: center;
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        .section {
            margin-bottom: 10px;
        }
        .section p {
            margin: 3px 0;
        }
        .totals {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            margin: 10px 0;
            padding: 8px 0;
        }
        .totals p {
            margin: 3px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 8px;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-partial { background: #fff3cd; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #cce5ff; color: #004085; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h2>Invoice #{{ $paymentDetail->invoice->invoice_number }}</h2>

        <div class="section">
            <p><strong>Invoice Date:</strong> {{ $paymentDetail->invoice->created_at->format('Y-m-d') }}</p>
            <p><strong>Status:</strong>
                <span class="status-badge status-{{ $paymentDetail->invoice->status }}">
                    {{ ucfirst($paymentDetail->invoice->status) }}
                </span>
            </p>
        </div>

        <div class="section">
            <p><strong>Shop:</strong> {{ $paymentDetail->invoice->shop->name }}</p>
            <p><strong>Address:</strong> {{ $paymentDetail->invoice->shop->address ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $paymentDetail->invoice->shop->phone ?? 'N/A' }}</p>
        </div>

        <div class="section">
            <p><strong>Payment Method:</strong> {{ ucfirst($paymentDetail->payment_method) }}</p>
            @if($paymentDetail->payment_method === 'cheque' && $paymentDetail->cheque_number)
            <p><strong>Cheque No:</strong> {{ $paymentDetail->cheque_number }}</p>
            @endif
            @if($paymentDetail->payment_method === 'cheque' && $paymentDetail->cheque_date)
            <p><strong>Cheque Date:</strong> {{ \Carbon\Carbon::parse($paymentDetail->cheque_date)->format('Y-m-d') }}</p>
            @endif
            <p><strong>Payment Date:</strong> {{ $paymentDetail->created_at->format('Y-m-d H:i') }}</p>
        </div>

        <div class="totals">
            <p><strong>Subtotal:</strong> Rs. {{ number_format($paymentDetail->invoice->subtotal, 2) }}</p>
            <p><strong>Advance Paid:</strong> Rs. {{ number_format($paymentDetail->invoice->advance, 2) }}</p>
            <p><strong>Remaining Balance:</strong> Rs. {{ number_format($paymentDetail->invoice->total_price, 2) }}</p>
        </div>

        <div class="section">
            <p><strong>Advance Payment:</strong> Rs. {{ number_format($paymentDetail->amount, 2) }}</p>
        </div>

        <div class="footer">
            <p>Thank you for your payment!</p>
            <p>&copy; {{ date('Y') }} Sales Tracking System</p>
            <p><em>Auto generated receipt - no signature required</em></p>
        </div>
    </div>
</body>
</html>

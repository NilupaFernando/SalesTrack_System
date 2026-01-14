<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; color: #333; font-size: 14px; background: #fff; }
        .container { max-width: 700px; margin: 30px auto; background: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);}
        .header { border-bottom: 2px solid #007BFF; padding-bottom: 15px; margin-bottom: 25px;}
        .header h1 { margin: 0; font-size: 28px; color: #007BFF;}
        .header p { margin: 4px 0; font-size: 13px; color: #555;}
        .user-card { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #eee; margin-bottom: 25px;}
        .user-card h3 { margin-top: 0; font-size: 16px; color: #007BFF; border-bottom: 1px solid #ddd; padding-bottom: 8px; margin-bottom: 10px;}
        .user-details p { margin: 4px 0; color: #444;}
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px;}
        table th, table td { text-align: left; padding: 10px; border: 1px solid #ddd;}
        table th { background: #007BFF; color: #fff;}
        .signatures-row { display: flex; justify-content: flex-end; gap: 60px; margin-top: 40px; margin-bottom: 0;}
        .signature-block { text-align: center; width: 180px;}
        .signature-line { margin-top: 50px; border-top: 1px solid #555; width: 140px; margin-left: auto; margin-right: auto;}
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #777;}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Invoice</h1>
            <p><strong>Company:</strong> Sales Tracking System</p>
            <p><strong>Issued On:</strong> {{ $invoice->created_at->format('Y-m-d') }}</p>
        </div>
        <div class="user-card">
            <h3>User & Shop Details</h3>
            <div class="user-details">
                <p><strong>User:</strong> {{ $invoice->user ? $invoice->user->name : 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $invoice->user->email ?? '-' }}</p>
                <p><strong>Phone:</strong> {{ $invoice->user->phone ?? '-' }}</p>
                <p><strong>Shop:</strong> {{ $invoice->shop ? $invoice->shop->name : 'N/A' }}</p>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Subtotal</th>
                    <th>Advance</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ number_format($invoice->subtotal, 2) }}</td>
                    <td>{{ number_format($invoice->advance, 2) }}</td>
                    <td>{{ number_format($invoice->total_price, 2) }}</td>
                    <td>{{ ucfirst($invoice->status) }}</td>
                </tr>
            </tbody>
        </table>
        <div class="signatures-row">
            <div class="signature-block">
                <p><strong>Approved By</strong></p>
                <div class="signature-line"></div>
            </div>
            <div class="signature-block">
                <p><strong>Issued By</strong></p>
                <div class="signature-line"></div>
            </div>
        </div>
        <div class="footer">
            <p>Thank you for using Sales Tracking System!</p>
            <p>&copy; {{ date('Y') }} Sales Tracking System — Auto Generated Invoice</p>
        </div>
    </div>
</body>
</html>

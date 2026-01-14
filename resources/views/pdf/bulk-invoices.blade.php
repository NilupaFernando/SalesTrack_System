<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Invoices PDF</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 14px;
            background: #fff;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            color: #007BFF;
        }
        .header p {
            margin: 4px 0;
            font-size: 13px;
            color: #555;
        }
        .sub-header {
            text-align: center;
            margin-bottom: 20px;
            font-size: 16px;
            color: #444;
        }
        .user-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
            margin-bottom: 25px;
        }
        .user-card h3 {
            margin-top: 0;
            font-size: 16px;
            color: #007BFF;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .user-details p {
            margin: 4px 0;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        table thead {
            background: #007BFF;
            color: #fff;
        }
        table th, table td {
            text-align: left;
            padding: 10px;
            border: 1px solid #ddd;
        }
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        .signatures-row {
            display: flex;
            justify-content: flex-end;
            gap: 60px;
            margin-top: 40px;
            margin-bottom: 0;
        }
        .signature-block {
            text-align: center;
            width: 180px;
        }
        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #555;
            width: 140px;
            margin-left: auto;
            margin-right: auto;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- HEADER --}}
        <div class="header">
            <div>
                <h1>Bulk Invoices</h1>
                <p><strong>Company:</strong> Sales Tracking System</p>
                <p><strong>Address:</strong> 123 Business Street, City, Country</p>
            </div>
            <div>
                <p><strong>Issued On:</strong> {{ now()->format('Y-m-d') }}</p>
            </div>
        </div>

        <div class="sub-header">Generated Bulk Invoice Report</div>

        {{-- User Details Card --}}
        @if(count($invoices) > 0 && $invoices[0]->user)
        <div class="user-card">
            <h3>Selected User Details</h3>
            <div class="user-details">
                <p><strong>Name:</strong> {{ $invoices[0]->user->name }}</p>
                <p><strong>Email:</strong> {{ $invoices[0]->user->email ?? '-' }}</p>
                <p><strong>Phone:</strong> {{ $invoices[0]->user->phone ?? '-' }}</p>
                <p><strong>Role:</strong> {{ $invoices[0]->user->role ?? '-' }}</p>
            </div>
        </div>
        @endif

        {{-- Invoice Table --}}
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice Number</th>
                    <th>User</th>
                    <th>Shop</th>
                    <th>Subtotal</th>
                    <th>Advance</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->id }}</td>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->user ? $invoice->user->name : 'N/A' }}</td>
                    <td>{{ $invoice->shop ? $invoice->shop->name : 'N/A' }}</td>
                    <td>{{ number_format($invoice->subtotal, 2) }}</td>
                    <td>{{ number_format($invoice->advance, 2) }}</td>
                    <td>{{ number_format($invoice->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SIGNATURES --}}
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

        {{-- FOOTER --}}
        <div class="footer">
            <p>Thank you for using Sales Tracking System!</p>
            <p>&copy; {{ date('Y') }} Sales Tracking System — Auto Generated Invoice</p>
        </div>
    </div>
</body>
</html>

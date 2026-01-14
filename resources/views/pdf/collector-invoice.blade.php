{{-- filepath: /F:/RedCode Projects/RC-SalesTrackSystem/resources/views/pdf/user-invoice.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Invoice #{{ $user->id }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 14px;
        }
        .container {
            max-width: 900px;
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
        .user-info {
            margin-bottom: 30px;
        }
        .user-info h3 {
            margin-top: 0;
            font-size: 16px;
            color: #007BFF;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .user-info {
            width: 48%;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
            margin-bottom: 10px;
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
        .total {
            text-align: right;
            margin-top: 10px;
        }
        .total p {
            margin: 4px 0;
            font-weight: bold;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature p {
            margin: 0;
            font-weight: bold;
        }
        .signature-line {
            margin-top: 40px;
            border-top: 1px solid #555;
            width: 200px;
            margin-left: auto;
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
                <h1>User Invoice</h1>
                <p><strong>Company:</strong> Sales Tracking System</p>
                <p><strong>Address:</strong> 123 Business Street, City, Country</p>
            </div>
            <div>
                <p><strong>User ID:</strong> #{{ $user->id }}</p>
                <p><strong>Date:</strong> {{ now()->format('Y-m-d') }}</p>
            </div>
        </div>

        {{-- User DETAILS --}}
        <div class="user-info">
            <h3>user Details</h3>
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong> {{ $user->phone }}</p>
        </div>

        {{-- INVOICES TABLE --}}
        <table>
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>User</th>
                    <th>Shop</th>
                    <th>Address</th>
                    <th>Sub Total</th>
                    <th>Advance</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->id }}</td>
                    <td>{{ $invoice->user->name }}</td>
                    <td>{{ $invoice->shop->name }}</td>
                    <td>{{ $invoice->shop->address }}</td>
                    <td>{{ number_format($invoice->subtotal, 2) }}</td>
                    <td>{{ number_format($invoice->advance, 2) }}</td>
                    <td>{{ number_format($invoice->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- TOTAL --}}
        <div class="total">
            <p>Total Invoices: {{ count($invoices) }}</p>
            <p>Total Amount: Rs {{ number_format($invoices->sum('total_price'), 2) }}</p>
        </div>

        {{-- SIGNATURE --}}
        <div class="signature">
            <p>Issued By: {{ $invoice->issued_by }}</p>
            <div class="signature-line"></div>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>Sales Tracking System &copy; {{ date('Y') }}</p>
        </div>
    </div>
</body>
</html>

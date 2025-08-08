<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
            padding: 5px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h2>Invoice {{ $invoice->invoice_number }}</h2>
    <p><strong>Tanggal:</strong> {{ $invoice->invoice_date }}</p>
    <p><strong>Customer:</strong> {{ $invoice->customer->name }}</p>
    <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>

    <h4>Detail Item:</h4>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->invoiceItems as $item)
            <tr>
                <td>{{ $item->product->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total: Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</h3>

    @if ($invoice->notes)
    <p><strong>Catatan:</strong> {{ $invoice->notes }}</p>
    @endif
</body>

</html>
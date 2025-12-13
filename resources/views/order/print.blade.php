<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->invoice }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .invoice-container {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .invoice-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }

        .invoice-header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            color: #333;
            letter-spacing: 2px;
        }

        .invoice-header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }

        .invoice-info {
            margin-bottom: 25px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item {
            font-size: 13px;
        }

        .info-item strong {
            display: block;
            margin-bottom: 3px;
            color: #333;
        }

        .info-item span {
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background: #f8f9fa;
            border-top: 2px solid #007bff;
            border-bottom: 2px solid #007bff;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 13px;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            color: #555;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .qty-cell {
            text-align: center;
        }

        .price-cell {
            text-align: right;
        }

        .total-row {
            background: #f8f9fa;
            border-top: 2px solid #007bff;
            font-weight: 700;
        }

        .total-row td {
            padding: 14px 12px;
            color: #333;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #007bff;
            color: #fff;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-secondary {
            background: #6c757d;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .invoice-container {
                border: none;
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }

            .action-buttons {
                display: none;
            }

            .invoice-header {
                border-bottom: 1px solid #333;
            }
        }
    </style>
</head>
<body>

<div class="invoice-container">

    {{-- HEADER --}}
    <div class="invoice-header">
        <h1>INVOICE</h1>
        <p>No: {{ $order->invoice }}</p>
    </div>

    {{-- INFO --}}
    <div class="invoice-info">
        <div class="info-item">
            <strong>Pelanggan</strong>
            <span>{{ $order->member_id ?? '-' }}</span>
        </div>
        <div class="info-item">
            <strong>Tanggal</strong>
            <span>{{ $order->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th style="width: 80px;" class="qty-cell">Qty</th>
                <th style="width: 150px;" class="price-cell">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $d)
            <tr>
                <td>{{ $products[$d->product_id]->name ?? 'Produk #' . $d->product_id }}</td>
                <td class="qty-cell">{{ $d->quantity }}</td>
                <td class="price-cell">Rp {{ number_format($d->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" class="price-cell" style="text-align: right;">TOTAL</td>
                <td class="price-cell">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- BUTTON --}}
    <div class="action-buttons">
        <a href="{{ url('order') }}" class="btn btn-secondary">← Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 Print</button>
    </div>

</div>

<script>
    // Auto-print when page loads
    window.addEventListener('load', function(){
        setTimeout(function(){
            window.print()
        }, 500)
    })
</script>

</body>
</html>

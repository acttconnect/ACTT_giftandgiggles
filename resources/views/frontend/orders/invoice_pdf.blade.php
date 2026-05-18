<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #111;
            margin: 0;
            padding: 0;
            background: #f6f6f6;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: 30px auto;
            background: #ffffff;
            padding: 40px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 3px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand img {
            height: 50px;
        }

        .brand h1 {
            font-size: 22px;
            margin: 0;
            font-style: italic;
            letter-spacing: 1px;
        }

        .invoice-meta {
            text-align: right;
        }

        .invoice-meta p {
            margin: 3px 0;
        }

        /* ADDRESS */
        .addresses {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .address-box {
            width: 48%;
        }

        .address-box h4 {
            margin-bottom: 6px;
            font-size: 11px;
            text-transform: uppercase;
            color: #555;
        }

        .address-box p {
            margin: 2px 0;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #f3f4f6;
            text-align: left;
            padding: 12px;
            font-size: 11px;
            text-transform: uppercase;
            border-bottom: 2px solid #ddd;
        }

        tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
        }

        .text-right {
            text-align: right;
        }

        /* TOTALS */
        .totals {
            margin-top: 30px;
            width: 100%;
            max-width: 350px;
            margin-left: auto;
        }

        .totals table {
            width: 100%;
        }

        .totals td {
            padding: 8px 0;
        }

        .totals .grand {
            font-size: 16px;
            font-weight: bold;
            border-top: 2px solid #111;
            padding-top: 10px;
        }

        /* FOOTER */
        .footer {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 20px;
            font-size: 11px;
            color: #555;
            text-align: center;
        }

        /* PRINT */
        @media print {
            body {
                background: none;
            }
            .invoice-wrapper {
                margin: 0;
                box-shadow: none;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="invoice-wrapper">

    <!-- HEADER -->
    <div class="header">
        <div class="brand">
            <img src="{{ asset('assets/frontend/images/logo1.png') }}" alt="Logo">
           
        </div>

        <div class="invoice-meta">
            <p><strong>Invoice #:</strong> {{ $order->id }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
            <p><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
        </div>
    </div>

    <!-- ADDRESSES -->
    <div class="addresses">
        <div class="address-box">
            <h4>Billed To</h4>
            <p><strong>{{ $order->user->name }}</strong></p>
            <p>{{ $order->user->email }}</p>
            <p>{{ $order->address ?? '—' }}</p>
        </div>

        <div class="address-box">
            <h4>Sold By</h4>
            <p><strong>Gifts & Giggles Pvt. Ltd.</strong></p>
            <p>support@giftsgiggles.com</p>
            <p>India</p>
        </div>
    </div>

    <!-- ITEMS -->
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>₹{{ number_format($item->price, 2) }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-right">
                    ₹{{ number_format($item->price * $item->qty, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTALS -->
    <div class="totals">
        <table>
            <tr>
                <td>Subtotal</td>
                <td class="text-right">₹{{ number_format($order->total, 2) }}</td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td class="text-right">₹0.00</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td class="text-right">₹0.00</td>
            </tr>
            <tr class="grand">
                <td>Total</td>
                <td class="text-right">₹{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Thank you for shopping with <strong>Gifts & Giggles</strong> 💝</p>
        <p>This is a computer-generated invoice and does not require a signature.</p>
    </div>

    <!-- PRINT BUTTON -->
    <div class="no-print" style="text-align:center; margin-top:20px;">
        <button onclick="window.print()"
                style="padding:10px 20px; font-weight:bold; cursor:pointer;">
            Print / Save as PDF
        </button>
    </div>

</div>

</body>
</html>

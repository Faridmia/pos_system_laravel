<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->id }}</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
            background-color: #f5f5f5;
        }
        .receipt-wrapper {
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            background-color: #fff;
            padding: 10px;
            color: #000;
            border: 1px solid #ddd;
        }
        h2, h3, h4, p {
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .header {
            margin-bottom: 15px;
            text-align: center;
        }
        .header h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .header p {
            font-size: 0.85rem;
            margin-bottom: 4px;
        }
        .divider {
            border-bottom: 1px dashed #000;
            margin: 15px 0;
        }
        .info {
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 4px 0;
        }
        .info .text-right {
            text-align: right;
        }
        .items {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }
        .items th {
            border-bottom: 1px dashed #000;
            border-top: 1px dashed #000;
            padding: 8px 0;
            text-align: left;
        }
        .items th.text-right, .items td.text-right {
            text-align: right;
        }
        .items td {
            padding: 6px 0;
            vertical-align: top;
        }
        .totals {
            width: 100%;
            font-size: 0.85rem;
            margin-top: 15px;
        }
        .totals td {
            padding: 4px 0;
        }
        .totals .text-right {
            text-align: right;
        }
        .totals .bold {
            font-weight: bold;
            font-size: 1rem;
        }
        .footer {
            text-align: center;
            font-size: 0.85rem;
            margin-top: 25px;
            margin-bottom: 10px;
        }
        @media print {
            body {
                background-color: #fff;
                padding: 0;
                margin: 0;
            }
            .receipt-wrapper {
                padding: 5mm;
                width: 80mm;
                border: none;
                margin: 0;
            }
            @page {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">
    <div class="receipt-wrapper">
        <div class="header">
            @php
                $setting = \App\Models\Setting::first();
            @endphp
            <h3>{{ !empty($setting->website_name) ? $setting->website_name : 'Super Shop' }}</h3>
            <p>123 POS Address Line<br>City, Country</p>
            <p>Tel: +123456789</p>
        </div>
        
        <div class="divider"></div>
        
        <div class="info">
            <table>
                <tr>
                    <td><strong>Receipt No:</strong></td>
                    <td class="text-right">#{{ $sale->id }}</td>
                </tr>
                <tr>
                    <td><strong>Date:</strong></td>
                    <td class="text-right">{{ date('d M Y, h:i A', strtotime($sale->created_at)) }}</td>
                </tr>
                <tr>
                    <td><strong>Cashier:</strong></td>
                    <td class="text-right">{{ $sale->user->name ?? 'Admin' }}</td>
                </tr>
                <tr>
                    <td><strong>Customer:</strong></td>
                    <td class="text-right">{{ $sale->member->name ?? 'Walk-in Customer' }}</td>
                </tr>
            </table>
        </div>
        
        <table class="items">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="width: 25%; text-align: center;">Qty</th>
                    <th class="text-right" style="width: 30%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->sale_details as $detail)
                <tr>
                    <td>
                        {{ $detail->product->name_product ?? 'Unknown' }}<br>
                        <small>${{ number_format($detail->price, 2) }}</small>
                    </td>
                    <td style="text-align: center;">{{ $detail->quantity }}</td>
                    <td class="text-right">${{ number_format($detail->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="divider"></div>
        
        <table class="totals">
            <tr>
                <td>Subtotal</td>
                <td class="text-right">${{ number_format($sale->sub_total, 2) }}</td>
            </tr>
            @if($sale->discount_amount > 0)
            <tr>
                <td>Discount</td>
                <td class="text-right">-${{ number_format($sale->discount_amount, 2) }}</td>
            </tr>
            @endif
            @if($sale->tax_amount > 0)
            <tr>
                <td>Tax</td>
                <td class="text-right">${{ number_format($sale->tax_amount, 2) }}</td>
            </tr>
            @endif
            <tr class="bold">
                <td>Grand Total</td>
                <td class="text-right">${{ number_format($sale->total, 2) }}</td>
            </tr>
            @if(isset($sale->paid_amount))
            <tr>
                <td>Paid</td>
                <td class="text-right">${{ number_format($sale->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Due/Change</td>
                <td class="text-right">${{ number_format($sale->due_amount ?? 0, 2) }}</td>
            </tr>
            @endif
        </table>
        
        <div class="divider"></div>
        
        <div class="footer">
            <p>Thank you for shopping with us!</p>
            <p>Please come again.</p>
        </div>
    </div>
</body>
</html>

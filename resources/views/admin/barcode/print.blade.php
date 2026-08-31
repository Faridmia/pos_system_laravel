<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Barcodes - {{ $product->name_product }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #fff;
        }
        .label-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }
        .label-box {
            width: 180px;
            height: auto;
            border: 1px dashed #ccc;
            padding: 10px;
            text-align: center;
            box-sizing: border-box;
            page-break-inside: avoid;
        }
        .prod-name {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }
        .prod-price {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .barcode-img {
            max-width: 100%;
            height: 40px;
            margin-bottom: 2px;
        }
        .barcode-txt {
            font-size: 10px;
            letter-spacing: 2px;
        }
        
        @media print {
            body { padding: 0; }
            .label-box { border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background: #0d6efd; color: #fff; border: none; border-radius: 5px;">Print Labels</button>
    </div>

    <div class="label-grid">
        @for($i = 0; $i < $quantity; $i++)
        <div class="label-box">
            <div class="prod-name">{{ $product->name_product }}</div>
            <div class="prod-price">${{ number_format($product->selling_price, 2) }}</div>
            <img src="data:image/png;base64,{{ $barcode }}" class="barcode-img" alt="Barcode">
            <div class="barcode-txt">{{ $code }}</div>
        </div>
        @endfor
    </div>
</body>
</html>

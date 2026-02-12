<!DOCTYPE html>
<html>
<head>
    <title>Product Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
        }
        h2 {
            margin-bottom: 5px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        .total-row th {
            background: #ddd;
        }
    </style>
</head>
<body>

<h2>{{ $product->product_name }}</h2>
<p class="subtitle">
    {{ $product->product_description }}
</p>

<table>
    <thead>
        <tr>
            <th>Brand</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($product->brands as $brand)
            <tr>
                <td>{{ $brand->brand_name }}</td>
                <td>₹{{ number_format($brand->price, 2) }}</td>
            </tr>
        @endforeach
        <tr class="total-row">
            <th>Total</th>
            <th>₹{{ number_format($totalPrice, 2) }}</th>
        </tr>
    </tbody>
</table>

</body>
</html>

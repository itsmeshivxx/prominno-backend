<!DOCTYPE html>
<html>
<head>
    <title>Product PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2>{{ $product->product_name }}</h2>
<p>{{ $product->product_description }}</p>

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
                <td>₹{{ $brand->price }}</td>
            </tr>
        @endforeach
        <tr>
            <th>Total</th>
            <th>₹{{ $totalPrice }}</th>
        </tr>
    </tbody>
</table>

</body>
</html>

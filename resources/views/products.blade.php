<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
</head>
<body>
    <h1>รายการสินค้า</h1>

    @foreach ($products as $product)
        <div style="margin-bottom: 12px;">
            <p>ชื่อสินค้า: {{ $product->name }}</p>
            <p>ราคา: {{ $product->price }}</p>
            <p>จำนวนคงเหลือ: {{ $product->stock }}</p>
        </div>
        <hr>
    @endforeach
</body>
</html>
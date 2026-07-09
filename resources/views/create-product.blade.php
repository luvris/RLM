<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้า</title>
</head>

<body>
    <h1>ฟอร์มเพิ่มสินค้า</h1>

    <form action="/products" method="POST">
        @csrf

        <div>
            <label>ชื่อสินค้า</label>
            <input type="text" name="name">
        </div>

        <div>
            <label>ราคา</label>
            <input type="number" name="price">
        </div>

        <div>
            <label>จำนวนคงเหลือ</label>
            <input type="number" name="stock">
        </div>

        <button type="submit">บันทึก</button>
    </form>
</body>

</html>

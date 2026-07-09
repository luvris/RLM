<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello Laravel</title>
</head>

<body>
    <h1>
        สวัสดี {{ $name }}<br>
        ปีนี้ฉันอายุ {{ $age }}<br>
        ฉันอยู่ในไทย จังหวัด {{$city}}
    </h1>
    <p>
        นี่คือหน้า HTML ที่มาจาก resource/views/hello.blade.php
    </p>
</body>

</html>
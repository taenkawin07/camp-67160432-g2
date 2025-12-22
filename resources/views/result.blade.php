<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลที่คุณกรอก</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body style="background-color:#e1feffff">

<div class="container pt-5">
    <div class="p-5 shadow bg-white rounded-4">
        <h2 class="text-center mb-4">ข้อมูลที่คุณกรอก</h2>
        @if(isset($photo))
    <p><b>รูปภาพ :</b></p>
    <img src="{{ asset('storage/' . $photo) }}"
         class="img-thumbnail"
         width="200">
@endif
        <p><b>ชื่อ :</b> {{ request('fname') }}</p>
        <p><b>นามสกุล :</b> {{ request('lname') }}</p>
        <p><b>วันเกิด :</b> {{ request('birthdate') }}</p>
        <p><b>เพศ :</b> {{ request('gender') }}</p>
        <p><b>ที่อยู่ :</b> {{ request('address') }}</p>
        <p><b>สีที่ชอบ :</b> {{ request('color') }}</p>
        <p><b>เพลงที่ชอบ :</b>
            {{ implode(', ', request('music', [])) }}
        </p>

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="btn btn-primary">
                กลับไปหน้าฟอร์ม
            </a>
        </div>
    </div>
</div>

</body>
</html>

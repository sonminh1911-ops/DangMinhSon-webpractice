<?php
$hoTen     = "Đặng Minh Sơn";
$mssv      = "225002033";
$gioiThieu = "Vài dòng giới thiệu về bản thân.	";
$duAn = [
    "CHỦ ĐỀ 1:HỆ THỐNG QUẢN LÝ KHÓA HỌC VÀ ĐĂNG KÝ 
HỌC PHẦN",
    "Tên dự án hoặc bài tập khác (nếu có)"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân</title>
</head>
<body>
    <h1><?= $hoTen ?></h1>
    <p><strong>MSSV:</strong> <?= $mssv ?></p>
    <p><?= $gioiThieu ?></p>

    <h2>Các dự án đã làm</h2>
    <ul>
        <?php foreach ($duAn as $da): ?>
            <li><?= $da ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
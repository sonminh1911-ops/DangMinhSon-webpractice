<?php

$hoTen  = "Đặng Minh Sơn";
$mssv   = "225002033";
$lop    = "Công nghệ thông tin D2025A";
$email  = "sonminh1911@gmail.com";
$github = "https://github.com/sonminh1911-ops";
$slogan = "Sinh viên đang học lập trình web, từng bước xây dựng sản phẩm của riêng mình.";


$gioiThieu = "Mình là Đặng Minh Sơn,hiện tại đang là sinh viên trường Đại Học Thủ Đô Hà Nội và đang học ngành Công nghệ thông tin khóa D2025A. Mình học lập trình web để mong muốn chạy được một trang PHP trên XAMPP và đọc hiểu các lỗi cơ bản. Ngoài học tập, mình thích chơi các môn thể thao như đá bóng,đá cầu,chơi game...";

$kyNang = [
    ["HTML & CSS", 70],
    ["PHP", 60],
    ["MySQL", 50],
    ["Git & GitHub", 45],
    ["JavaScript", 40],
];

$duAn = [
    [
        "ten"  => "Hệ thống quản lý khóa học và đăng ký học phần",
        "loai" => "Dự án nhóm",
        "moTa" => "Phần mình phụ trách: [ví dụ: trang đăng ký học phần và kết nối cơ sở dữ liệu].",
        "link" => "https://github.com/sonminh1911-ops/repository-nhom",
    ],
    [
        "ten"  => "[Tên bài tập hoặc dự án khác]",
        "loai" => "Bài tập",
        "moTa" => "[Mô tả ngắn: làm gì, dùng công nghệ nào].",
        "link" => "https://github.com/sonminh1911-ops/DangMinhSon-webpractice",
    ],
];

$mucTieu = [
    "Hoàn thành đầy đủ 9 buổi thực hành của học phần",
    "Tự làm được một website có PHP và MySQL",
    "Dùng được Git và GitHub để lưu và đẩy code",
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $hoTen ?> - Giới thiệu</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            line-height: 1.6;
        }
        .hero {
            background: linear-gradient(135deg, #1d4ed8, #ec4899);
            padding: 70px 20px 90px;
            text-align: center;
            color: #fff;
        }
        .avatar {
            width: 110px; height: 110px;
            border-radius: 50%;
            background: #fff;
            color: #1d4ed8;
            font-size: 2.6rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }
        .hero h1 { font-size: 2.2rem; }
        .slogan { opacity: 0.9; margin-top: 8px; }
        .info-line { margin-top: 12px; font-size: 0.95rem; }
        .info-line span { margin: 0 10px; }
        .container { max-width: 960px; margin: -50px auto 40px; padding: 0 20px; }
        .card {
            background: #1e293b;
            border-radius: 14px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        .card h2 { color: #f472b6; margin-bottom: 15px; }
        .skill { margin-bottom: 14px; }
        .skill-top { display: flex; justify-content: space-between; margin-bottom: 4px; }
        .bar { background: #334155; border-radius: 10px; height: 10px; overflow: hidden; }
        .fill { background: linear-gradient(90deg, #1d4ed8, #ec4899); height: 100%; }
        .project {
            border-left: 4px solid #1d4ed8;
            padding: 12px 18px;
            margin-bottom: 15px;
            background: #0f172a;
            border-radius: 8px;
        }
        .project h3 { font-size: 1.05rem; margin: 6px 0 4px; }
        .project a, .contact a { color: #f472b6; text-decoration: none; }
        .tag {
            display: inline-block;
            font-size: 0.8rem;
            background: #1d4ed8;
            color: #fff;
            padding: 2px 10px;
            border-radius: 12px;
        }
        .buoi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
        }
        .buoi {
            background: #0f172a;
            border: 1px solid #1d4ed8;
            border-radius: 8px;
            text-align: center;
            padding: 12px 0;
            font-size: 0.9rem;
        }
        .goals li { margin: 0 0 8px 20px; }
        footer { text-align: center; color: #64748b; padding: 20px; font-size: 0.9rem; }
        @media (max-width: 600px) {
            .hero h1 { font-size: 1.6rem; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <header class="hero">
        <div class="avatar"><?= mb_substr($hoTen, 0, 1) ?></div>
        <h1><?= $hoTen ?></h1>
        <p class="slogan"><?= $slogan ?></p>
        <p class="info-line">
            <span>MSSV: <?= $mssv ?></span>
            <span>Lớp: <?= $lop ?></span>
        </p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Giới thiệu bản thân</h2>
            <p><?= $gioiThieu ?></p>
        </section>

        <section class="card contact">
            <h2>Liên hệ</h2>
            <p>Email: <?= $email ?></p>
            <p>GitHub: <a href="<?= $github ?>" target="_blank"><?= $github ?></a></p>
        </section>

        <section class="card">
            <h2>Kỹ năng</h2>
            <?php foreach ($kyNang as [$ten, $mucDo]): ?>
                <div class="skill">
                    <div class="skill-top">
                        <span><?= $ten ?></span>
                        <span><?= $mucDo ?>%</span>
                    </div>
                    <div class="bar"><div class="fill" style="width: <?= $mucDo ?>%"></div></div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <h2>Dự án đã làm</h2>
            <?php foreach ($duAn as $da): ?>
                <div class="project">
                    <span class="tag"><?= $da["loai"] ?></span>
                    <h3><?= $da["ten"] ?></h3>
                    <p><?= $da["moTa"] ?></p>
                    <p><a href="<?= $da["link"] ?>" target="_blank">Xem trên GitHub →</a></p>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <h2>Bài tập thực hành (9 buổi)</h2>
            <div class="buoi-grid">
                <?php for ($i = 1; $i <= 9; $i++): ?>
                    <div class="buoi">Buổi <?= str_pad($i, 2, "0", STR_PAD_LEFT) ?></div>
                <?php endfor; ?>
            </div>
        </section>

        <section class="card">
            <h2>Mục tiêu học kỳ này</h2>
            <ul class="goals">
                <?php foreach ($mucTieu as $mt): ?>
                    <li><?= $mt ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

    <footer>© <?= date("Y") ?> <?= $hoTen ?> - Môn Lập trình web</footer>
</body>
</html>

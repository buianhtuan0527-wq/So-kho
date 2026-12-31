<?php require 'hasLogin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ | Sổ kho</title>
    <link rel="shortcut icon" href="../Images/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="../Css/header.css">
    <link rel="stylesheet" href="../Css/introduce.css">
</head>
<body>
    <header class="bg-header">
        <div class="header-container">
            <a href="index.php">
                <div class="logo">
                    <img src="../Images/favicon.svg" width="32" height="32" và alt="Sổ kho">
                    <h1>Sổ kho</h1>
                </div>
            </a>
            <nav>
                <ul>
                    <li><button onclick="location.href='profile.php'"><?= $name ?></button></li> 
                    <p>|</p>
                    <p>Liên hệ</p>
                    <p>|</p>
                    <li><button onclick="location.href='logout.php'">Đăng xuất</button></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <h2 class="introduce-title">QUẢN LÍ KHO HÀNG</h2>
        <section id="introduce">
            <a href="productList.php">
                <article class="introduce-features bg-gray">
                    <h3><span class="number-title">1.</span>Quản lý & Tra cứu Danh sách Hàng hóa</h3>
                    <p>Hiển thị, tìm kiếm, lọc, thêm mới, chỉnh sửa và quản lý tồn kho của các mặt hàng.</p>
                </article>
            </a>
            
            <a href="report.php">
                <article class="introduce-features">
                    <h3><span class="number-title">2. </span>Báo cáo & Thống kê Kho hàng</h3>
                    <p>Tổng hợp chỉ số tồn kho, biểu đồ biến động và hỗ trợ tạo nhanh mặt hàng mới.</p>
                </article>
            </a>

            <a href="movements.php">
                <article class="introduce-features bg-gray">
                    <h3><span class="number-title">3.</span>Lịch sử Nhập & Xuất kho</h3>
                    <p>Ghi nhận và tra cứu các giao dịch nhập hoặc xuất theo mặt hàng và thời gian.</p>
                </article>
            </a>
            
        </section>
    </main>
    <footer id="contact">
        <hr>
        <p>Bùi Anh Tuấn - 111033</p>
    </footer>
</body>
</html>

<?php require 'hasLogin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
    <link rel="stylesheet" href="">
</head>
<body>
    <header class="bg-header">
        <div class="header-container">
            <a href="#">
                <div class="logo">
                    <img src="../Images/favicon.svg" width="32" height="32" và alt="Sổ kho">
                    <h1>Sổ kho</h1>
                </div>
            </a>
            <nav>
                <ul>
                    <li><a href="introduce.php">Giới thiệu</a></li>
                    <li><a href="#contact">Liên hệ</a></li>
                    <li><button onclick="location.href='login.php'">Đăng nhập</button></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <form action="verify.php" method="post">
            <label for="">Số điện thoại: </label>
            <input type="tel" name="" id="">
        </form>
    </main>
</body>
</html>
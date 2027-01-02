<?php
    session_start();
    require_once 'database.php';

    $name = '';
    $sex = '';
    $dateOfBirth = '';
    $phonenumber = '';
    $address = '';

    $username = '';
    $password = '';
    $error = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $sex = $_POST['sex'];
        $dateOfBirth = $_POST['dateOfBirth'];
        $phonenumber = $_POST['phonenumber'];
        $address = $_POST['address'];

        $username   = trim($_POST['username'] ?? '');
        $password   = $_POST['password'] ?? '';
        $repassword = $_POST['repassword'] ?? '';
            
        $stmt = $conn->prepare("SELECT * FROM accounts WHERE UserName = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = true;
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO Accounts (Name, Sex, DateOfBirth, PhoneNumber, Address, UserName, Password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $sex, $dateOfBirth, $phonenumber, $address, $username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
    <link rel="stylesheet" href="../Css/header.css">
    <link rel="stylesheet" href="../Css/form.css">
</head>
<body>
    <header class="bg-header">
        <div class="header-container">
            <a href="#">
                <div class="logo">
                    <img src="../Images/favicon.svg" width="32" height="32" và alt="Sổ kho">
                    <h1>Quản lí kho hàng</h1>
                </div>
            </a>
            <nav>
                <ul>
                    <li><a href="introduce.php">Giới thiệu</a></li> 
                    <p>|</p>
                    <li><a href="#contact">Liên hệ</a></li>
                    <p>|</p>
                    <li><button onclick="location.href='login.php'">Đăng nhập</button></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section id="sigup">
            <form action="sigup.php" method="post">
                <fieldset>
                    <legend>Thông tin cá nhân</legend>
                    <label for="name">Họ và tên</label> 
                    <input type="text" name="name" id="name" value="<?= $name ?>" required> <br>

                    <fieldset class="sex">
                        <legend>Giới tính</legend>
                        <input type="radio" name="sex" value="Nam" id="male" checked> <label for="male">Nam</label> 
                        <input type="radio" name="sex" value="Nữ" id="female"> <label for="female">Nữ</label>
                    </fieldset>

                    <label for="date">Ngày thang nam sinh</label> 
                    <input type="date" name="dateOfBirth" id="date"> 

                    <label for="phonenumber">Số điện thoại</label> 
                    <input type="tel" name="phonenumber" value="<?= $phonenumber ?>" id="phonenumber" required> 

                    <label for="address">Địa chỉ</label> 
                    <input type="text" name="address" id="address" required> 
                </fieldset>

                <fieldset>
                    <legend>Tài khoản</legend>
                    <label for="username">Tên tài khoản</label> 
                    <input type="text" name="username" id="username" value="<?= $username ?>" required> 

                    <label for="password">Mật khẩu</label> 
                    <input type="password" name="password" id="password"> 

                    <label for="re-password">Nhập lại mật khẩu</label> 
                    <input type="password" name="repassword" id="repassword" required> 
                </fieldset>
                
                <button type="submit">Tạo tài khoản</button>
            </form>
        </section>
    </main>
    <footer id="contact">
        <hr>
        <p>Bùi Anh Tuấn - 111033</p>
    </footer>
</body>
</html>

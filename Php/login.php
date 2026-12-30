<?php
    session_start();
    require_once 'database.php';

    if (isset($_SESSION['userID'])) {
        header("location: index.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        $stmt = $conn->prepare("SELECT * FROM Accounts Where username = ?");
        $stmt->execute([$username]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && password_verify($password, $account['Password'])) {
            $_SESSION["userID"] = $account["AccountID"];
            $_SESSION["name"] = $account["Name"];
            header("location: index.php");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
    <link rel="stylesheet" href="../Css/header.css">
    <link rel="stylesheet" href="../Css/form.css">
    <link rel="stylesheet" href="../Css/login.css">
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
                    <p>|</p>
                    <li><a href="#contact">Liên hệ</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section>
            <form action="login.php" method="post">
                <fieldset>
                    <legend>Tài khoản</legend>

                    <label for="user">Tên tài khoản</label>
                    <input type="text" name="username" id="user">
                    
                    <label for="pw">Mật khẩu</label>
                    <input type="password" name="password" id="pw">
                </fieldset>
                <a href="verify.php">Quên mật khẩu</a>
                <p>Chưa có tài khoản? <a href="sigup.php">Đăng kí ngay</a></p>
                <button type="submit">Đăng nhập</button>
            </form>
        </section>
    </main>
    <footer id="contact">
        <hr>
        <p>Bùi Anh Tuấn - 111033</p>
    </footer>
</body>
</html>
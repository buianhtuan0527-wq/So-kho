<?php require 'hasLogin.php'; ?>

<?php
    $userID = $_SESSION['userID'];
    $name = $_SESSION["name"];
    $stmt = $conn->prepare("SELECT * FROM Accounts WHERE AccountID = ?");
    $stmt->execute([$userID]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
    <link rel="stylesheet" href="../Css/header.css">
    <style>
        dl {
            display: grid;
            grid-template-columns: max-content 1fr;
            gap: 8px 16px;
        }
        dt { font-weight: bold; }
        dd { margin: 0; }
    </style>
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
                    <li><button onclick="location.href='logout.php'">Đăng xuất</button></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <h2>Thông tin cá nhân</h2>
        <section>
           <dl>
                <dt>ID:</dt>
                <dd><?= $account['AccountID'] ?></dd>

                <dt>Họ và tên:</dt>
                <dd><?= $account['Name'] ?></dd>

                <dt>Giới tính:</dt>
                <dd><?= $account['Sex'] ?></dd>

                <dt>Ngày sinh:</dt>
                <dd><?= $account['DateOfBirth'] ?></dd>

                <dt>SDT:</dt>
                <dd><?= $account['PhoneNumber'] ?></dd>

                <dt>Ngày tạo:</dt>
                <dd><?= $account['CreateAt'] ?></dd>
            </dl>
        </section>
    </main>
</body>
</html>
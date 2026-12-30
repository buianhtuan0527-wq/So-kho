<?php require 'hasLogin.php'; ?>
<?php
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sach Hàng Hóa | Sổ kho</title>
    <link rel="shortcut icon" href="../Images/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="../Css/header.css">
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

    </main>
</body>
</html>
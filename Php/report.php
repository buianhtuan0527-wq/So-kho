<?php require 'hasLogin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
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
    
</body>
</html>
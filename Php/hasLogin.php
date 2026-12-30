<?php 
    session_start();
    require_once 'database.php';

    if (!isset($_SESSION["userID"])) {
        header("location: login.php");
        exit();
    }

    $name = $_SESSION["name"];
?>
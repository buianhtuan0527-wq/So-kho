<?php
    // cần thêm tính năng lọc đuôi file
    function saveImagePath() {  
        $img = $_FILES['img']['tmp_name'];
        $path = '../Images/' . $_FILES['img']['name'];
        move_uploaded_file($img, $path);
        return $path;
    }
    function addProduct() {}
?>
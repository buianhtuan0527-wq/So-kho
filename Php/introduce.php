<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu | Sổ kho</title>
    <link rel="icon" type="image/svg+xml" href="../Images/favicon.svg">
    <link rel="stylesheet" href="../Css/header.css">
    <link rel="stylesheet" href="../Css/introduce.css">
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
                    <p>|</p>
                    <li><button onclick="location.href='login.php'">Đăng nhập</button></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <h2 class="introduce-title">Các tính năng để quản lí kho hàng</h2>
        <section id="introduce">
            <article class="introduce-features bg-gray">
                <h3><span class="number-title">1.</span>Quản lý & tra cứu danh sách sản phẩm tồn kho</h3>
                <p>Hiển thị trực quan hình ảnh, giá nhập và số lượng tồn, hỗ trợ tìm kiếm nhanh và phân trang</p>
            </article>
            <article class="introduce-features">
                <h3><span class="number-title">2. </span>Thêm mới sản phẩm vào kho</h3>
                <p>Cho phép tạo nhanh mặt hàng mới thông qua nút thêm để cập nhật dữ liệu kho kịp thời.</p>
            </article>
            <article class="introduce-features bg-gray">
                <h3><span class="number-title">3. </span>Chỉnh sửa thông tin sản phẩm</h3>
                <p>Cập nhật nhanh tên, hình ảnh, giá nhập hoặc số lượng tồn khi có thay đổi.</p>
            </article>
            <article class="introduce-features">
                <h3><span class="number-title">4. </span>Xóa sản phẩm khỏi kho</h3>
                <p>Loại bỏ các mặt hàng ngừng kinh doanh hoặc nhập nhầm để giữ dữ liệu tồn kho gọn gàng.</p>
            </article>
            <article class="introduce-features bg-gray">
                <h3><span class="number-title">5. </span>Thống kê các mặt hàng có trong kho</h3>
                <p>Tổng hợp nhanh số lượng mặt hàng, tổng tồn kho và giá trị ước tính để nắm tình hình kho tức thì.</p>
            </article>
            <article class="introduce-features">
                <h3><span class="number-title">6. </span>Hoàn toàn miễn phí & mời trải nghiệm</h3>
                <p>Sử dụng miễn phí các tính năng quản lí kho hàng; bấm Trải nghiệm ngay hoặc Đăng Nhập để bắt đầu thao tác thực tế.</p>
            </article>
        </section>
        <section id="try">
            <button class="tap" onclick="location.href='sigup.php'">Trải nghiệm ngay</button>
        </section>
    </main> 
    <footer id="contact">
        <hr>
        <p>Bùi Anh Tuấn - 111033</p>
    </footer>
</body>
</html>
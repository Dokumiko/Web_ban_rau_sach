<?php
include("../conection.php");
session_start();

// Lấy ID thành viên từ URL hoặc Session để đảm bảo an toàn
if (isset($_GET['id'])) {
    $ID_ThanhVien = $_GET['id'];
} else if (isset($_SESSION['ID_ThanhVien'])) {
    $ID_ThanhVien = $_SESSION['ID_ThanhVien'];
} else {
    echo "Không tìm thấy thông tin tài khoản!";
    exit;
}

// Lấy thông tin tài khoản hiện tại
$sql_Cus = "SELECT * FROM thanhvien WHERE ID_ThanhVien = '$ID_ThanhVien' LIMIT 1";
$query_Cus = mysqli_query($mysqli, $sql_Cus);
$row = mysqli_fetch_array($query_Cus);

$error = ""; // Biến chứa thông báo lỗi

if (isset($_POST['sua'])) {
    $oldPassword = $_POST['old-password'];
    $newPassword = $_POST['new-password'];
    $newPasswordRepeat = $_POST['new-password-repeat'];
    $MatKhauHienTai = $row['MatKhau'];

    // Validate dữ liệu
    if (empty($oldPassword) || empty($newPassword) || empty($newPasswordRepeat)) {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } 
    else if ($oldPassword != $MatKhauHienTai) {
        $error = "Mật khẩu cũ không chính xác.";
    } 
    else if ($newPassword != $newPasswordRepeat) {
        $error = "Mật khẩu nhập lại không trùng khớp.";
    } 
    else if ($newPassword == $oldPassword) {
        $error = "Mật khẩu mới không được trùng với mật khẩu cũ.";
    } 
    else {
        // Thực hiện UPDATE (Ghi đè mật khẩu cũ)
        $sql_update = "UPDATE thanhvien SET MatKhau='$newPassword' WHERE ID_ThanhVien='$ID_ThanhVien'";
        
        if (mysqli_query($mysqli, $sql_update)) {
            // Đổi mật khẩu thành công -> Đăng xuất để đăng nhập lại
            echo "<script>alert('Đổi mật khẩu thành công! Vui lòng đăng nhập lại.'); window.location.href='logout.php';</script>";
            exit();
        } else {
            $error = "Lỗi hệ thống: " . mysqli_error($mysqli);
        }
    }
}
?>
<!DOCTYPE html>
<html style="scroll-behavior: smooth">

<head>
  <meta charset=utf-8>
  <title>Đổi mật khẩu</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../themify-icons/themify-icons.css">
  <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="../image/png">
  <style>
    /* CSS để đẩy nội dung xuống dưới menu fixed */
    body { padding-top: 130px; } 
  </style>
</head>

<body>
  <div class="sticky-top" style="top: 0; position: fixed; width: 100%;">
    <div class="menu">
      <nav class="navbar navbar-expand-lg header-custom" style="background-color: #4fc53bff;">
        <div class="container-fluid font-header-custom">
          <a class="navbar-branch" href="../index.php">
            <img src="../image/logo/logochinh.png" height="120">
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" href="../index.php" style="color:white;">TẤT CẢ SẢN PHẨM</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../cart" style="color:white;">GIỎ HÀNG</a>
              </li>
              <?php if (isset($_SESSION['TenDangNhap'])) { ?>
                <li class="nav-item">
                  <a class="nav-link" href="../historyOrder.php" style="color:white;">LỊCH SỬ ĐẶT HÀNG</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="logout.php" style="color:white;">ĐĂNG XUẤT</a>
                </li>
                <li class="nav-item">
                  <a type="button" class="btn btn-secondary"
                    href="profile.php?id=<?php echo $_SESSION['ID_ThanhVien'] ?>" id="btn"
                    style="color:white;"> <?php echo $_SESSION['HoVaTen'] ?>
                  </a>
                </li>
              <?php } else { ?>
                <li><a type="button" class="btn btn-secondary" href="login.php">&nbsp;ĐĂNG NHẬP </a></li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>

  <div class="container">
    
    <!-- HIỂN THỊ THÔNG BÁO LỖI TẠI ĐÂY (RÕ RÀNG HƠN) -->
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger text-center mt-4">
            <strong>Thông báo:</strong> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="card bg-light mt-4 mx-auto" style="max-width: 500px;">
      <article class="card-body">
        <h4 class="card-title mt-3 text-center">Đổi mật khẩu</h4>
        <p class="text-center text-muted">Cập nhật mật khẩu mới cho tài khoản</p>
        <hr>
        <form action="" method="POST">
          <div class="form-group mb-3">
            <label><b>Mật khẩu cũ:</b></label>
            <input type="password" name="old-password" class="form-control" placeholder="Nhập mật khẩu hiện tại" required>
          </div>
          
          <div class="form-group mb-3">
            <label><b>Mật khẩu mới:</b></label>
            <input type="password" name="new-password" class="form-control" placeholder="Nhập mật khẩu mới" required>
          </div>
          
          <div class="form-group mb-4">
            <label><b>Nhập lại mật khẩu mới:</b></label>
            <input type="password" name="new-password-repeat" class="form-control" placeholder="Xác nhận mật khẩu mới" required>
          </div>
          
          <div class="form-group">
            <input type="submit" class="btn btn-primary btn-block w-100" name="sua" value="Lưu thay đổi">
          </div>
          <div class="text-center mt-3">
              <a href="profile.php?id=<?php echo $ID_ThanhVien; ?>">Quay lại trang cá nhân</a>
          </div>
        </form>
      </article>
    </div>

    <br><br>
    
    <hr class="hr--large">
    <div class="space" style="text-align: center;">
      <p class="site-footer__copyright-content">
        © 2025, Cửa hàng Rau Sạch Online
      </p>
    </div>
  </div>

</body>
<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</html>
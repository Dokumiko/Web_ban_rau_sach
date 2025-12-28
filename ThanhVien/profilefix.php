<?php
include("../conection.php");
session_start();

// 1. Lấy ID thành viên an toàn
if (isset($_GET['id'])) {
    $ID_ThanhVien = $_GET['id'];
} else if (isset($_SESSION['ID_ThanhVien'])) {
    $ID_ThanhVien = $_SESSION['ID_ThanhVien'];
} else {
    echo "Không tìm thấy thông tin tài khoản!";
    exit;
}

// 2. Lấy thông tin hiện tại để hiển thị vào form
$sql_Cus = "SELECT * FROM thanhvien WHERE ID_ThanhVien = '$ID_ThanhVien' LIMIT 1";
$query_Cus = mysqli_query($mysqli, $sql_Cus);
$row = mysqli_fetch_array($query_Cus);

$error = "";   // Biến chứa lỗi
$success = ""; // Biến chứa thông báo thành công

// 3. XỬ LÝ KHI BẤM NÚT SỬA
if (isset($_POST['sua'])) {
    $HoVaTen = $_POST['HoVaTen'];
    $Email = $_POST['Email'];
    $SoDienThoai = $_POST['SoDienThoai'];
    $DiaChi = $_POST['DiaChi'];

    // --- VALIDATE DỮ LIỆU ---
    
    // Kiểm tra rỗng
    if (empty($HoVaTen) || empty($Email) || empty($SoDienThoai) || empty($DiaChi)) {
        $error = "Vui lòng nhập đầy đủ tất cả thông tin.";
    }
    // Kiểm tra định dạng Email chuẩn
    else if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $error = "Địa chỉ Email không hợp lệ (Ví dụ: name@gmail.com).";
    }
    // Kiểm tra số điện thoại (Chỉ chứa số, độ dài 10)
    else if (!preg_match("/^[0-9]*$/", $SoDienThoai)) {
        $error = "Số điện thoại không hợp lệ (Phải là chữ số).";
    }
    else {
        // --- CẬP NHẬT DỮ LIỆU ---
        $sql_update = "UPDATE thanhvien SET 
                       HoVaTen='$HoVaTen', 
                       Email='$Email', 
                       DiaChi='$DiaChi', 
                       SoDienThoai='$SoDienThoai' 
                       WHERE ID_ThanhVien='$ID_ThanhVien'";
        
        if (mysqli_query($mysqli, $sql_update)) {
            // Cập nhật lại Session tên để hiển thị ngay trên Menu
            $_SESSION['HoVaTen'] = $HoVaTen; 
            
            // Chuyển hướng về trang Profile cá nhân thay vì đăng xuất
            echo "<script>
                    alert('Cập nhật thông tin thành công!');
                    window.location.href='profile.php?id=$ID_ThanhVien';
                  </script>";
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
  <title>Sửa thông tin cá nhân</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../themify-icons/themify-icons.css">
  <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="../image/png">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css">
  <style>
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
                <li class="nav-item" >
                <a class="nav-link active"  href="../historyOrder.php" style="color:white;">LỊCH SỬ ĐẶT HÀNG</a>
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
    
    <!-- HIỂN THỊ THÔNG BÁO LỖI -->
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger text-center mt-4">
            <strong><i class="fas fa-exclamation-triangle"></i> Lỗi:</strong> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="card bg-light mt-4 mx-auto" style="max-width: 500px;">
      <article class="card-body">
        <h4 class="card-title mt-3 text-center">Cập nhật thông tin</h4>
        <p class="text-center text-muted">Chỉnh sửa thông tin cá nhân của bạn</p>
        <hr>
        
        <form action="" method="POST">
            <!-- Họ và Tên -->
            <div class="form-group mb-3">
                <label>Họ và tên:</label>
                <div class="input-group">
                    <span class="input-group-text"> <i class="fa fa-user"></i> </span>
                    <input name="HoVaTen" class="form-control" value="<?php echo $row['HoVaTen'] ?>" required>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group mb-3">
                <label>Email:</label>
                <div class="input-group">
                    <span class="input-group-text"> <i class="fa fa-envelope"></i> </span>
                    <input name="Email" class="form-control" value="<?php echo $row['Email'] ?>" required>
                </div>
            </div>

            <!-- Số điện thoại -->
            <div class="form-group mb-3">
                <label>Số điện thoại:</label>
                <div class="input-group">
                    <span class="input-group-text"> <i class="fa fa-phone"></i> </span>
                    <input name="SoDienThoai" class="form-control" value="<?php echo $row['SoDienThoai'] ?>" required>
                </div>
            </div>

            <!-- Địa chỉ -->
            <div class="form-group mb-4">
                <label>Địa chỉ giao hàng:</label>
                <div class="input-group">
                    <span class="input-group-text"> <i class="fa fa-building"></i> </span>
                    <input name="DiaChi" class="form-control" value="<?php echo $row['DiaChi'] ?>" required>
                </div>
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
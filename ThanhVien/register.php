<?php
include("../conection.php");

// Xử lý dữ liệu từ người dùng
if (isset($_POST['submit'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $password_repeat = $_POST['password-repeat'];
  $email = $_POST['email'];
  $fullname = $_POST['fullname'];
  $address = $_POST['address'];
  $phonenumber = $_POST['phonenumber'];
  $NgayDangKi = date("Y-m-d H:i:s");
  
  // Validate dữ liệu
  $partten = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
  
  if ($username != "" && $password != "" && $password_repeat != "" && $email != "" && $fullname != "" && $address != "" && $phonenumber != "") {
    if ($password != $password_repeat) {
      $checkRegister = "Mật khẩu nhập lại không khớp!";
    } else if (!preg_match($partten, $email, $matchs)){
      $checkRegister = "Email không đúng định dạng!";
    } else if (!preg_match("/^[0-9]*$/", $phonenumber)){
      $checkRegister = "Số điện thoại không hợp lệ (chỉ được nhập số).";
    } else {
      // Kiểm tra tên đăng nhập đã tồn tại chưa
      $sql_check = mysqli_query($mysqli, "SELECT * FROM thanhvien WHERE TenDangNhap = '$username'");
      if(mysqli_num_rows($sql_check) > 0){
          $checkRegister = "Tên tài khoản đã tồn tại, vui lòng chọn tên khác.";
      } else {
          // Thêm mới thành viên
          $sql_add = "INSERT INTO thanhvien(TenDangNhap, MatKhau, Email, HoVaTen, DiaChi, SoDienThoai, NgayDangKi) 
                      VALUES('$username', '$password', '$email', '$fullname', '$address', '$phonenumber', '$NgayDangKi')";
          $query_add = mysqli_query($mysqli, $sql_add);
          if ($query_add) {
            echo "<script>alert('Đăng ký thành công! Hãy đăng nhập ngay.'); window.location.href='login.php';</script>";
          } else {
            $checkRegister = "Lỗi hệ thống, vui lòng thử lại sau.";
          }
      }
    }
  } else {
    $checkRegister = "Vui lòng nhập đầy đủ thông tin!";
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Cửa hàng Rau Sạch</title>
    <!-- Sử dụng chung bộ thư viện CSS để đồng bộ giao diện -->
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            /* height: 100vh; Không set height cố định vì form đăng ký dài */
        }
        #register .container #register-row #register-column #register-box {
            margin-top: 30px;
            margin-bottom: 30px;
            max-width: 700px; /* Rộng hơn form đăng nhập chút */
            border: 1px solid #e3e3e3;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .btn-custom {
            background-color: #28a745; /* Màu xanh lá cho nút đăng ký */
            color: white;
            border-radius: 50px;
            border: none;
            padding: 10px 0;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: #218838;
            color: white;
        }
        .form-title {
            color: #28a745;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 20px;
        }
        label { font-weight: 600; color: #555; }
        .required { color: red; margin-left: 3px; }
    </style>
</head>
<body>
    <div id="register">
        <!-- Nút quay lại trang chủ -->
        <div class="container pt-4">
            <div class="d-flex justify-content-between">
                <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Trang chủ
                </a>
                <a href="login.php" class="btn btn-outline-info btn-sm">
                    Đăng nhập <i class="fas fa-sign-in-alt ml-1"></i>
                </a>
            </div>
        </div>

        <div class="container">
            <div id="register-row" class="row justify-content-center align-items-center">
                <div id="register-column" class="col-md-8">
                    <div id="register-box" class="col-md-12">
                        <form id="register-form" class="form" action="" method="post">
                            <h3 class="form-title">ĐĂNG KÝ THÀNH VIÊN</h3>
                            
                            <!-- Thông báo lỗi -->
                            <?php if (isset($checkRegister)): ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <?php echo $checkRegister; ?>
                                </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Họ và Tên:<span class="required">*</span></label>
                                        <input type="text" name="fullname" class="form-control" required placeholder="Nguyễn Văn A" value="<?php echo isset($fullname) ? $fullname : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Số điện thoại:<span class="required">*</span></label>
                                        <input type="text" name="phonenumber" class="form-control" required placeholder="09xxxxxxx" value="<?php echo isset($phonenumber) ? $phonenumber : ''; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Địa chỉ nhận hàng:<span class="required">*</span></label>
                                <input type="text" name="address" class="form-control" required placeholder="Số nhà, đường, phường/xã..." value="<?php echo isset($address) ? $address : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Email:<span class="required">*</span></label>
                                <input type="email" name="email" class="form-control" required placeholder="email@example.com" value="<?php echo isset($email) ? $email : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Tên tài khoản:<span class="required">*</span></label>
                                <input type="text" name="username" class="form-control" required placeholder="Nhập tên tài khoản" value="<?php echo isset($username) ? $username : ''; ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Mật khẩu:<span class="required">*</span></label>
                                        <input type="password" name="password" class="form-control" required placeholder="Nhập mật khẩu">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nhập lại mật khẩu:<span class="required">*</span></label>
                                        <input type="password" name="password-repeat" class="form-control" required placeholder="Nhập lại mật khẩu">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mt-4">
                                <input type="submit" name="submit" class="btn btn-block btn-custom" value="ĐĂNG KÝ NGAY">
                            </div>
                            
                            <div class="text-center mt-3">
                                <span class="text-muted small">Đã có tài khoản? <a href="login.php" class="text-success font-weight-bold">Đăng nhập tại đây</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
</body>
</html>
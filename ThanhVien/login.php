<?php
include("../conection.php");
session_start();

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  
  // Lấy thông tin user
  $sql_getName = "SELECT * FROM thanhvien WHERE TenDangNhap = '$username' LIMIT 1";
  $query_getName = mysqli_query($mysqli, $sql_getName);
  $row_getName = mysqli_fetch_array($query_getName);
  
  if ($username == '' || $password == '') {
    $checkLogin = 'Hãy nhập đủ thông tin!';
  } else {

    $sql_login = mysqli_query($mysqli, "SELECT * FROM thanhvien WHERE TenDangNhap = '$username' AND MatKhau = '$password' LIMIT 1");
    $count = mysqli_num_rows($sql_login);
    
    if ($count > 0) {
      $_SESSION['TenDangNhap'] = $username;
      $_SESSION['HoVaTen'] = $row_getName['HoVaTen'];
      $_SESSION['ID_ThanhVien'] = $row_getName['ID_ThanhVien'];
      $_SESSION['Email'] = $row_getName['Email'];
      header("location:../index.php");
    } else {
      $checkLogin = 'Tên đăng nhập hoặc mật khẩu sai';
    }
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Cửa hàng Rau Sạch</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            height: 100vh;
        }
        #login .container #login-row #login-column #login-box {
            margin-top: 60px;
            max-width: 600px;
            min-height: 380px;
            border: 1px solid #e3e3e3;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 30px;
        }
        #login .container #login-row #login-column #login-box #login-form {
            padding: 20px;
        }
        .btn-custom {
            background-color: #17a2b8;
            color: white;
            border-radius: 50px;
        }
        .btn-custom:hover {
            background-color: #138496;
            color: white;
        }
    </style>
</head>
<body>
    <div id="login">
        <!-- Nút quay lại trang chủ -->
        <div class="container pt-4">
            <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Quay lại trang chủ
            </a>
        </div>

        <div class="container">
            <div id="login-row" class="row justify-content-center align-items-center">
                <div id="login-column" class="col-md-6">
                    <div id="login-box" class="col-md-12">
                        <form id="login-form" class="form" action="" method="post">
                            <h3 class="text-center text-info mb-4">ĐĂNG NHẬP</h3>
                            
                            <!-- Thông báo lỗi -->
                            <div style="text-align:center; color:red; min-height: 25px;">
                                <?php echo isset($checkLogin) ? $checkLogin : ""; ?>
                            </div>

                            <div class="form-group">
                                <label for="username" class="text-dark font-weight-bold">Tên đăng nhập:</label><br>
                                <input type="text" name="username" id="username" class="form-control" required placeholder="Nhập tên đăng nhập">
                            </div>
                            <div class="form-group">
                                <label for="password" class="text-dark font-weight-bold">Mật khẩu:</label><br>
                                <input type="password" name="password" id="password" class="form-control" required placeholder="Nhập mật khẩu">
                            </div>
                            
                            <div class="form-group mt-4">
                                <input type="submit" name="login" class="btn btn-info btn-block btn-custom" value="ĐĂNG NHẬP">
                            </div>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <span class="text-muted small">Chưa có tài khoản? <a href="register.php" class="text-info font-weight-bold">Đăng ký</a></span>
                                <a href="../admin/login.php" class="text-muted small">Quản trị viên?</a>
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
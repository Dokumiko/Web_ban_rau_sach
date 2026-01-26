<?php
include("../conection.php");
session_start();
?>

<!DOCTYPE html>
<html style="scroll-behavior: smooth">

<head>
  <meta charset=utf-8>
  <title>Giỏ hàng của bạn</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.js">
  <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.min.js">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../themify-icons/themify-icons.css">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="image/png">

  <style>
    body { background-color: #f8f9fa; }

    /* Cart Item Style */
    .cart-item {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        transition: transform 0.2s;
    }
    .cart-item:hover { transform: translateY(-3px); }
    
    .item-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 20px;
    }
    
    .item-info { flex-grow: 1; }
    .item-name { font-weight: 700; font-size: 1.1rem; color: #333; margin-bottom: 5px; }
    
    /* Style giá trong item */
    .item-price-box { font-size: 0.95rem; }
    .item-price-new { color: #d0021b; font-weight: 700; }
    .item-price-old { text-decoration: line-through; color: #999; margin-left: 8px; font-size: 0.85rem; }
    .badge-discount { background: #d0021b; color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; margin-left: 5px; vertical-align: middle; }

    /* Nút số lượng */
    .qty-btn {
        background: #f1f1f1;
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-weight: bold;
        color: #333;
    }
    .qty-btn:hover { background: #e2e2e2; }
    .qty-input {
        width: 40px;
        text-align: center;
        border: none;
        font-weight: 600;
        background: transparent;
    }

    /* Cart Summary (Cột phải) */
    .cart-summary {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        position: sticky;
        top: 100px;
    }
    .summary-title { font-weight: 800; margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; }
    .total-row { font-size: 1.2rem; font-weight: 800; color: #d0021b; border-top: 1px dashed #ddd; padding-top: 15px; margin-top: 15px; }
    
    .btn-checkout {
        background: #248A32;
        color: white;
        border-radius: 50px;
        padding: 12px;
        font-weight: 700;
        text-transform: uppercase;
        width: 100%;
        margin-top: 20px;
        border: none;
        box-shadow: 0 4px 10px rgba(36, 138, 50, 0.3);
        transition: all 0.3s;
    }
    .btn-checkout:hover { background: #1e7229; box-shadow: 0 6px 15px rgba(36, 138, 50, 0.4); color: white; }

    .btn-remove { color: #999; transition: color 0.3s; }
    .btn-remove:hover { color: #d0021b; }
    
    .empty-cart { text-align: center; padding: 50px 0; }
    .empty-cart i { font-size: 4rem; color: #ddd; margin-bottom: 20px; }
  </style>
</head>

<body>
  <!-- MENU -->
  <div class="sticky-top">
    <div class="menu sticky-top">
      <nav class="navbar navbar-expand-lg header-custom" style="background-color: #4fc53bff;">
        <div class="container-fluid font-header-custom">
          <a class="navbar-branch" href="../index.php">
            <img src="../image/logo/logochinh.png" height="80">
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" href="../sanpham/index.php" style="color:white;">TẤT CẢ SẢN PHẨM</a>
              </li>
              <?php if (isset($_SESSION['TenDangNhap'])) { ?>
                <li class="nav-item">
                    <a class="nav-link" href="../cart" style="color:white; font-weight:bold;">GIỎ HÀNG</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="../historyOrder.php" style="color:white;">LỊCH SỬ ĐẶT HÀNG</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="../ThanhVien/logout.php" style="color:white;">ĐĂNG XUẤT</a>
                </li>
                <li class="nav-item">
                  <a type="button" class="btn btn-secondary" href="../ThanhVien/profile.php?id=<?php echo $_SESSION['ID_ThanhVien']?>" id="btn" style="color:white;"> <?php echo $_SESSION['HoVaTen']?></a>
                </li>
              <?php } else { ?>
                <li><a type="button" class="btn btn-secondary" href="../ThanhVien/login.php">&nbsp;ĐĂNG NHẬP </a></li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="container mt-5 mb-5">
    
    <?php if (isset($_SESSION['TenDangNhap'])) { ?>
        <h2 class="mb-4 font-weight-bold text-dark"><i class="fas fa-shopping-bag mr-2 text-success"></i> Giỏ hàng của bạn</h2>
        
        <form action="../order/saveorder.php?id=<?php echo $_SESSION['ID_ThanhVien']; ?>" method="POST">
            <div class="row">
                <!-- Cột Trái: Danh sách sản phẩm -->
                <div class="col-lg-8">
                    <?php
                    $allMoney = 0;
                    $allAmount = 0;

                    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                        foreach ($_SESSION['cart'] as $key => $value) {
                            
                            // [LOGIC MỚI] Check lại giá từ DB để đảm bảo tính đúng giá giảm
                            $id_sp = $key;
                            $giaHienTai = $value['GiaBan']; // Mặc định lấy giá cũ trong session
                            $giaGoc_display = $value['GiaBan'];
                            $giamGia_display = 0;

                            $sql_check = "SELECT * FROM sanpham WHERE ID_SanPham = '$id_sp' LIMIT 1";
                            $query_check = mysqli_query($mysqli, $sql_check);
                            
                            if($query_check && mysqli_num_rows($query_check) > 0){
                                $row_check = mysqli_fetch_array($query_check);
                                $giaGoc_display = $row_check['GiaBan'];
                                $giamGia_display = isset($row_check['GiamGia']) ? $row_check['GiamGia'] : 0;
                                
                                // Tính giá sau giảm
                                $giaMoi = $giaGoc_display * (1 - $giamGia_display/100);
                                
                                // Quyết định giá bán cuối cùng
                                $giaHienTai = ($giamGia_display > 0) ? $giaMoi : $giaGoc_display;

                                // [QUAN TRỌNG] Cập nhật lại giá vào Session để file saveorder.php tính đúng
                                $_SESSION['cart'][$key]['GiaBan'] = $giaHienTai;
                            }

                            // Tính thành tiền
                            $money = $value['qty'] * $giaHienTai;
                            $allMoney += $money;
                            $allAmount += $value['qty'];
                    ?>
                        <div class="cart-item">
                            <img src="../image/product/<?php echo $value['Img']; ?>" class="item-img" alt="Sản phẩm">
                            
                            <div class="item-info">
                                <div class="item-name"><?php echo $value['TenSanPham']; ?></div>
                                <div class="item-price-box">
                                    <?php if($giamGia_display > 0): ?>
                                        <span class="item-price-new"><?php echo number_format($giaHienTai); ?> đ</span>
                                        <span class="item-price-old"><?php echo number_format($giaGoc_display); ?> đ</span>
                                        <span class="badge-discount">-<?php echo $giamGia_display; ?>%</span>
                                    <?php else: ?>
                                        <span class="item-price-new"><?php echo number_format($giaHienTai); ?> đ</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mx-4">
                                <a href="actionCart.php?id=<?php echo $value['ID_SanPham'] ?>&action=giam" class="qty-btn text-decoration-none d-flex justify-content-center align-items-center">-</a>
                                <input type="text" class="qty-input" value="<?php echo $value['qty']; ?>" readonly>
                                <a href="actionCart.php?id=<?php echo $value['ID_SanPham'] ?>&action=tang" class="qty-btn text-decoration-none d-flex justify-content-center align-items-center">+</a>
                            </div>

                            <div class="font-weight-bold mx-4 text-dark">
                                <?php echo number_format($money); ?> đ
                            </div>

                            <a href="actionCart.php?id=<?php echo $value['ID_SanPham'] ?>&action=xoa" class="btn-remove" title="Xóa">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    <?php 
                        } 
                    } else {
                    ?>
                        <div class="empty-cart">
                            <i class="fas fa-shopping-basket"></i>
                            <h4>Giỏ hàng đang trống</h4>
                            <p class="text-muted">Hãy quay lại cửa hàng để chọn thêm sản phẩm nhé.</p>
                            <a href="../sanpham/index.php" class="btn btn-outline-success mt-3 rounded-pill px-4">Tiếp tục mua sắm</a>
                        </div>
                    <?php } ?>
                </div>

                <!-- Cột Phải: Tổng tiền & Thanh toán -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4 class="summary-title">Tóm tắt đơn hàng</h4>
                        <div class="summary-row">
                            <span>Số lượng sản phẩm:</span>
                            <span class="font-weight-bold"><?php echo $allAmount; ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($allMoney); ?> đ</span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển:</span>
                            <span class="text-success">Miễn phí</span>
                        </div>
                        <div class="summary-row total-row">
                            <span>Tổng cộng:</span>
                            <span><?php echo number_format($allMoney); ?> đ</span>
                        </div>

                        <?php 
                        // Lưu tổng tiền vào session để dùng ở bước thanh toán (nếu cần)
                        $_SESSION['$allMoney'] = $allMoney;
                        $_SESSION['$allAmount'] = $allAmount;
                        
                        if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): 
                        ?>
                            <button type="submit" class="btn btn-checkout" name="submit">
                                Tiến hành thanh toán <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        <?php endif; ?>
                        
                        <a href="../sanpham/index.php" class="d-block text-center mt-3 text-muted small text-decoration-none">
                            <i class="fas fa-arrow-left mr-1"></i> Tiếp tục mua hàng
                        </a>
                    </div>
                </div>
            </div>
        </form>

    <?php } else { ?>
        <!-- Giao diện khi chưa đăng nhập -->
        <div class="text-center py-5">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/login-3305943-2757111.png" width="300" alt="Login">
            <h4 class="mt-4">Vui lòng đăng nhập để xem giỏ hàng</h4>
            <div class="mt-4">
                <a href="../ThanhVien/login.php" class="btn btn-success rounded-pill px-5 py-2 font-weight-bold">Đăng nhập ngay</a>
                <p class="mt-3">Chưa có tài khoản? <a href="../ThanhVien/register.php" class="text-success font-weight-bold">Đăng ký</a></p>
            </div>
        </div>
    <?php } ?>

  </div>

  <hr class="hr--large" style="margin-top: 50px;">
  <div class="space" style="text-align: center; padding-bottom: 20px;">
    <img style="" src="../image/thanhspace.PNG">
    <p class="site-footer__copyright-content">
      © 2025, Cửa hàng Rau Sạch Online
    </p>
  </div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
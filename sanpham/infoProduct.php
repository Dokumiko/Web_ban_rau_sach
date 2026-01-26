<?php
include("../conection.php");
session_start();
if (isset($_SESSION['ID_ThanhVien'])) {
    $id_cus = $_SESSION['ID_ThanhVien'];
}

// Lấy thông tin sản phẩm
$sql_product = "SELECT * FROM sanpham WHERE ID_SanPham='$_GET[id_product]'";
$query_product = mysqli_query($mysqli, $sql_product);
$row_product = mysqli_fetch_array($query_product);

// [LOGIC GIẢM GIÁ] Tính toán giá trước khi hiển thị
$giaGoc = $row_product['GiaBan'];
$giamGia = isset($row_product['GiamGia']) ? $row_product['GiamGia'] : 0;
$giaMoi = $giaGoc * (1 - $giamGia/100);

// Xác định giá thực tế để bán (gửi vào giỏ hàng)
$giaCart = ($giamGia > 0) ? $giaMoi : $giaGoc;

$sql_comment = "SELECT * FROM binhluan,thanhvien WHERE binhluan.ID_SanPham='$_GET[id_product]' AND binhluan.ID_ThanhVien=thanhvien.ID_ThanhVien ORDER BY ThoiGianBinhLuan DESC";
$query_comment = mysqli_query($mysqli, $sql_comment);
?>

<!DOCTYPE html>
<html style="scroll-behavior: smooth">

<head>
    <meta charset=utf-8>
    <title><?php echo $row_product['TenSanPham']; ?> - Chi tiết sản phẩm</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.js">
    <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../themify-icons/themify-icons.css">
    <!-- FontAwesome cho icon sao đánh giá -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="image/png">
    
    <style>
        body { background-color: #f8f9fa; }
        
        /* Breadcrumb (Đường dẫn) */
        .breadcrumb-custom {
            background: transparent;
            padding: 0;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .breadcrumb-item a { color: #6c757d; text-decoration: none; }
        .breadcrumb-item.active { color: #248A32; font-weight: 600; }

        /* Khung chứa thông tin sản phẩm */
        .product-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
        }

        /* Ảnh sản phẩm */
        .product-gallery {
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #eee;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            position: relative; /* Để đặt badge giảm giá */
        }
        .product-gallery img {
            width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
        }
        
        /* Badge giảm giá trên ảnh lớn */
        .badge-sale-lg {
            position: absolute;
            top: 15px; right: 15px;
            background: linear-gradient(135deg, #ff4b1f, #ff9068);
            color: white; padding: 5px 15px; border-radius: 50px;
            font-weight: 800; font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(255, 75, 31, 0.4);
            z-index: 5;
        }

        /* Thông tin chi tiết bên phải */
        .product-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 10px;
        }
        
        .product-meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }
        .product-meta span { margin-right: 15px; }
        .product-meta i { color: #ffc107; }

        .price-tag {
            font-size: 2rem;
            font-weight: 800;
            color: #d0021b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .price-tag small {
            font-size: 1.2rem;
            color: #999;
            font-weight: normal;
            text-decoration: line-through;
            margin-left: 15px;
        }

        .product-desc {
            font-size: 1rem;
            line-height: 1.6;
            color: #555;
            margin-bottom: 30px;
            border-top: 1px dashed #eee;
            border-bottom: 1px dashed #eee;
            padding: 15px 0;
        }

        /* Form số lượng */
        .quantity-control {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .quantity-control label { font-weight: 600; margin-right: 15px; margin-bottom: 0; }
        .quantity-input {
            width: 80px;
            text-align: center;
            border-radius: 50px;
            border: 1px solid #ced4da;
            padding: 5px 10px;
        }

        /* Nút bấm */
        .btn-action {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 1rem;
            transition: all 0.3s;
            border: none;
        }
        .btn-add-cart {
            background-color: #248A32;
            color: white;
            box-shadow: 0 4px 15px rgba(36, 138, 50, 0.3);
        }
        .btn-add-cart:hover {
            background-color: #1e7229;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(36, 138, 50, 0.4);
        }
        .btn-login-req {
            background-color: #6c757d;
            color: white;
        }

        /* Phần Bình luận */
        .comment-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 30px;
        }
        .section-header {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .comment-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .comment-user {
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        .comment-date {
            font-size: 0.8rem;
            color: #999;
            margin-left: 10px;
            font-weight: normal;
        }
        .comment-content {
            color: #555;
            font-size: 0.95rem;
        }
        
        .comment-form textarea {
            border-radius: 15px;
            padding: 15px;
            resize: none;
            border: 1px solid #e0e0e0;
        }
        .comment-form textarea:focus {
            box-shadow: none;
            border-color: #248A32;
        }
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
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="../sanpham/index.php" style="color:white;">TẤT CẢ SẢN PHẨM</a>
                            </li>
                            <?php if (isset($_SESSION['TenDangNhap'])) { ?>
                            <li class="nav-item">
                                <a class="nav-link" href="../cart" style="color:white;">GIỎ HÀNG</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="../historyOrder.php" style="color:white;">LỊCH SỬ ĐẶT HÀNG</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="../ThanhVien/logout.php" style="color:white;">ĐĂNG XUẤT</a>
                            </li>
                            <li class="nav-item">
                                <a type="button" class="btn btn-secondary"
                                    href="../ThanhVien/profile.php?id=<?php echo $_SESSION['ID_ThanhVien'] ?>" id="btn"
                                    style="color:white;"></span> <?php echo $_SESSION['HoVaTen'] ?></a>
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
    <div class="container mt-4">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="../sanpham/index.php">Sản phẩm</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $row_product['TenSanPham']; ?></li>
            </ol>
        </nav>

        <!-- PRODUCT DETAIL -->
        <div class="product-container">
            <form action="../cart/add.php?id=<?php echo $row_product['ID_SanPham'];?>" method="POST">
                <div class="row">
                    <!-- Ảnh sản phẩm -->
                    <div class="col-md-5 mb-4 mb-md-0">
                        <div class="product-gallery">
                            <!-- [MỚI] Hiện badge giảm giá trên ảnh lớn -->
                            <?php if($giamGia > 0): ?>
                                <div class="badge-sale-lg">-<?php echo $giamGia; ?>%</div>
                            <?php endif; ?>
                            
                            <img src="../image/product/<?php echo $row_product['Img']; ?>" alt="<?php echo $row_product['TenSanPham']; ?>">
                        </div>
                    </div>

                    <!-- Thông tin chi tiết -->
                    <div class="col-md-7">
                        <h1 class="product-title"><?php echo $row_product['TenSanPham']; ?></h1>
                        
                        <div class="product-meta">
                            <span><i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> (4.5/5)</span>
                            <span>|</span>
                            <span>Mã SP: <strong>#<?php echo $row_product['ID_SanPham']; ?></strong></span>
                            <span>|</span>
                            <span class="text-success"><i class="fas fa-check-circle"></i> Còn hàng</span>
                        </div>

                        <!-- [MỚI] Hiển thị giá đã tính toán -->
                        <div class="price-tag">
                            <?php if($giamGia > 0): ?>
                                <span><?php echo number_format($giaMoi); ?> đ</span>
                                <small><?php echo number_format($giaGoc); ?> đ</small>
                            <?php else: ?>
                                <span><?php echo number_format($giaGoc); ?> đ</span>
                            <?php endif; ?>
                        </div>

                        <div class="product-desc">
                            <strong>Mô tả sản phẩm:</strong><br>
                            <?php echo nl2br($row_product['MoTa']); ?>
                            <br><br>
                            <small class="text-muted"><i class="fas fa-shield-alt"></i> Cam kết 100% thực phẩm sạch, nguồn gốc rõ ràng.</small>
                        </div>

                        <!-- Khu vực nút mua hàng -->
                        <?php if (isset($_SESSION['TenDangNhap'])) { ?>
                            <div class="quantity-control">
                                <label for="soluong">Số lượng:</label>
                                <input type="number" id="soluong" name="soluong" class="form-control quantity-input" value="1" min="1" max="100">
                            </div>
                            
                            <!-- Input ẩn để gửi dữ liệu sang Cart -->
                            <input type="hidden" name="sp_ten" value="<?php echo $row_product['TenSanPham']; ?>">
                            
                            <!-- [MỚI] Quan trọng: Gửi giá đã giảm ($giaCart) sang giỏ hàng -->
                            <input type="hidden" name="sp_gia" value="<?php echo $giaCart; ?>">
                            
                            <input type="hidden" name="hinhdaidien" value="<?php echo $row_product['Img']; ?>">

                            <button type="submit" name="submit" class="btn btn-action btn-add-cart">
                                <i class="fas fa-cart-plus mr-2"></i> Thêm vào giỏ hàng
                            </button>
                        <?php } else { ?>
                            <div class="alert alert-warning" role="alert" style="border-radius: 15px;">
                                <i class="fas fa-lock mr-2"></i> Vui lòng <a href="../ThanhVien/login.php" class="font-weight-bold">Đăng nhập</a> để mua sản phẩm này.
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </form>
        </div>

        <!-- COMMENT SECTION -->
        <div class="row">
            <div class="col-12">
                <div class="comment-section">
                    <h3 class="section-header"><i class="fas fa-comments text-success mr-2"></i> Đánh giá & Bình luận</h3>
                    
                    <!-- Danh sách bình luận -->
                    <div class="comment-list mb-4">
                        <?php 
                        if(mysqli_num_rows($query_comment) > 0) {
                            while ($row_comment = mysqli_fetch_array($query_comment)) { 
                        ?>
                            <div class="comment-item">
                                <div class="d-flex align-items-center mb-1">
                                    <div class="comment-user">
                                        <i class="fas fa-user-circle mr-1 text-secondary" style="font-size: 1.2rem;"></i> 
                                        <?php echo $row_comment['HoVaTen']; ?>
                                    </div>
                                    <span class="comment-date"><?php echo date('d/m/Y H:i', strtotime($row_comment['ThoiGianBinhLuan'])); ?></span>
                                </div>
                                <div class="comment-content pl-4">
                                    <?php echo $row_comment['NoiDung']; ?>
                                </div>
                            </div>
                        <?php 
                            }
                        } else {
                            echo '<p class="text-muted text-center py-3">Chưa có bình luận nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>';
                        }
                        ?>
                    </div>

                    <!-- Form bình luận -->
                    <?php if (isset($_SESSION['TenDangNhap'])) { ?>
                        <div class="comment-form mt-4">
                            <form action="actionComment.php?id_product=<?php echo $row_product['ID_SanPham']; ?>" method="POST">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold mb-2">Viết bình luận của bạn:</label>
                                    <textarea class="form-control" name="NoiDung" rows="3" placeholder="Chia sẻ cảm nhận về sản phẩm..."></textarea>
                                </div>
                                <div class="text-right">
                                    <button type="submit" name="comment" class="btn btn-action btn-add-cart px-4 py-2" style="font-size: 0.9rem;">
                                        <i class="fas fa-paper-plane mr-2"></i> Gửi bình luận
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php } else { ?>
                        <div class="text-center py-3 bg-light rounded">
                            Bạn cần <a href="../ThanhVien/login.php">Đăng nhập</a> để gửi bình luận.
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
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
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../conection.php");

// 1. XỬ LÝ TÌM KIẾM
if (isset($_GET['TimKiem'])) {
    $tukhoa = isset($_POST['tukhoa']) ? trim($_POST['tukhoa']) : '';
    if ($tukhoa == '') {
        header("Location: index.php");
        exit(); 
    } else {
        $sql_product = "SELECT * FROM sanpham WHERE TenSanPham LIKE '%" . mysqli_real_escape_string($mysqli, $tukhoa) . "%' ORDER BY ID_SanPham DESC";
        $query_product = mysqli_query($mysqli, $sql_product);
        $title = "Tìm kiếm: " . htmlspecialchars($tukhoa);
    }
} 
// 2. XỬ LÝ LIỆT KÊ THEO DANH MỤC
elseif (isset($_GET['danhmucsanpham'])) {
    $id_danhmuc = $_GET['id'];
    $sql_product = "SELECT * FROM sanpham WHERE ID_DanhMuc='$id_danhmuc' ORDER BY ID_SanPham DESC";
    $query_product = mysqli_query($mysqli, $sql_product);
    
    // Lấy tên danh mục
    $sql_cate = "SELECT * FROM danhmuc WHERE ID_DanhMuc='$id_danhmuc' LIMIT 1";
    $query_cate = mysqli_query($mysqli, $sql_cate);
    $row_cate = mysqli_fetch_array($query_cate);
    
    if($row_cate) {
        $title = $row_cate['TenDanhMuc'];
    } else {
        $title = "Danh mục không tồn tại";
    }
} 
// 3. MẶC ĐỊNH
else {
    $sql_product = "SELECT * FROM sanpham ORDER BY ID_SanPham DESC";
    $query_product = mysqli_query($mysqli, $sql_product);
    $title = "Tất cả sản phẩm";
}

$sql_getList = "SELECT * FROM danhmuc ORDER BY ID_DanhMuc DESC";
$query_getList = mysqli_query($mysqli, $sql_getList);
?>

<!DOCTYPE html>
<html style="scroll-behavior: smooth">
<head>
  <meta charset=utf-8>
  <title><?php echo $title; ?> - Cửa hàng Rau Sạch</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.js">
  <link rel="stylesheet" href="../bootstrap/js/bootstrap.bundle.min.js">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../themify-icons/themify-icons.css">
  <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="image/png">

  <!-- CSS GIAO DIỆN -->
  <style>
    body { background-color: #f8f9fa; }
    
    /* Sidebar */
    .sidebar-category {
        position: fixed; top: 150px; left: 20px; width: 200px; z-index: 100;
        background: white; padding: 15px; border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .sidebar-category h4 {
        color: #248A32; font-weight: 700; border-bottom: 2px solid #eee;
        padding-bottom: 10px; margin-bottom: 15px; font-size: 1.1rem;
    }
    .cat-link {
        display: block; padding: 10px 15px; margin-bottom: 8px;
        background-color: #f8f9fa; color: #333; border-radius: 50px;
        text-decoration: none; transition: all 0.3s; font-weight: 600; text-align: center;
    }
    .cat-link:hover, .cat-link.active {
        background-color: #248A32; color: white; transform: translateX(5px); text-decoration: none;
    }

    /* Section Title */
    .section-title { text-align: center; margin: 40px 0 30px 0; position: relative; }
    .section-title h1 {
        color: #248A32; font-weight: 800; text-transform: uppercase;
        font-size: 2rem; display: inline-block; position: relative; padding-bottom: 10px;
    }
    .section-title h1::after {
        content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
        width: 80px; height: 4px; background-color: #ffc107; border-radius: 2px;
    }

    /* Product Card */
    .product-card {
        border: none; border-radius: 20px; background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow: hidden;
        transition: all 0.3s ease; height: 100%; margin-bottom: 30px; display: block;
        position: relative; /* Để đặt badge absolute */
    }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
    
    .img-wrapper { height: 220px; overflow: hidden; position: relative; }
    .product-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .product-card:hover .product-img { transform: scale(1.1); }

    .card-body {
        padding: 20px; text-align: center; display: flex; flex-direction: column;
        justify-content: space-between; height: 180px;
    }
    .product-name {
        font-size: 1.1rem; font-weight: 700; color: #333; margin-bottom: 10px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 3rem;
    }
    
    /* Price & Badge */
    .badge-sale {
        position: absolute; top: 15px; right: 15px; z-index: 10;
        background: linear-gradient(135deg, #ff4b1f, #ff9068);
        color: white; padding: 5px 10px; border-radius: 50px;
        font-weight: bold; font-size: 0.8rem;
        box-shadow: 0 4px 8px rgba(255, 75, 31, 0.4);
    }
    .price-box { margin-bottom: 15px; }
    .price-old {
        text-decoration: line-through; color: #999; font-size: 0.9rem; margin-right: 8px;
    }
    .price-new { color: #d0021b; font-weight: 800; font-size: 1.2rem; }

    /* Button */
    .btn-custom {
        border-radius: 50px; padding: 8px 0; font-weight: 600;
        text-transform: uppercase; font-size: 0.9rem; width: 100%; transition: all 0.3s;
    }
    .btn-buy { background: #248A32; border: none; color: white; }
    .btn-buy:hover { background: #1e7229; box-shadow: 0 4px 12px rgba(36, 138, 50, 0.4); }
    .btn-view { background: #6c757d; border: none; color: white; }
    .btn-view:hover { background: #545b62; box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4); }

    @media (max-width: 992px) {
        .sidebar-category { position: static; width: 100%; margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .sidebar-category h4 { width: 100%; text-align: center; border: none; }
        .cat-link { display: inline-block; margin: 0; }
    }
  </style>
</head>

<body>
  <!-- HEADER -->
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
                <a class="nav-link active" href="index.php" style="color:white;">TẤT CẢ SẢN PHẨM</a>
              </li>
              <?php if(isset($_SESSION['TenDangNhap'])) { ?>
                <li class="nav-item"><a class="nav-link" href="../cart" style="color:white;">GIỎ HÀNG</a></li>
                <li class="nav-item"><a class="nav-link active" href="../historyOrder.php" style="color:white;">LỊCH SỬ ĐẶT HÀNG</a></li>
                <li class="nav-item"><a class="nav-link" href="../ThanhVien/logout.php" style="color:white;">ĐĂNG XUẤT</a></li>
                <li class="nav-item"><a type="button" class="btn btn-secondary" href="../ThanhVien/profile.php?id=<?php echo $_SESSION['ID_ThanhVien']?>" style="color:white;"> <?php echo $_SESSION['HoVaTen']?></a></li>
              <?php } else {?>
                <li><a type="button" class="btn btn-secondary" href="../ThanhVien/login.php">&nbsp;ĐĂNG NHẬP  </a></li>
              <?php }?>
            </ul>
          </div>
        </div>
        
        <!-- FORM TÌM KIẾM (Đã sửa action) -->
        <?php $base_path = (file_exists("conection.php")) ? "sanpham/" : ""; ?>
        <form action="<?php echo $base_path; ?>actionSanpham.php?TimKiem" class="navbar-form navbar-right" method="POST">
           <div class="input-group">
               <input type="Search" placeholder="Tìm Kiếm..." class="form-control" name="tukhoa" value="<?php echo isset($tukhoa) ? $tukhoa : ''; ?>">
               <div class="input-group-btn">
                    <input type="submit" class="btn btn-secondary" name='tim' value="Tìm" >
               </div>
           </div>
           <input type="hidden" name="TimKiem" value="1"> 
        </form>
      </nav>
    </div>
  </div>

  <div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
        
        <!-- SIDEBAR -->
        <div class="col-lg-2">
            <div class="sidebar-category">
                <h4>Liệt kê theo</h4>
                <?php while ($row_getList = mysqli_fetch_array($query_getList)) { 
                    $activeClass = (isset($_GET['id']) && $_GET['id'] == $row_getList['ID_DanhMuc']) ? 'active' : '';
                ?>
                    <a class="cat-link <?php echo $activeClass; ?>" href="actionSanpham.php?danhmucsanpham&id=<?php echo $row_getList['ID_DanhMuc']?>">
                        <?php echo $row_getList['TenDanhMuc']?>
                    </a>
                <?php } ?>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-lg-8">
            <div class="section-title">
                <h1><?php echo $title; ?></h1>
            </div>

            <!-- DANH SÁCH SẢN PHẨM -->
            <div class="row">
                <?php
                if (mysqli_num_rows($query_product) > 0) {
                    while($row_product = mysqli_fetch_array($query_product)){ 
                        // [LOGIC GIẢM GIÁ]
                        $giaGoc = $row_product['GiaBan'];
                        $giamGia = isset($row_product['GiamGia']) ? $row_product['GiamGia'] : 0;
                        $giaMoi = $giaGoc * (1 - $giamGia/100);
                ?>
                    <div class="col-md-3 col-sm-6">
                        <form class="product-card" action="infoProduct.php?id_product=<?php echo $row_product['ID_SanPham'];?>" method="POST">
                            
                            <!-- Nhãn giảm giá -->
                            <?php if($giamGia > 0): ?>
                                <div class="badge-sale">-<?php echo $giamGia; ?>%</div>
                            <?php endif; ?>

                            <div class="img-wrapper">
                                <img src="../image/product/<?php echo $row_product['Img'];?>" class="product-img" />
                            </div>
                            <div class="card-body">
                                <h2 class="product-name"><?php echo $row_product['TenSanPham'];?></h2>
                                
                                <div class="price-box">
                                    <?php if($giamGia > 0): ?>
                                        <span class="price-old"><?php echo number_format($giaGoc); ?> đ</span>
                                        <span class="price-new"><?php echo number_format($giaMoi); ?> đ</span>
                                    <?php else: ?>
                                        <span class="price-new"><?php echo number_format($giaGoc); ?> đ</span>
                                    <?php endif; ?>
                                </div>

                                <?php if(isset($_SESSION['TenDangNhap'])) { ?>
                                    <input type="submit" class="btn btn-custom btn-buy" name='submit' value="Mua Ngay">  
                                <?php }else{ ?>
                                    <input type="submit" class="btn btn-custom btn-view" name='submit' value="Xem Chi Tiết">
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center text-muted py-5"><h5>Không tìm thấy sản phẩm nào phù hợp.</h5></div>';
                }
                ?>
            </div>
        </div> 

        <!-- QUẢNG CÁO -->
        <div class="col-lg-2 d-none d-lg-block">
            <div class="position-sticky" style="top: 150px;">
                <a href="#">
                    <img src="../image/quangcaoo/thanh2.png" width="100%" style="border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                </a>
            </div>
        </div>

    </div>
  </div>

  <hr class="hr--large" style="margin-top: 50px;">
  <div class = "space" style="text-align: center; padding-bottom: 20px;">
    <img style= "" src="../image/thanhspace.PNG">
    <p class="site-footer__copyright-content">
      © 2025, Cửa hàng Rau Sạch Online
    </p>
  </div>      

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
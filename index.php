<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 
include("conection.php");

// 1. CẤU HÌNH PHÂN TRANG
$results_per_page = 8; // Số sản phẩm hiển thị trên 1 trang

// 2. XÁC ĐỊNH TRANG HIỆN TẠI
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = (int)$_GET['page'];
} else {
    $page = 1; // Mặc định là trang 1
}

// 3. TÍNH TOÁN VỊ TRÍ BẮT ĐẦU (OFFSET)
$start_from = ($page - 1) * $results_per_page;

// 4. LẤY TỔNG SỐ SẢN PHẨM ĐỂ TÍNH TỔNG SỐ TRANG
$sql_count = "SELECT COUNT(ID_SanPham) AS total FROM sanpham";
$result_count = mysqli_query($mysqli, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $results_per_page);

// 5. TRUY VẤN LẤY SẢN PHẨM CHO TRANG HIỆN TẠI
$sql_product = "SELECT * FROM sanpham ORDER BY GiamGia DESC, ID_SanPham DESC LIMIT $start_from, $results_per_page";
$query_product = mysqli_query($mysqli, $sql_product);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset=utf-8>
  <title>Cửa hàng Rau Sạch - Trang chủ</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
  <style>
    /* --- CSS NÂNG CẤP GIAO DIỆN (MODERN UI) --- */
    
    /* 1. Card sản phẩm: Bo tròn, đổ bóng, bỏ viền cứng */
    .card { 
        border: none; 
        border-radius: 20px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
        overflow: hidden; 
        transition: all 0.3s ease; 
        height: 100%;
    }

    /* 2. Hiệu ứng khi di chuột vào sản phẩm */
    .card:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 15px 30px rgba(0,0,0,0.15); 
    }

    /* 3. Ảnh sản phẩm: Zoom nhẹ khi hover */
    .card-img-wrapper {
        overflow: hidden; 
        height: 200px;
    }
    .card-img-top { 
        height: 100%; 
        width: 100%; 
        object-fit: cover; 
        transition: transform 0.5s ease; 
    }
    .card:hover .card-img-top {
        transform: scale(1.1); 
    }

    /* 4. Nhãn giảm giá: Hình con nhộng, gradient */
    .badge-sale { 
        position: absolute; 
        top: 15px; 
        right: 15px; 
        background: linear-gradient(135deg, #ff4b1f, #ff9068); /* Màu gradient cam đỏ */
        color: white; 
        padding: 5px 12px; 
        border-radius: 50px; 
        font-weight: bold; 
        font-size: 0.85rem;
        box-shadow: 0 4px 8px rgba(255, 75, 31, 0.4);
        z-index: 10;
    }

    /* 5. Typography & Spacing */
    .card-body { 
        padding: 1.5rem;
        display: flex; 
        flex-direction: column; 
        justify-content: space-between; 
    }
    .card-title {
        font-weight: 600;
        color: #333;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    /* 6. Giá tiền */
    .price-box {
        margin: 10px 0 15px 0;
    }
    .price-old { 
        text-decoration: line-through; 
        color: #aaa; 
        font-size: 0.9rem; 
        margin-right: 5px;
    }
    .price-new { 
        color: #28a745; 
        font-weight: 800; 
        font-size: 1.25rem; 
    }

    /* 7. Nút bấm: Bo tròn (Pill style) */
    .btn-custom {
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        width: 100%;
    }
    .btn-buy {
        background-color: #248A32;
        border-color: #248A32;
        color: white;
    }
    .btn-buy:hover {
        background-color: #1e7229;
        border-color: #1e7229;
        box-shadow: 0 4px 10px rgba(36, 138, 50, 0.4);
    }
    .btn-view {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }
    .btn-view:hover {
        background-color: #5a6268;
        border-color: #545b62;
        box-shadow: 0 4px 10px rgba(108, 117, 125, 0.4);
    }

    /* 8. Thanh phân trang */
    .pagination { justify-content: center; margin-top: 40px; }
    .page-item .page-link {
        border: none;
        margin: 0 5px;
        border-radius: 50%; 
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #248A32;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .page-item.active .page-link { 
        background-color: #248A32; 
        color: white; 
        box-shadow: 0 4px 8px rgba(36, 138, 50, 0.3);
    }
    .page-item.disabled .page-link {
        background-color: #f8f9fa;
        color: #ccc;
        box-shadow: none;
    }
    .page-link:hover { 
        background-color: #e9f5eb; 
        text-decoration: none; 
        transform: translateY(-2px);
    }
  </style>
</head>

<body>
  <?php include("menu.php"); ?>

  <!-- Banner Quảng cáo -->
  <div class="container mt-4">
    <div id="slides" class="carousel slide rounded-lg overflow-hidden shadow-sm" data-ride="carousel" style="border-radius: 20px;">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img class="d-block w-100" src="image/quangcaoo/bia2.png" alt="Rau sạch">
        </div>
        <div class="carousel-item">
          <img class="d-block w-100" src="image/quangcaoo/bia4.png" alt="Khuyến mãi">
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5 mb-4">
    <img style="width: 638px; max-width: 100%; height: auto" src="image/hotdealtrongthang.png">
  </div>

  <div class="container pb-5">
    <!-- HIỂN THỊ DANH SÁCH SẢN PHẨM -->
    <div class="row">
    <?php
    if (mysqli_num_rows($query_product) > 0) {
        while ($row_product = mysqli_fetch_array($query_product)) {
          // Logic tính giá khuyến mãi
          $giaGoc = $row_product['GiaBan'];
          $giamGia = isset($row_product['GiamGia']) ? $row_product['GiamGia'] : 0; // Kiểm tra nếu cột GiamGia tồn tại
          $giaMoi = $giaGoc * (1 - $giamGia/100);
        ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100">
                <!-- Hiển thị nhãn Sale nếu có -->
                <?php if($giamGia > 0): ?>
                    <div class="badge-sale">-<?php echo $giamGia; ?>%</div>
                <?php endif; ?>

                <!-- Wrapper ảnh để xử lý zoom -->
                <div class="card-img-wrapper">
                    <img src="image/product/<?php echo $row_product['Img']; ?>" class="card-img-top" alt="<?php echo $row_product['TenSanPham']; ?>">
                </div>
                
                <div class="card-body text-center">
                  <h5 class="card-title text-truncate" title="<?php echo $row_product['TenSanPham']; ?>">
                      <?php echo $row_product['TenSanPham']; ?>
                  </h5>
                  
                  <div class="price-box">
                    <?php if($giamGia > 0): ?>
                        <span class="price-old"><?php echo number_format($giaGoc); ?> đ</span>
                        <br>
                        <span class="price-new"><?php echo number_format($giaMoi); ?> đ</span>
                    <?php else: ?>
                        <span class="price-new"><?php echo number_format($giaGoc); ?> đ</span>
                    <?php endif; ?>
                  </div>

                  <form action="sanpham/infoProduct.php?id_product=<?php echo $row_product['ID_SanPham']; ?>" method="POST" class="mt-auto w-100">
                     <?php if (isset($_SESSION['TenDangNhap'])): ?>
                        <input type="submit" class="btn btn-custom btn-buy" name='submit' value="Mua Ngay">
                     <?php else: ?>
                        <input type="submit" class="btn btn-custom btn-view" name='submit' value="Xem Chi Tiết">
                     <?php endif; ?>
                  </form>
                </div>
            </div>
          </div>
        <?php 
        } 
    } else {
        echo '<div class="col-12 text-center text-muted py-5"><h5>Không có sản phẩm nào.</h5></div>';
    }
    ?>
    </div>

    <!-- THANH PHÂN TRANG (PAGINATION) -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation">
      <ul class="pagination">
        
        <!-- Nút Previous -->
        <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
          <a class="page-link" href="<?php if($page > 1) echo "index.php?page=" . ($page - 1); else echo "#"; ?>" aria-label="Previous">
            <span aria-hidden="true"><i class="ti-angle-left"></i></span>
          </a>
        </li>

        <!-- Các số trang -->
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                <a class="page-link" href="index.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>

        <!-- Nút Next -->
        <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
          <a class="page-link" href="<?php if($page < $total_pages) echo "index.php?page=" . ($page + 1); else echo "#"; ?>" aria-label="Next">
            <span aria-hidden="true"><i class="ti-angle-right"></i></span>
          </a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>

  </div>

  <hr class="hr--large">
  <div class="text-center py-3 text-muted small">
    <p>© 2025, Cửa hàng Rau Sạch Online</p>
  </div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
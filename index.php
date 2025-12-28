<?php
include("conection.php");
// Lấy sản phẩm: Ưu tiên mức giảm giá cao nhất lên đầu, sau đó đến sản phẩm mới nhất
$sql_product = "SELECT * FROM sanpham ORDER BY GiamGia DESC, ID_SanPham DESC LIMIT 8";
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
    /* Thêm CSS cho phần giảm giá */
    .price-old { text-decoration: line-through; color: #999; font-size: 14px; }
    .price-new { color: #d0021b; font-weight: bold; font-size: 18px; }
    .badge-sale { position: absolute; top: 10px; right: 10px; background: red; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; }
    .card { position: relative; height: 100%; }
    .card-body { display: flex; flex-direction: column; justify-content: space-between; }
  </style>
</head>

<body>
  <?php include("menu.php"); ?>

  <!-- Banner Quảng cáo -->
  <div class="container mt-4">
    <div id="slides" class="carousel slide" data-ride="carousel">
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

  <div class="text-center mt-4">
    <img style="width: 638px; height: auto" src="image/hotdealtrongthang.png">
  </div>

  <div class="container mt-4">
    <div class="row">
    <?php
    while ($row_product = mysqli_fetch_array($query_product)) {
      // Logic tính giá khuyến mãi
      $giaGoc = $row_product['GiaBan'];
      $giamGia = $row_product['GiamGia'];
      $giaMoi = $giaGoc * (1 - $giamGia/100);
    ?>
      <div class="col-md-3 mb-4">
        <div class="card">
            <!-- Hiển thị nhãn Sale nếu có -->
            <?php if($giamGia > 0): ?>
                <div class="badge-sale">-<?php echo $giamGia; ?>%</div>
            <?php endif; ?>

            <img src="image/product/<?php echo $row_product['Img']; ?>" class="card-img-top" alt="<?php echo $row_product['TenSanPham']; ?>" style="height: 200px; object-fit: cover;">
            
            <div class="card-body text-center">
              <h5 class="card-title"><?php echo $row_product['TenSanPham']; ?></h5>
              
              <div class="price-box">
                <?php if($giamGia > 0): ?>
                    <span class="price-old"><?php echo number_format($giaGoc); ?> đ</span>
                    <br>
                    <span class="price-new"><?php echo number_format($giaMoi); ?> đ</span>
                <?php else: ?>
                    <span class="price-new"><?php echo number_format($giaGoc); ?> đ</span>
                <?php endif; ?>
              </div>

              <form action="sanpham/infoProduct.php?id_product=<?php echo $row_product['ID_SanPham']; ?>" method="POST" class="mt-2">
                 <?php if (isset($_SESSION['TenDangNhap'])): ?>
                    <input type="submit" class="btn btn-info btn-block" name='submit' value="Mua Ngay">
                 <?php else: ?>
                    <input type="submit" class="btn btn-secondary btn-block" name='submit' value="Xem Chi Tiết">
                 <?php endif; ?>
              </form>
            </div>
        </div>
      </div>
    <?php } ?>
    </div>
  </div>

  <hr class="hr--large">
  <div class="text-center py-3">
    <p>© 2025, Cửa hàng Rau Sạch Online</p>
  </div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
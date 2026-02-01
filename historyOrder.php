<?php
include("conection.php");
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['ID_ThanhVien'])) {
    header("Location: ThanhVien/login.php");
    exit();
}

$ID_ThanhVien = $_SESSION['ID_ThanhVien'];

// --- CẤU HÌNH PHÂN TRANG ---
$limit = 10; // Số đơn hàng mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 1. Đếm tổng số đơn hàng
$sql_count = "SELECT COUNT(*) as total FROM hoadon WHERE ID_ThanhVien='$ID_ThanhVien' AND HinhThucThanhToan != 'Chưa chọn'";
$query_count = mysqli_query($mysqli, $sql_count);
$row_count = mysqli_fetch_assoc($query_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

// 2. Lấy danh sách đơn hàng (Sắp xếp mới nhất lên đầu)
$sql_getOrder = "SELECT * FROM hoadon WHERE ID_ThanhVien='$ID_ThanhVien' AND HinhThucThanhToan != 'Chưa chọn' ORDER BY ID_HoaDon DESC LIMIT $offset, $limit";
$query_getOrder = mysqli_query($mysqli, $sql_getOrder);
?>

<!DOCTYPE html>
<html style="scroll-behavior: smooth">

<head>
  <meta charset=utf-8>
  <title>Lịch sử đặt hàng</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="bootstrap/js/bootstrap.bundle.js">
  <link rel="stylesheet" href="bootstrap/js/bootstrap.bundle.min.js">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="themify-icons/themify-icons.css">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="shortcut icon" href="https://img.icons8.com/cotton/2x/laptop--v3.png" type="image/png">

  <style>
    body { background-color: #f8f9fa; }
    
    /* Giao diện Bảng */
    .history-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    /* --- [MỚI] CSS CỐ ĐỊNH CỘT BẢNG --- */
    .table-custom {
        table-layout: fixed; 
        width: 100%;
    }

    .table-custom th {
        background-color: #248A32;
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
        vertical-align: middle;
    }
    
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        color: #555;
        word-wrap: break-word; /* Tự xuống dòng nếu chữ quá dài */
    }
    .table-custom tr:hover { background-color: #f9fdf9; }
    
    /* Badge trạng thái */
    .badge-status {
        padding: 8px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        min-width: 100px; /* Cố định chiều rộng tối thiểu cho badge để đều nhau */
        text-align: center;
    }
    .status-new { background-color: #ffeeba; color: #856404; }
    .status-confirmed { background-color: #bee5eb; color: #0c5460; }
    .status-shipping { background-color: #ccfff3; color: #007185; }
    .status-completed { background-color: #d4edda; color: #155724; }
    .status-cancelled { background-color: #f8d7da; color: #721c24; }
    .status-returned { background-color: #e2e3e5; color: #383d41; }

    .order-id { font-weight: 700; color: #248A32; }
    .total-price { font-weight: 700; color: #d0021b; }
    
    /* Phân trang */
    .pagination { justify-content: center; margin-top: 20px; }
    .page-item.active .page-link { background-color: #248A32; border-color: #248A32; }
    .page-link { color: #248A32; }
    .page-link:hover { color: #1e7229; }
    
    .empty-state { text-align: center; padding: 50px; color: #999; }
    .empty-state i { font-size: 4rem; margin-bottom: 20px; color: #e0e0e0; }
  </style>
</head>

<body> 
  <!-- MENU -->
  <div class="sticky-top">
    <div class="menu sticky-top">
      <nav class="navbar navbar-expand-lg header-custom" style="background-color: #4fc53bff;">
        <div class="container-fluid font-header-custom">
          <a class="navbar-branch" href="index.php">
            <img src="image/logo/logochinh.png" height="80">
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" href="sanpham/index.php" style="color:white;">TẤT CẢ SẢN PHẨM</a>
              </li>
              <?php if(isset($_SESSION['TenDangNhap'])) { ?>
                <li class="nav-item">
                    <a class="nav-link" href="cart" style="color:white;">GIỎ HÀNG</a>
                </li>
                <li class="nav-item" >
                    <a class="nav-link active" href="historyOrder.php" style="color:white; font-weight:bold;">LỊCH SỬ ĐẶT HÀNG</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="ThanhVien/logout.php" style="color:white;">ĐĂNG XUẤT</a>
                </li>
                <li class="nav-item">
                  <a type="button" class="btn btn-secondary" href="ThanhVien/profile.php?id=<?php echo $_SESSION['ID_ThanhVien']?>" style="color:white;"> <?php echo $_SESSION['HoVaTen']?></a>
                </li>
              <?php } else {?>
                <li><a type="button" class="btn btn-secondary" href="ThanhVien/login.php">&nbsp;ĐĂNG NHẬP </a></li>
              <?php }?>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="container mt-5 mb-5">
    <h2 class="mb-4 font-weight-bold text-dark"><i class="fas fa-history mr-2 text-success"></i> Lịch sử đặt hàng</h2>

    <div class="history-card">
        <?php if(mysqli_num_rows($query_getOrder) > 0) { ?>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <!-- [MỚI] Quy định cứng độ rộng cho từng cột -->
                        <th style="width: 10%;">Mã đơn</th>
                        <th style="width: 15%;">Thời gian</th>
                        <th style="width: 15%;">Tổng tiền</th>
                        <th style="width: 30%;">Địa chỉ nhận</th> <!-- Dành nhiều chỗ nhất -->
                        <th style="width: 15%;">Thanh toán</th>
                        <th style="width: 15%;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query_getOrder)){ 
                        // Xử lý trạng thái hiển thị
                        $statusClass = '';
                        $statusText = '';
                        switch($row['TrangThaiDonHang']) {
                            case 0: $statusClass = 'status-new'; $statusText = 'Mới đặt'; break;
                            case 1: $statusClass = 'status-confirmed'; $statusText = 'Đã xác nhận'; break;
                            case 2: $statusClass = 'status-shipping'; $statusText = 'Đang giao'; break;
                            case 3: $statusClass = 'status-completed'; $statusText = 'Giao thành công'; break;
                            case 4: $statusClass = 'status-cancelled'; $statusText = 'Đã hủy'; break;
                            case 5: $statusClass = 'status-returned'; $statusText = 'Hoàn trả'; break;
                            default: $statusClass = 'status-returned'; $statusText = 'Không xác định';
                        }
                    ?>
                    <tr>
                        <td class="order-id">#<?php echo $row['ID_HoaDon']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['ThoiGianLap'])); ?></td>
                        <td class="total-price"><?php echo number_format($row['GiaTien']); ?> đ</td>
                        <td><?php echo $row['DiaChi']; ?></td>
                        <td>
                            <?php echo $row['HinhThucThanhToan']; ?>
                            <?php if($row['TrangThaiThanhToan'] == 1): ?>
                                <i class="fas fa-check-circle text-success ml-1" title="Đã thanh toán"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-status <?php echo $statusClass; ?>">
                                <?php echo $statusText; ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } else { ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h4>Bạn chưa có đơn hàng nào</h4>
                <a href="sanpham/index.php" class="btn btn-success mt-3 rounded-pill px-4">Mua sắm ngay</a>
            </div>
        <?php } ?>
    </div>

    <!-- THANH PHÂN TRANG -->
    <?php if($total_pages > 1): ?>
    <nav>
        <ul class="pagination">
            <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="<?php if($page > 1) echo "?page=".($page-1); else echo "#"; ?>">Trước</a>
            </li>
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="<?php if($page < $total_pages) echo "?page=".($page+1); else echo "#"; ?>">Sau</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

  </div>

  <hr class="hr--large" style="margin-top: 50px;">
  <div class="space" style="text-align: center; padding-bottom: 20px;">
    <img style="" src="image/thanhspace.PNG">
    <p class="site-footer__copyright-content">
      © 2025, Cửa hàng Rau Sạch Online
    </p>
  </div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>


</body>
</html>
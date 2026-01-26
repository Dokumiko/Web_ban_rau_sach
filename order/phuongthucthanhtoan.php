<?php
include("../conection.php");
if (file_exists("../pusher_helper.php")) {
    include("../pusher_helper.php"); 
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();

// --- CẤU HÌNH TÀI KHOẢN NGÂN HÀNG (SỬA LẠI CHO ĐÚNG THÔNG TIN CỦA BẠN) ---
define('MY_BANK_ID', 'MB'); 
define('MY_ACCOUNT_NO', '012345678'); 
define('MY_ACCOUNT_NAME', 'DANG THE VINH'); 
// --------------------------------------------------------------------------

$ID_ThanhVien = isset($_GET['id']) ? $_GET['id'] : '';

// 1. Lấy đơn hàng vừa tạo mới nhất của khách hàng này
$sql_getOrder = "SELECT * FROM hoadon WHERE ID_ThanhVien='$ID_ThanhVien' ORDER BY ID_HoaDon DESC LIMIT 1";
$query_getOrder = mysqli_query($mysqli, $sql_getOrder);
$row_getOrder = mysqli_fetch_array($query_getOrder);

// 2. Lấy thông tin khách hàng để hiển thị
$sql_getCus = "SELECT * FROM thanhvien WHERE ID_ThanhVien='$ID_ThanhVien'";
$query_getCus = mysqli_query($mysqli, $sql_getCus);
$row_getCus = mysqli_fetch_array($query_getCus);

$showQR = false; // Biến cờ: Mặc định chưa hiện QR

// 3. XỬ LÝ KHI BẤM NÚT "XÁC NHẬN & THANH TOÁN"
if (isset($_POST['dathang'])) {
    $hinh_thuc = $_POST['selectPay'];
    $id_hoadon = $row_getOrder['ID_HoaDon'];
    
    // Cập nhật hình thức thanh toán vào Database
    $sql_update = "UPDATE hoadon SET HinhThucThanhToan = '$hinh_thuc' WHERE ID_HoaDon = '$id_hoadon'";
    mysqli_query($mysqli, $sql_update);

    // --- GỬI TÍN HIỆU ĐẦY ĐỦ THÔNG TIN SANG ADMIN ---

    if (function_exists('push_to_pusher')) {
        $data_push = array(
            'message' => 'Có đơn hàng mới!',
            'id_don' => $id_hoadon,
            'id_khach' => $ID_ThanhVien,                
            'khach_hang' => $row_getCus['HoVaTen'],     
            'sdt' => $row_getOrder['SoDienThoai'],      
            'diachi' => $row_getOrder['DiaChi'],        
            'tong_tien' => number_format($row_getOrder['GiaTien']) . ' đ', 
            'thoi_gian' => date('Y-m-d H:i:s')          
        );
        
        // Gửi tín hiệu đi
        push_to_pusher($data_push);
    }
    // -------------------------------------------------------------------------

    // Xóa giỏ hàng sau khi đã chốt phương thức thanh toán
    if(isset($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }

    if ($hinh_thuc == "Chuyển khoản") {
        // Nếu chọn Chuyển khoản -> Bật cờ hiện QR lên
        $showQR = true;
        
        // Tạo link VietQR Dynamic (Tự động điền số tiền và nội dung)
        $amount = $row_getOrder['GiaTien'];
        $content = "Thanh toan don " . $id_hoadon;
        
        // Gọi API VietQR (Dịch vụ miễn phí tạo mã QR chuẩn Napas)
        $qr_url = "https://img.vietqr.io/image/" . MY_BANK_ID . "-" . MY_ACCOUNT_NO . "-compact.png?amount=" . $amount . "&addInfo=" . $content . "&accountName=" . urlencode(MY_ACCOUNT_NAME);
    } else {
        // Nếu chọn Tiền mặt -> Thông báo thành công và về trang chủ
        echo "<script>alert('Đặt hàng thành công! Chúng tôi sẽ liên hệ giao hàng sớm nhất.'); window.location.href='../index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset=utf-8>
    <title>Thanh toán đơn hàng</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        /* CSS trang trí cho khung QR */
        .qr-box {
            border: 2px solid #28a745; /* Viền xanh lá */
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            background: #f9fff9;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .qr-img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .info-row { margin-bottom: 8px; text-align: left; font-size: 16px; border-bottom: 1px dashed #eee; padding-bottom: 5px;}
    </style>
</head>

<body>
    <div class="container mt-3">
        <a href="../index.php" class="btn btn-outline-secondary"> < Quay lại trang chủ</a>
    </div>

    <main role="main">
        <div class="container mt-4">
            
            <!-- TRƯỜNG HỢP 1: HIỆN MÃ QR (SAU KHI KHÁCH CHỌN CHUYỂN KHOẢN VÀ BẤM XÁC NHẬN) -->
            <?php if ($showQR): ?>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="qr-box">
                        <h3 class="text-success font-weight-bold">Quét mã để thanh toán</h3>
                        <p class="text-muted">Mở App Ngân hàng hoặc MoMo/ZaloPay để quét</p>
                        
                        <!-- ẢNH QR ĐỘNG TỪ API -->
                        <img src="<?php echo $qr_url; ?>" class="qr-img" alt="Mã QR thanh toán">
                        
                        <div class="alert alert-light border text-left bg-white">
                            <div class="info-row"><strong>Ngân hàng:</strong> <?php echo MY_BANK_ID; ?></div>
                            <div class="info-row"><strong>Chủ TK:</strong> <?php echo MY_ACCOUNT_NAME; ?></div>
                            <div class="info-row"><strong>Số TK:</strong> <span style="font-size:18px; color:#333;"><?php echo MY_ACCOUNT_NO; ?></span></div>
                            <div class="info-row"><strong>Số tiền:</strong> <span class="text-danger font-weight-bold" style="font-size: 20px;"><?php echo number_format($row_getOrder['GiaTien']); ?> đ</span></div>
                            <div class="info-row"><strong>Nội dung:</strong> Thanh toan don <?php echo $row_getOrder['ID_HoaDon']; ?></div>
                        </div>

                        <div class="mt-4">
                            <p class="small text-muted">Hệ thống sẽ tự động đối soát sau khi bạn chuyển khoản.</p>
                            <a href="../index.php" class="btn btn-success btn-block btn-lg">Hoàn tất</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TRƯỜNG HỢP 2: FORM CHỌN PHƯƠNG THỨC (HIỆN RA ĐẦU TIÊN) -->
            <?php else: ?>
            <form method="post" action="">
                <div class="py-4 text-center">
                    <h2>Xác nhận đơn hàng #<?php echo $row_getOrder['ID_HoaDon']; ?></h2>
                    <p class="lead">Vui lòng chọn hình thức thanh toán để hoàn tất.</p>
                </div>

                <div class="row">
                    <!-- Cột phải: Thông tin tiền -->
                    <div class="col-md-5 order-md-2 mb-4">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Tổng thanh toán</span>
                        </h4>
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between lh-condensed">
                                <div>
                                    <h6 class="my-0">Giá trị đơn hàng</h6>
                                    <small class="text-muted">Đã bao gồm thuế</small>
                                </div>
                                <span class="text-muted"><?php echo number_format($row_getOrder['GiaTien']); ?> đ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Thành tiền (VNĐ)</span>
                                <strong class="text-danger" style="font-size: 20px;"><?php echo number_format($row_getOrder['GiaTien']); ?> đ</strong>
                            </li>
                        </ul>
                    </div>

                    <!-- Cột trái: Chọn thanh toán -->
                    <div class="col-md-7 order-md-1">
                        <h4 class="mb-3">Thông tin người nhận</h4>
                        <div class="card p-3 mb-4 bg-light">
                             <p class="mb-1"><strong>Họ tên:</strong> <?php echo $row_getCus['HoVaTen']; ?></p>
                             <p class="mb-1"><strong>Địa chỉ:</strong> <?php echo $row_getOrder['DiaChi']; ?></p>
                             <p class="mb-0"><strong>Số điện thoại:</strong> <?php echo $row_getOrder['SoDienThoai']; ?></p>
                        </div>

                        <h4 class="mb-3">Hình thức thanh toán</h4>
                        <div class="d-block my-3">
                            <!-- Lựa chọn 1: Tiền mặt -->
                            <div class="custom-control custom-radio mb-3">
                                <input id="tienmat" name="selectPay" type="radio" class="custom-control-input" value="Tiền mặt" checked>
                                <label class="custom-control-label font-weight-bold" for="tienmat">Thanh toán tiền mặt (COD)</label>
                                <div class="text-muted small ml-4">Thanh toán trực tiếp cho shipper khi nhận hàng.</div>
                            </div>
                            
                            <!-- Lựa chọn 2: Chuyển khoản -->
                            <div class="custom-control custom-radio">
                                <input id="chuyenkhoan" name="selectPay" type="radio" class="custom-control-input" value="Chuyển khoản">
                                <label class="custom-control-label font-weight-bold" for="chuyenkhoan">Chuyển khoản Ngân hàng (Quét mã QR)</label>
                                <div class="text-muted small ml-4">Hỗ trợ quét mã QR tự động điền thông tin (VietQR). Nhanh chóng & Chính xác.</div>
                            </div>
                        </div>
                        
                        <hr class="mb-4">
                        <button class="btn btn-primary btn-lg btn-block" type="submit" name="dathang">Xác nhận & Thanh toán</button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </main>
</body>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</html>
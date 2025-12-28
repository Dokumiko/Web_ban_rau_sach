<?php 
    include("../../conection.php"); 
    
    // Kiểm tra xem có ID và Action không
    if (isset($_GET['id']) && isset($_GET['action'])) {
        $id = $_GET['id'];
        $action = $_GET['action'];
        $sql = "";

        switch ($action) {
            case 'confirm':
                // Duyệt đơn: Chuyển trạng thái từ 0 -> 1
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 1 WHERE ID_HoaDon = '$id'";
                break;
            
            case 'delivery':
                // Giao cho shipper: Chuyển trạng thái từ 1 -> 2
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 2 WHERE ID_HoaDon = '$id'";
                break;

            case 'complete':
                // Hoàn thành: Chuyển trạng thái -> 3 VÀ Xác nhận đã thanh toán -> 1
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 3, TrangThaiThanhToan = 1 WHERE ID_HoaDon = '$id'";
                break;

            case 'cancel':
                // Hủy đơn: Chuyển trạng thái -> 4
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 4 WHERE ID_HoaDon = '$id'";
                break;
            
            case 'return':
                 // Trả hàng: Chuyển trạng thái -> 5
                 $sql = "UPDATE hoadon SET TrangThaiDonHang = 5 WHERE ID_HoaDon = '$id'";
                 break;

            case 'paid':
                // Chỉ xác nhận đã nhận tiền (Dùng cho đơn chuyển khoản)
                $sql = "UPDATE hoadon SET TrangThaiThanhToan = 1 WHERE ID_HoaDon = '$id'";
                break;
        }

        if ($sql != "") {
            mysqli_query($mysqli, $sql);
        }
        
        // Quay lại trang danh sách đơn hàng
        header('location:../index.php?view=list-order');
    }
?>
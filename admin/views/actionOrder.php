<?php 
    include("../../conection.php"); 
    
    // =================================================================================
    // 1. XỬ LÝ KHI SUBMIT TỪ MODAL (GIAO HÀNG CÓ THÔNG TIN SHIPPER) - PHƯƠNG THỨC POST
    // =================================================================================
    if (isset($_POST['action']) && $_POST['action'] == 'delivery_update') {
        $id = isset($_POST['id_hoadon']) ? $_POST['id_hoadon'] : '';
        $ten_shipper = $_POST['shipper_name'];
        $sdt_shipper = $_POST['shipper_phone'];

        // Kiểm tra ID
        if (empty($id)) {
            if (isset($_POST['ajax']) && $_POST['ajax'] == 1) {
                echo json_encode(['status' => 'error', 'message' => 'ID đơn hàng bị rỗng']);
                exit();
            }
            echo "Lỗi: ID đơn hàng bị rỗng."; exit();
        }

        $sql = "UPDATE hoadon SET TrangThaiDonHang = 2, TenShipper = '$ten_shipper', SDTShipper = '$sdt_shipper' WHERE ID_HoaDon = '$id'";
        mysqli_query($mysqli, $sql);
        
        // --- XỬ LÝ AJAX CHO FORM ---
        if (isset($_POST['ajax']) && $_POST['ajax'] == 1) {
             header('Content-Type: application/json');
             // Trả về thông tin shipper để JS cập nhật giao diện ngay lập tức
             echo json_encode([
                 'status' => 'success', 
                 'action' => 'delivery_update',
                 'id' => $id,
                 'ten_shipper' => $ten_shipper,
                 'sdt_shipper' => $sdt_shipper
             ]);
             exit();
        }

        // Quay lại trang danh sách (Fallback nếu không dùng JS)
        header('location:../index.php?view=list-order');
        exit();
    }

    // =================================================================================
    // 2. XỬ LÝ CÁC NÚT BẤM (DUYỆT, HỦY, HOÀN THÀNH, TRẢ HÀNG, THANH TOÁN) - GET
    // =================================================================================
    if (isset($_GET['id']) && isset($_GET['action'])) {
        $id = $_GET['id'];
        $action = $_GET['action'];
        
        // Kiểm tra cờ AJAX
        $is_ajax = isset($_GET['ajax']) && $_GET['ajax'] == 1;
        
        $sql = "";

        switch ($action) {
            case 'confirm': // Duyệt đơn
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 1 WHERE ID_HoaDon = '$id'";
                break;
            
            case 'delivery': // Giao hàng (Dự phòng)
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 2 WHERE ID_HoaDon = '$id'";
                break;

            case 'complete': // Hoàn thành
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 3, TrangThaiThanhToan = 1 WHERE ID_HoaDon = '$id'";
                break;

            case 'cancel': // Hủy
                $sql = "UPDATE hoadon SET TrangThaiDonHang = 4 WHERE ID_HoaDon = '$id'";
                break;
            
            case 'return': // Trả hàng
                 $sql = "UPDATE hoadon SET TrangThaiDonHang = 5 WHERE ID_HoaDon = '$id'";
                 break;

            case 'paid': // Xác nhận tiền
                $sql = "UPDATE hoadon SET TrangThaiThanhToan = 1 WHERE ID_HoaDon = '$id'";
                break;
        }

        if ($sql != "") {
            if (!mysqli_query($mysqli, $sql)) {
                if ($is_ajax) {
                    echo json_encode(['status' => 'error', 'message' => mysqli_error($mysqli)]);
                    exit();
                } else {
                    echo "Lỗi SQL: " . mysqli_error($mysqli);
                    exit();
                }
            }
        }
        
        if ($is_ajax) {
            // Trả về JSON success cho tất cả các hành động GET
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'action' => $action, 'id' => $id]);
            exit();
        } else {
            header('location:../index.php?view=list-order');
            exit();
        }
    }
?>
<?php
session_start();
include("../conection.php");

// Kiểm tra xem có ID và Action gửi sang không
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    // Kiểm tra sản phẩm có tồn tại trong giỏ không
    if (isset($_SESSION['cart'][$id])) {
        switch ($action) {
            case 'tang':
                $_SESSION['cart'][$id]['qty']++;
                break;

            case 'giam':
                $_SESSION['cart'][$id]['qty']--;
                // Nếu số lượng giảm về 0 thì xóa luôn khỏi giỏ
                if ($_SESSION['cart'][$id]['qty'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
                break;

            case 'xoa':
                unset($_SESSION['cart'][$id]);
                break;
        }
    }
}

// Quay lại trang giỏ hàng
header('Location: index.php');
exit();
?>
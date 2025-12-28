<?php
	include("../conection.php");
	session_start();

	if (isset($_POST['submit'])) {
		$ID_ThanhVien = isset($_GET['id']) ? $_GET['id'] : '';
        
		// Lấy thông tin thành viên
		$sql_ThanhVien = "SELECT * FROM thanhvien WHERE ID_ThanhVien=$ID_ThanhVien LIMIT 1";
	  	$query_ThanhVien = mysqli_query($mysqli, $sql_ThanhVien);
	  	$row = mysqli_fetch_array($query_ThanhVien);
		
		$ThoiGianLap = date("Y-m-d H:i:s");
		$DiaChi = $row['DiaChi']; 
		$SoDienThoai = $row['SoDienThoai'];
		
		$GiaTien = 0;
		if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $value) {
                $Money = $value['qty'] * $value['GiaBan']; 
                $GiaTien += $Money;
            }
		}

        // Tạo đơn hàng (Mặc định: Chưa thanh toán)
		$sql_saveOrder = "INSERT INTO hoadon(ID_ThanhVien, ThoiGianLap, DiaChi, GiaTien, SoDienThoai, XuLy, HinhThucThanhToan, TrangThaiThanhToan, TrangThaiDonHang) 
                          VALUES('$ID_ThanhVien', '$ThoiGianLap', '$DiaChi', '$GiaTien', '$SoDienThoai', 1, 'Chưa chọn', 0, 0)";
		
		if(mysqli_query($mysqli, $sql_saveOrder)){
            $id_hoadon = mysqli_insert_id($mysqli);
            
            // Lưu chi tiết
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $key => $value) {
                    $id_sp = $key;
                    $soluong = $value['qty'];
                    $gia = $value['GiaBan'];
                    $ten = $value['TenSanPham'];
                    
                    $sql_detail = "INSERT INTO chitiethoadon(ID_HoaDon, ID_ThanhVien, ID_SanPham, TenSanPham, GiaBan, SoLuong) 
                                   VALUES('$id_hoadon', '$ID_ThanhVien', '$id_sp', '$ten', '$gia', '$soluong')";
                    mysqli_query($mysqli, $sql_detail);
                }
            }
            // --- SỬA LỖI 2: Tạm thời KHÔNG xóa giỏ hàng ở đây ---
            // Việc xóa giỏ hàng sẽ chuyển sang file phuongthucthanhtoan.php
            // unset($_SESSION['cart']); 
        }
		
        // Chuyển hướng sang trang chọn thanh toán
		header("location:phuongthucthanhtoan.php?id=$ID_ThanhVien");
	}
?>
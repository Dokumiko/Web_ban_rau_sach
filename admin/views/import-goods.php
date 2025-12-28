<?php
// Lấy danh sách Nhà cung cấp và Sản phẩm
$sql_NCC = "SELECT * FROM nhacungcap";
$query_NCC = mysqli_query($mysqli, $sql_NCC);

$sql_SP = "SELECT * FROM sanpham";
$query_SP = mysqli_query($mysqli, $sql_SP);

if (isset($_POST['btn_nhaphang'])) {
    $id_ncc = $_POST['nhacungcap'];
    $ghi_chu = $_POST['ghichu'];
    $ngay_nhap = date("Y-m-d H:i:s");
    $tong_tien = 0; // Sẽ cập nhật sau

    // 1. Tạo phiếu nhập
    $sql_phieu = "INSERT INTO phieunhap(ID_NCC, NgayNhap, TongTien, GhiChu) VALUES('$id_ncc', '$ngay_nhap', 0, '$ghi_chu')";
    if(mysqli_query($mysqli, $sql_phieu)){
        $id_phieunhap = mysqli_insert_id($mysqli);
        
        // 2. Xử lý từng sản phẩm nhập vào
        // Giả sử form gửi mảng product_id[] và quantity[] và price[]
        $product_ids = $_POST['product_id'];
        $quantities = $_POST['quantity'];
        $prices = $_POST['price'];

        for($i=0; $i < count($product_ids); $i++){
            $sp_id = $product_ids[$i];
            $sl = $quantities[$i];
            $dg = $prices[$i];
            
            if($sp_id > 0 && $sl > 0){
                $thanh_tien = $sl * $dg;
                $tong_tien += $thanh_tien;

                // Thêm vào chi tiết phiếu nhập
                $sql_ct = "INSERT INTO chitietphieunhap(ID_PhieuNhap, ID_SanPham, SoLuong, DonGiaNhap) 
                           VALUES('$id_phieunhap', '$sp_id', '$sl', '$dg')";
                mysqli_query($mysqli, $sql_ct);

                // CẬP NHẬT SỐ LƯỢNG TỒN KHO
                $sql_update_kho = "UPDATE sanpham SET SoLuong = SoLuong + $sl WHERE ID_SanPham = '$sp_id'";
                mysqli_query($mysqli, $sql_update_kho);
            }
        }

        // Cập nhật lại tổng tiền phiếu nhập
        mysqli_query($mysqli, "UPDATE phieunhap SET TongTien = '$tong_tien' WHERE ID_PhieuNhap = '$id_phieunhap'");
        
        echo "<script>alert('Nhập hàng thành công!');</script>";
    }
}
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold">Lập Phiếu Nhập Kho</div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Nhà cung cấp:</label>
                    <select name="nhacungcap" class="form-control" required>
                        <?php while ($row = mysqli_fetch_array($query_NCC)) { ?>
                            <option value="<?php echo $row['ID_NCC']; ?>"><?php echo $row['TenNCC']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ghi chú:</label>
                    <textarea name="ghichu" class="form-control"></textarea>
                </div>

                <hr>
                <h5>Chi tiết nhập hàng</h5>
                <div id="product-list">
                    <div class="row mb-2 product-row">
                        <div class="col-md-4">
                            <select name="product_id[]" class="form-control">
                                <option value="0">-- Chọn sản phẩm --</option>
                                <?php 
                                mysqli_data_seek($query_SP, 0); // Reset pointer
                                while ($sp = mysqli_fetch_array($query_SP)) { ?>
                                    <option value="<?php echo $sp['ID_SanPham']; ?>"><?php echo $sp['TenSanPham']; ?> (Tồn: <?php echo $sp['SoLuong']; ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="quantity[]" class="form-control" placeholder="Số lượng" min="1">
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="price[]" class="form-control" placeholder="Giá nhập" min="0">
                        </div>
                    </div>
                </div>
                
                <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addProductRow()">+ Thêm dòng sản phẩm</button>
                <br>
                <input type="submit" name="btn_nhaphang" value="Lưu Phiếu Nhập" class="btn btn-success">
            </form>
        </div>
    </div>
</div>

<script>
function addProductRow() {
    var container = document.getElementById("product-list");
    var row = container.getElementsByClassName("product-row")[0].cloneNode(true);
    // Reset values in new row
    var inputs = row.getElementsByTagName('input');
    for(var i=0; i<inputs.length; i++) inputs[i].value = '';
    container.appendChild(row);
}
</script>
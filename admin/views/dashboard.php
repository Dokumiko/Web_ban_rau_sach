<?php
    // Kết nối database
    include_once("../conection.php"); 

    // 1. THỐNG KÊ (Logic chuẩn)
    $sql_Success = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang = 3");
    $CountOrderSuccess = mysqli_fetch_assoc($sql_Success)['count'];

    $sql_Processing = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang IN (1, 2)");
    $CountOrderProcessing = mysqli_fetch_assoc($sql_Processing)['count'];

    $sql_Revenue = mysqli_query($mysqli, "SELECT SUM(GiaTien) as total FROM hoadon WHERE TrangThaiDonHang = 3");
    $data_Revenue = mysqli_fetch_assoc($sql_Revenue);
    $AllMoney = $data_Revenue['total'] ? $data_Revenue['total'] : 0;

    $sql_Cancelled = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang = 4");
    $CountOrderCancelled = mysqli_fetch_assoc($sql_Cancelled)['count'];

    // 2. LẤY DANH SÁCH ĐƠN HÀNG MỚI (Trạng thái 0)
    $sql_NewOrders = mysqli_query($mysqli, "SELECT * FROM hoadon WHERE TrangThaiDonHang = 0 ORDER BY ID_HoaDon DESC LIMIT 10");
?>

<div class="container-fluid py-5">

    <!-- HÀNG THỐNG KÊ -->
    <div class="row">
        <!-- Card Đơn thành công -->
        <div class="col">
            <div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
                <div class="card-header">ĐƠN HÀNG THÀNH CÔNG</div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $CountOrderSuccess; ?></h5>
                    <p class="card-text">Đơn hàng giao dịch thành công</p>
                </div>
            </div>
        </div>

        <!-- Card Đang xử lý (ID để JS cập nhật) -->
        <div class="col">
            <div class="card text-white bg-warning mb-3" style="max-width: 18rem;">
                <div class="card-header">ĐANG XỬ LÝ</div>
                <div class="card-body">
                    <h5 class="card-title" id="stat-processing"><?php echo $CountOrderProcessing; ?></h5>
                    <p class="card-text">Số lượng đơn hàng đang xử lý</p>
                </div>
            </div>
        </div>

        <!-- Card Doanh số -->
        <div class="col">
            <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
                <div class="card-header">DOANH SỐ</div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo number_format($AllMoney); ?> đ</h5>
                    <p class="card-text">Doanh số hệ thống thực tế</p>
                </div>
            </div>
        </div>

        <!-- Card Đơn hủy (ID để JS cập nhật) -->
        <div class="col">
            <div class="card text-white bg-dark mb-3" style="max-width: 18rem;">
                <div class="card-header">ĐƠN HÀNG HỦY</div>
                <div class="card-body">
                    <h5 class="card-title" id="stat-cancelled"><?php echo $CountOrderCancelled; ?></h5>
                    <p class="card-text">Số đơn bị hủy trong hệ thống</p>
                </div>
            </div>
        </div>
    </div>

    <!-- BẢNG ĐƠN HÀNG MỚI -->
    <div class="card">
        <div class="card-header font-weight-bold text-danger">
            ĐƠN HÀNG MỚI (CẦN DUYỆT)
        </div>
        
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Mã Đơn</th>
                        <th scope="col">Khách Hàng</th>
                        <th scope="col">SĐT</th>
                        <th scope="col">Giá Tiền</th>
                        <th scope="col">Địa Chỉ</th>
                        <th scope="col">Thời gian</th> <!-- Cột thời gian -->
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Tác vụ</th>
                    </tr>
                </thead>
                <tbody id="dashboard-table-body">
                    <?php 
                    if (mysqli_num_rows($sql_NewOrders) > 0) {
                        $i=0;
                        while($row = mysqli_fetch_array($sql_NewOrders)){
                            $i++;
                    ?>
                    <tr id="dashboard-row-<?php echo $row['ID_HoaDon']; ?>">
                        <th scope="row"><?php echo $i; ?></th>
                        <td>#<?php echo $row['ID_HoaDon']; ?></td>
                        <td><?php echo $row['ID_ThanhVien']; ?></td>
                        <td><?php echo $row['SoDienThoai']; ?></td>
                        <td class="font-weight-bold text-danger"><?php echo number_format($row['GiaTien']); ?> đ</td>
                        <td><?php echo $row['DiaChi']; ?></td>
                        <td><?php echo $row['ThoiGianLap']; ?></td> <!-- Hiển thị thời gian -->
                        <td><span class="badge badge-warning">Mới đặt</span></td>
                        <td>
                            <!-- NÚT DUYỆT -->
                            <button class="btn btn-info btn-sm rounded-0 text-white" 
                                    onclick="processOrder(this, <?php echo $row['ID_HoaDon']; ?>, 'confirm')"
                                    title="Duyệt đơn">
                                <i class="fa fa-check"></i> Duyệt
                            </button>
                            
                            <!-- NÚT HỦY -->
                            <button class="btn btn-danger btn-sm rounded-0 text-white" 
                                    onclick="processOrder(this, <?php echo $row['ID_HoaDon']; ?>, 'cancel')"
                                    title="Hủy đơn">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="9" class="text-center">Hiện tại không có đơn hàng mới nào.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPT XỬ LÝ AJAX -->
<script>
    // Hàm xử lý chung, gọi trực tiếp từ onclick để tránh lỗi gán sự kiện
    function processOrder(btn, id, action) {
        var row = document.getElementById('dashboard-row-' + id);
        var actionText = (action === 'confirm') ? "Duyệt" : "HỦY";

        if (confirm("Bạn chắc chắn muốn " + actionText + " đơn hàng #" + id + "?")) {
            // Khóa nút
            btn.disabled = true;
            btn.innerHTML = '...';

            // Gọi AJAX bằng Fetch API (Native JS)
            fetch('views/actionOrder.php?id=' + id + '&action=' + action + '&ajax=1')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // 1. Cập nhật số liệu thống kê ngay lập tức
                    if (action === 'confirm') {
                        var statProc = document.getElementById('stat-processing');
                        if(statProc) statProc.innerText = parseInt(statProc.innerText) + 1;
                    } 
                    else if (action === 'cancel') {
                        var statCancel = document.getElementById('stat-cancelled');
                        if(statCancel) statCancel.innerText = parseInt(statCancel.innerText) + 1;
                    }

                    // 2. Xóa dòng khỏi bảng hiệu ứng mờ dần
                    row.style.transition = "opacity 0.5s";
                    row.style.opacity = "0";
                    setTimeout(function() {
                        row.remove();
                        // Kiểm tra nếu hết dòng thì hiện thông báo trống
                        var tbody = document.getElementById('dashboard-table-body');
                        if (tbody.children.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="9" class="text-center">Hiện tại không có đơn hàng mới nào.</td></tr>';
                        }
                    }, 500);
                } else {
                    alert('Lỗi: ' + (data.message || 'Có lỗi xảy ra'));
                    btn.disabled = false;
                    btn.innerHTML = (action === 'confirm') ? '<i class="fa fa-check"></i> Duyệt' : '<i class="fa fa-trash"></i>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Lỗi kết nối server.');
                btn.disabled = false;
                btn.innerHTML = (action === 'confirm') ? '<i class="fa fa-check"></i> Duyệt' : '<i class="fa fa-trash"></i>';
            });
        }
    }
</script>
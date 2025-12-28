<?php
    // Lấy tất cả đơn hàng, sắp xếp mới nhất lên đầu
    $sql_Order = mysqli_query($mysqli, "SELECT * FROM hoadon ORDER BY ID_HoaDon DESC");
?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold">
            Quản lý Đơn hàng
        </div>
        <div class="card-body">
           <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng / SĐT</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Hình thức TT</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                while($row = mysqli_fetch_array($sql_Order)){
                    // Xử lý hiển thị trạng thái
                    $status = $row['TrangThaiDonHang'];
                    $status_text = "";
                    $badge_class = "";

                    switch ($status) {
                        case 0: $status_text = "Mới đặt"; $badge_class="badge-warning"; break;
                        case 1: $status_text = "Đã xác nhận"; $badge_class="badge-info"; break;
                        case 2: $status_text = "Đang giao"; $badge_class="badge-primary"; break;
                        case 3: $status_text = "Hoàn thành"; $badge_class="badge-success"; break;
                        case 4: $status_text = "Đã hủy"; $badge_class="badge-danger"; break;
                        case 5: $status_text = "Hoàn trả"; $badge_class="badge-dark"; break;
                    }

                    // Xử lý hiển thị thanh toán
                    $tt_thanhtoan = ($row['TrangThaiThanhToan'] == 1) ? '<span class="text-success font-weight-bold">Đã TT</span>' : '<span class="text-danger">Chưa TT</span>';
                ?>
                    <tr>
                        <td>#<?php echo $row['ID_HoaDon']; ?></td>
                        <td>
                            ID: <?php echo $row['ID_ThanhVien']; ?><br>
                            SĐT: <?php echo $row['SoDienThoai']; ?>
                        </td>
                        <td><?php echo $row['ThoiGianLap']; ?></td>
                        <td class="font-weight-bold text-danger"><?php echo number_format($row['GiaTien']); ?> đ</td>
                        <td>
                            <?php echo $row['HinhThucThanhToan']; ?><br>
                            (<?php echo $tt_thanhtoan; ?>)
                        </td>
                        <td><span class="badge <?php echo $badge_class; ?> p-2"><?php echo $status_text; ?></span></td>
                        <td>
                            <!-- Các nút hành động dựa trên trạng thái hiện tại -->
                            
                            <?php if($status == 0): // Nếu mới đặt -> Duyệt ?>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=confirm" class="btn btn-sm btn-info">Duyệt</a>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=cancel" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đơn này?')">Hủy</a>
                            
                            <?php elseif($status == 1): // Đã duyệt -> Giao hàng ?>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=delivery" class="btn btn-sm btn-primary">Giao hàng</a>
                            
                            <?php elseif($status == 2): // Đang giao -> Hoàn thành ?>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=complete" class="btn btn-sm btn-success">Hoàn thành</a>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=return" class="btn btn-sm btn-dark">Khách trả hàng</a>

                            <?php endif; ?>

                            <!-- Nút xác nhận thanh toán riêng (nếu khách chuyển khoản sau) -->
                            <?php if($row['TrangThaiThanhToan'] == 0 && $status != 4): ?>
                                <a href="views/actionOrder.php?id=<?php echo $row['ID_HoaDon']; ?>&action=paid" class="btn btn-sm btn-outline-success mt-1" title="Xác nhận đã nhận tiền">$</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
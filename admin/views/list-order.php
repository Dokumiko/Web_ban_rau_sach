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
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Shipper</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                while($row = mysqli_fetch_array($sql_Order)){
                    $status = $row['TrangThaiDonHang'];
                    $status_text = "";
                    $badge_class = "";

                    // Cấu hình hiển thị trạng thái
                    switch ($status) {
                        case 0: $status_text = "Mới đặt"; $badge_class="badge-warning"; break;
                        case 1: $status_text = "Đã xác nhận"; $badge_class="badge-info"; break;
                        case 2: $status_text = "Đang giao"; $badge_class="badge-primary"; break;
                        case 3: $status_text = "Hoàn thành"; $badge_class="badge-success"; break;
                        case 4: $status_text = "Đã hủy"; $badge_class="badge-danger"; break;
                        case 5: $status_text = "Hoàn trả"; $badge_class="badge-dark"; break;
                    }
                    
                    // Hiển thị thông tin Shipper
                    $shipper_info = '---';
                    if (!empty($row['TenShipper'])) {
                        $shipper_info = $row['TenShipper'] . '<br><small>(' . $row['SDTShipper'] . ')</small>';
                    }

                    // Xử lý hiển thị trạng thái thanh toán
                    $payment_badge = "";
                    if($row['TrangThaiThanhToan'] == 1){
                        $payment_badge = '<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>';
                    } else {
                        $payment_badge = '<br><span class="badge badge-light text-danger border border-danger mt-1 payment-status">Chưa TT</span>';
                    }
                ?>
                    <!-- ID dòng để JS tìm -->
                    <tr id="order-row-<?php echo $row['ID_HoaDon']; ?>">
                        <td>#<?php echo $row['ID_HoaDon']; ?></td>
                        <td>
                            ID: <?php echo $row['ID_ThanhVien']; ?><br>
                            <small>SĐT: <?php echo $row['SoDienThoai']; ?></small>
                        </td>
                        <td><?php echo $row['ThoiGianLap']; ?></td>
                        <td class="font-weight-bold text-danger">
                            <?php echo number_format($row['GiaTien']); ?> đ
                            <!-- Khu vực Badge Thanh toán -->
                            <div class="payment-badge-area">
                                <?php echo $payment_badge; ?>
                            </div>
                        </td>
                        
                        <!-- Cột Shipper (có class để JS cập nhật) -->
                        <td class="shipper-cell"><?php echo $shipper_info; ?></td>
                        
                        <!-- Cột Trạng thái (có class để JS cập nhật) -->
                        <td class="status-cell">
                            <span class="badge <?php echo $badge_class; ?> p-2"><?php echo $status_text; ?></span>
                        </td>
                        
                        <td class="action-cell">
                            <!-- KHU VỰC 1: CÁC NÚT TRẠNG THÁI -->
                            <div class="action-group d-inline-block">
                                <?php if($status == 0): // Mới đặt ?>
                                    <button type="button" class="btn btn-sm btn-info btn-ajax" 
                                            data-id="<?php echo $row['ID_HoaDon']; ?>" 
                                            data-action="confirm">Duyệt</button>
                                    
                                    <button type="button" class="btn btn-sm btn-danger btn-ajax" 
                                            data-id="<?php echo $row['ID_HoaDon']; ?>" 
                                            data-action="cancel">Hủy</button>
                                
                                <?php elseif($status == 1): // Đã duyệt ?>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            data-toggle="modal" 
                                            data-target="#shippingModal"
                                            data-id="<?php echo $row['ID_HoaDon']; ?>">
                                        Giao hàng
                                    </button>
                                
                                <?php elseif($status == 2): // Đang giao ?>
                                    <button type="button" class="btn btn-sm btn-success btn-ajax" 
                                            data-id="<?php echo $row['ID_HoaDon']; ?>" 
                                            data-action="complete">Hoàn thành</button>
                                    
                                    <button type="button" class="btn btn-sm btn-dark btn-ajax" 
                                            data-id="<?php echo $row['ID_HoaDon']; ?>" 
                                            data-action="return">Trả hàng</button>
                                <?php endif; ?>
                            </div>

                            <!-- KHU VỰC 2: NÚT THANH TOÁN RIÊNG -->
                            <?php if($row['TrangThaiThanhToan'] == 0 && $status != 4): ?>
                                <div class="payment-group d-inline-block">
                                    <button type="button" class="btn btn-sm btn-outline-success mt-1 btn-ajax" 
                                            title="Xác nhận đã nhận tiền"
                                            data-id="<?php echo $row['ID_HoaDon']; ?>" 
                                            data-action="paid">$</button>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL GIAO HÀNG -->
<div class="modal fade" id="shippingModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thông tin Tài xế / Giao hàng</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- FORM XỬ LÝ GIAO HÀNG (Sẽ bị chặn submit để dùng AJAX) -->
      <form id="deliveryForm" action="views/actionOrder.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_hoadon" id="modal_id_hoadon" value="">
            <input type="hidden" name="action" value="delivery_update">
            <!-- Thêm input hidden để báo hiệu đây là AJAX -->
            <input type="hidden" name="ajax" value="1">

            <div class="form-group">
                <label>Tên Tài xế / Hãng xe:</label>
                <input type="text" name="shipper_name" class="form-control" placeholder="VD: Nguyễn Văn A..." required>
            </div>
            <div class="form-group">
                <label>Số điện thoại / Biển số:</label>
                <input type="text" name="shipper_phone" class="form-control" placeholder="VD: 0988xxxxxx" required>
            </div>
            
            <div class="alert alert-info small mt-2">
                Đơn hàng ID: <strong id="display_id" style="color:red">...</strong> sẽ được chuyển sang trạng thái "Đang giao".
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            <button type="submit" class="btn btn-primary">Xác nhận & Giao đi</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- SCRIPT XỬ LÝ AJAX TOÀN BỘ -->
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. CHUẨN BỊ MODAL
        $('#shippingModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var modal = $(this);
            modal.find('#modal_id_hoadon').val(id);
            modal.find('#display_id').text(id);
        });

        // 2. XỬ LÝ SUBMIT FORM GIAO HÀNG (AJAX)
        $('#deliveryForm').on('submit', function(e) {
            e.preventDefault(); // Chặn load lại trang
            
            var form = $(this);
            var btnSubmit = form.find('button[type="submit"]');
            var modal = $('#shippingModal');

            btnSubmit.prop('disabled', true).text('Đang xử lý...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(), // Lấy toàn bộ dữ liệu form
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        var id = response.id;
                        var row = $('#order-row-' + id);

                        // Cập nhật giao diện:
                        // 1. Đổi cột Trạng thái -> Đang giao (Màu xanh đậm)
                        row.find('.status-cell span')
                           .removeClass('badge-info')
                           .addClass('badge-primary')
                           .text('Đang giao');

                        // 2. Cập nhật cột Shipper
                        var shipperHtml = response.ten_shipper + '<br><small>(' + response.sdt_shipper + ')</small>';
                        row.find('.shipper-cell').html(shipperHtml);

                        // 3. Đổi nút bấm -> Hoàn thành / Trả hàng
                        var newButtons = 
                            '<button type="button" class="btn btn-sm btn-success btn-ajax" data-id="'+id+'" data-action="complete">Hoàn thành</button> ' +
                            '<button type="button" class="btn btn-sm btn-dark btn-ajax" data-id="'+id+'" data-action="return">Trả hàng</button>';
                        row.find('.action-group').html(newButtons);

                        // 4. Đóng modal và reset form
                        modal.modal('hide');
                        form[0].reset();
                    } else {
                        alert('Lỗi: ' + response.message);
                    }
                    btnSubmit.prop('disabled', false).text('Xác nhận & Giao đi');
                },
                error: function() {
                    alert('Lỗi kết nối server.');
                    btnSubmit.prop('disabled', false).text('Xác nhận & Giao đi');
                }
            });
        });

        // 3. XỬ LÝ CÁC NÚT BẤM ĐƠN LẺ (Duyệt, Hủy, Hoàn thành, Trả hàng, Thanh toán)
        // Dùng $(document).on(...) để bắt sự kiện cho cả các nút mới được sinh ra bằng AJAX
        $(document).on('click', '.btn-ajax', function() {
            var btn = $(this);
            var id = btn.data('id');
            var action = btn.data('action');
            var row = $('#order-row-' + id);
            
            // Thông báo xác nhận
            var msg = "";
            switch(action) {
                case 'confirm': msg = "Duyệt đơn hàng #" + id + "?"; break;
                case 'cancel': msg = "Hủy đơn hàng #" + id + "?"; break;
                case 'complete': msg = "Xác nhận đơn #" + id + " đã HOÀN THÀNH?"; break;
                case 'return': msg = "Xác nhận đơn #" + id + " bị TRẢ HÀNG?"; break;
                case 'paid': msg = "Xác nhận đã nhận tiền đơn #" + id + "?"; break;
            }

            if (confirm(msg)) {
                btn.prop('disabled', true);

                $.ajax({
                    url: 'views/actionOrder.php',
                    type: 'GET',
                    data: { id: id, action: action, ajax: 1 },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            // CẬP NHẬT GIAO DIỆN THEO TỪNG HÀNH ĐỘNG
                            if (action == 'confirm') {
                                row.find('.status-cell span').attr('class', 'badge badge-info p-2').text('Đã xác nhận');
                                var deliveryBtn = '<button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#shippingModal" data-id="'+id+'">Giao hàng</button>';
                                row.find('.action-group').html(deliveryBtn);
                            }
                            else if (action == 'cancel') {
                                row.find('.status-cell span').attr('class', 'badge badge-danger p-2').text('Đã hủy');
                                row.find('.action-group').html('');
                                row.find('.payment-group').remove();
                            }
                            else if (action == 'complete') {
                                // Hoàn thành -> Trạng thái xanh lá, Thanh toán -> Đã TT
                                row.find('.status-cell span').attr('class', 'badge badge-success p-2').text('Hoàn thành');
                                row.find('.payment-badge-area').html('<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>');
                                row.find('.action-group').html(''); // Xóa nút hoàn thành/trả hàng
                                row.find('.payment-group').remove(); // Xóa nút $ nếu còn
                            }
                            else if (action == 'return') {
                                // Trả hàng -> Màu tối
                                row.find('.status-cell span').attr('class', 'badge badge-dark p-2').text('Hoàn trả');
                                row.find('.action-group').html('');
                            }
                            else if (action == 'paid') {
                                // Chỉ xác nhận tiền -> Đổi badge thanh toán và xóa nút $
                                row.find('.payment-badge-area').html('<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>');
                                btn.parent().remove(); // Xóa nút $
                            }
                        } else {
                            alert('Lỗi: ' + response.message);
                            btn.prop('disabled', false);
                        }
                    },
                    error: function() {
                        alert('Lỗi kết nối server.');
                        btn.prop('disabled', false);
                    }
                });
            } else {
                // Nếu bấm Cancel trong popup confirm
                btn.prop('disabled', false);
            }
        });

    });
</script>
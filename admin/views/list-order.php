<?php
    // --- CẤU HÌNH PHÂN TRANG ---
    $limit = 20; // Số đơn hàng hiển thị trên 1 trang
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    // [FIX LỖI CHUYỂN TRANG] Xử lý URL động để giữ nguyên tham số 'act'
    $params = $_GET;
    if (!isset($params['act'])) {
        $params['act'] = 'list-order';
    }
    unset($params['page']);
    $base_url = "index.php?" . http_build_query($params) . "&page=";

    // 1. Đếm tổng số đơn hàng
    $sql_count = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM hoadon");
    $row_count = mysqli_fetch_assoc($sql_count);
    $total_records = $row_count['total'];
    $total_pages = ceil($total_records / $limit);

    // 2. Lấy danh sách đơn hàng cho trang hiện tại
    $sql_Order = mysqli_query($mysqli, "SELECT * FROM hoadon ORDER BY ID_HoaDon DESC LIMIT $offset, $limit");
?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <span>Quản lý Đơn hàng (Tổng: <?php echo $total_records; ?>)</span>
            <span id="connection-status" class="badge badge-secondary">Connecting...</span>
        </div>
        <div class="card-body">
           
           <!-- [MỚI] Thêm CSS cố định cột -->
           <style>
                .table-fixed { table-layout: fixed; width: 100%; }
                .table-fixed th, .table-fixed td { 
                    vertical-align: middle; 
                    word-wrap: break-word; /* Tự xuống dòng nếu chữ quá dài */
                }
                .table-fixed th { text-align: center; }
           </style>

           <table class="table table-striped table-bordered table-fixed">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 10%;">ID</th>
                        <th style="width: 15%;">Khách hàng</th>
                        <th style="width: 12%;">Ngày đặt</th>
                        <th style="width: 15%;">Tổng tiền</th>
                        <th style="width: 15%;">Shipper</th>
                        <th style="width: 13%;">Trạng thái</th>
                        <th style="width: 20%;">Thao tác</th>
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
                    
                    $shipper_info = '---';
                    if (!empty($row['TenShipper'])) {
                        $shipper_info = $row['TenShipper'] . '<br><small>(' . $row['SDTShipper'] . ')</small>';
                    }

                    // --- [SỬA LOGIC HIỂN THỊ THANH TOÁN] ---
                    $hinh_thuc_tt = $row['HinhThucThanhToan']; // Lấy hình thức thanh toán (Tiền mặt, Chuyển khoản, Chưa chọn)
                    $da_thanh_toan = ($row['TrangThaiThanhToan'] == 1); // True nếu đã thanh toán

                    $payment_badge = "";

                    if ($da_thanh_toan) {
                        // Trường hợp 1: Đã thanh toán -> Giữ nguyên badge xanh
                        $payment_badge = '<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>';
                    } else {
                        // Trường hợp 2: Chưa thanh toán
                        if ($hinh_thuc_tt == 'Chưa chọn' || empty($hinh_thuc_tt)) {
                            // Chưa chọn hình thức -> Đơn ảo
                            $payment_badge = '<br><span class="badge badge-secondary mt-1 text-wrap" style="font-size: 0.75rem;">Chưa chọn hình thức TT</span>';
                        } else {
                            // Đã chọn hình thức (Tiền mặt/CK) nhưng chưa trả tiền -> Hiện hình thức
                            $payment_badge = '<br><span class="badge badge-light text-danger border border-danger mt-1 payment-status">' . $hinh_thuc_tt . '<br> (Chưa TT)</span>';
                        }
                    }
                    // ----------------------------------------
                ?>
                    <tr id="order-row-<?php echo $row['ID_HoaDon']; ?>">
                        <td class="text-center">#<?php echo $row['ID_HoaDon']; ?></td>
                        <td>
                            ID: <?php echo $row['ID_ThanhVien']; ?><br>
                            <small>SĐT: <?php echo $row['SoDienThoai']; ?></small>
                        </td>
                        <td class="text-center"><?php echo $row['ThoiGianLap']; ?></td>
                        <td class="font-weight-bold text-danger text-center">
                            <?php echo number_format($row['GiaTien']); ?> đ
                            <div class="payment-badge-area"><?php echo $payment_badge; ?></div>
                        </td>
                        <td class="shipper-cell text-center"><?php echo $shipper_info; ?></td>
                        <td class="status-cell text-center">
                            <span class="badge <?php echo $badge_class; ?> p-2"><?php echo $status_text; ?></span>
                        </td>
                        <td class="action-cell text-center">
                            <!-- KHU VỰC 1: CÁC NÚT TRẠNG THÁI -->
                            <div class="action-group d-inline-block">
                                <?php if($status == 0): ?>
                                    <button type="button" class="btn btn-sm btn-info btn-ajax" data-id="<?php echo $row['ID_HoaDon']; ?>" data-action="confirm">Duyệt</button>
                                    <button type="button" class="btn btn-sm btn-danger btn-ajax" data-id="<?php echo $row['ID_HoaDon']; ?>" data-action="cancel">Hủy</button>
                                <?php elseif($status == 1): ?>
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#shippingModal" data-id="<?php echo $row['ID_HoaDon']; ?>">Giao hàng</button>
                                <?php elseif($status == 2): ?>
                                    <button type="button" class="btn btn-sm btn-success btn-ajax" data-id="<?php echo $row['ID_HoaDon']; ?>" data-action="complete">Hoàn thành</button>
                                    <button type="button" class="btn btn-sm btn-dark btn-ajax" data-id="<?php echo $row['ID_HoaDon']; ?>" data-action="return">Trả hàng</button>
                                <?php endif; ?>
                            </div>

                            <!-- KHU VỰC 2: NÚT THANH TOÁN RIÊNG -->
                            <!-- Chỉ hiện nút $ nếu chưa thanh toán VÀ không phải đơn hủy VÀ đã chọn hình thức thanh toán -->
                            <?php if($row['TrangThaiThanhToan'] == 0 && $status != 4 && $hinh_thuc_tt != 'Chưa chọn'): ?>
                                <div class="payment-group d-inline-block">
                                    <button type="button" class="btn btn-sm btn-outline-success mt-1 btn-ajax" data-id="<?php echo $row['ID_HoaDon']; ?>" data-action="paid" title="Xác nhận đã nhận tiền">$</button>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <!-- THANH PHÂN TRANG -->
            <?php if($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . '1'; ?>">Đầu</a>
                    </li>
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page-1); ?>">Trước</a>
                    </li>

                    <?php 
                    $start_p = max(1, $page - 2);
                    $end_p = min($total_pages, $page + 2);
                    for($i = $start_p; $i <= $end_p; $i++): 
                    ?>
                        <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                            <a class="page-link" href="<?php echo $base_url . $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page+1); ?>">Sau</a>
                    </li>
                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . $total_pages; ?>">Cuối</a>
                    </li>
                </ul>
                <div class="text-center text-muted small mt-2">
                    Trang <?php echo $page; ?> / <?php echo $total_pages; ?>
                </div>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- Modal Giao Hàng -->
<div class="modal fade" id="shippingModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Thông tin Giao hàng</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
      <form id="deliveryForm" action="views/actionOrder.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_hoadon" id="modal_id_hoadon" value="">
            <input type="hidden" name="action" value="delivery_update">
            <input type="hidden" name="ajax" value="1">
            <div class="form-group"><label>Tên Shipper:</label><input type="text" name="shipper_name" class="form-control" required></div>
            <div class="form-group"><label>SĐT Shipper:</label><input type="text" name="shipper_phone" class="form-control" required></div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button><button type="submit" class="btn btn-primary">Xác nhận</button></div>
      </form>
    </div>
  </div>
</div>

<!-- VÙNG THÔNG BÁO NHỎ (TOAST) -->
<div id="toast-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;"></div>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<script type="text/javascript">
    function showToast(message) {
        var toastHtml = `
            <div class="toast show" role="alert" style="min-width: 250px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-left: 5px solid #28a745; margin-bottom: 10px;">
              <div class="toast-header">
                <strong class="mr-auto text-success">🔔 Thông báo</strong>
                <small class="text-muted">vừa xong</small>
                <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close" onclick="$(this).closest('.toast').remove()">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="toast-body" style="padding: 15px; font-weight: 500;">${message}</div>
            </div>
        `;
        $('#toast-container').append(toastHtml);
        setTimeout(function() {
            $('#toast-container .toast:first-child').fadeOut(500, function(){ $(this).remove(); });
        }, 5000);
    }

    document.addEventListener("DOMContentLoaded", function() {
        var pusher = new Pusher('fb57515dc5839464adb0', { cluster: 'ap1' });

        pusher.connection.bind('state_change', function(states) {
            $('#connection-status').text('• ' + states.current.toUpperCase());
            if (states.current === 'connected') {
                $('#connection-status').removeClass('badge-secondary badge-danger').addClass('badge-success');
            } else {
                $('#connection-status').removeClass('badge-success').addClass('badge-danger');
            }
        });

        var channel = pusher.subscribe('don-hang-channel');
        
        channel.bind('don-hang-moi', function(data) {
            var audio = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-software-interface-start-2574.mp3');
            audio.play().catch(e => console.log(e));
            showToast("Có đơn hàng mới!");

            // [SỬA LỖI] Cập nhật thông tin chính xác từ Pusher
            var newRowHTML = `
                <tr id="order-row-${data.id_don}" class="table-success" style="animation: highlight 2s;">
                    <td class="text-center"><strong>#${data.id_don} <span class="badge badge-danger">New</span></strong></td>
                    <td>
                        ID: ${data.id_khach}<br> <!-- Hiển thị ID khách -->
                        <small>SĐT: ${data.sdt}</small> <!-- Hiển thị SĐT -->
                    </td>
                    <td class="text-center">${data.thoi_gian}</td> <!-- Hiển thị thời gian -->
                    <td class="font-weight-bold text-danger text-center">
                        ${data.tong_tien} <!-- Hiển thị tiền có 'đ' -->
                        <div class="payment-badge-area"><br><span class="badge badge-secondary mt-1 text-wrap" style="font-size: 0.75rem;">Chưa chọn hình thức TT</span></div>
                    </td>
                    <td class="shipper-cell text-center">---</td>
                    <td class="status-cell text-center">
                        <span class="badge badge-warning p-2">Mới đặt</span>
                    </td>
                    <td class="action-cell text-center">
                        <div class="action-group d-inline-block">
                            <button type="button" class="btn btn-sm btn-info btn-ajax" data-id="${data.id_don}" data-action="confirm">Duyệt</button>
                            <button type="button" class="btn btn-sm btn-danger btn-ajax" data-id="${data.id_don}" data-action="cancel">Hủy</button>
                        </div>
                        <!-- Với đơn mới từ Pusher (thường là vừa chọn thanh toán xong), có thể hiển thị nút $ nếu cần -->
                    </td>
                </tr>
            `;
            $('table tbody').prepend(newRowHTML);
        });

        // Xử lý các nút bấm AJAX
        $('#shippingModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var modal = $(this);
            modal.find('#modal_id_hoadon').val(id);
        });

        $('#deliveryForm').on('submit', function(e) {
            e.preventDefault(); 
            var form = $(this);
            var btnSubmit = form.find('button[type="submit"]');
            var modal = $('#shippingModal');
            btnSubmit.prop('disabled', true).text('Đang xử lý...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(), 
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        var id = response.id;
                        var row = $('#order-row-' + id);
                        row.find('.status-cell span').removeClass('badge-info').addClass('badge-primary').text('Đang giao');
                        var shipperHtml = response.ten_shipper + '<br><small>(' + response.sdt_shipper + ')</small>';
                        row.find('.shipper-cell').html(shipperHtml);
                        var newButtons = '<button type="button" class="btn btn-sm btn-success btn-ajax" data-id="'+id+'" data-action="complete">Hoàn thành</button> ' +
                                         '<button type="button" class="btn btn-sm btn-dark btn-ajax" data-id="'+id+'" data-action="return">Trả hàng</button>';
                        row.find('.action-group').html(newButtons);
                        modal.modal('hide');
                        form[0].reset();
                        showToast("Đã cập nhật giao hàng!");
                    } else {
                        alert('Lỗi: ' + response.message);
                    }
                    btnSubmit.prop('disabled', false).text('Xác nhận & Giao đi');
                },
                error: function() {
                    alert('Lỗi kết nối server.');
                    btn.prop('disabled', false).text('Xác nhận & Giao đi');
                }
            });
        });

        $(document).on('click', '.btn-ajax', function() {
            var btn = $(this);
            var id = btn.data('id');
            var action = btn.data('action');
            var row = $('#order-row-' + id);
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
                            showToast("Cập nhật thành công!");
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
                                row.find('.status-cell span').attr('class', 'badge badge-success p-2').text('Hoàn thành');
                                row.find('.payment-badge-area').html('<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>');
                                row.find('.action-group').html(''); 
                                row.find('.payment-group').remove();
                            }
                            else if (action == 'return') {
                                row.find('.status-cell span').attr('class', 'badge badge-dark p-2').text('Hoàn trả');
                                row.find('.action-group').html('');
                            }
                            else if (action == 'paid') {
                                row.find('.payment-badge-area').html('<br><span class="badge badge-success mt-1 payment-status">Đã thanh toán</span>');
                                btn.parent().remove(); 
                            }
                        } else {
                            alert('Lỗi: ' + response.message);
                            btn.prop('disabled', false);
                        }
                    },
                    error: function() {
                        alert('Lỗi kết nối server hoặc file xử lý không trả về JSON đúng.');
                        btn.prop('disabled', false);
                    }
                });
            } else {
                btn.prop('disabled', false);
            }
        });
    });
</script>
<?php
    // --- KHỐI XỬ LY AJAX LẤY ĐƠN HÀNG TIẾP THEO (AUTO-FILL) ---
    // API này được gọi bởi Javascript khi một dòng bị xóa khỏi bảng
    if (isset($_GET['ajax_next_order'])) {
        // Xử lý đường dẫn kết nối khi gọi trực tiếp file này
        $path = file_exists("../../conection.php") ? "../../conection.php" : "../conection.php";
        include_once($path);

        // [LOGIC QUAN TRỌNG] Lấy đơn hàng tiếp theo để lấp vào chỗ trống
        // Điều kiện: Đơn mới (0) VÀ Đã chọn thanh toán
        // OFFSET 9: Vì trên bảng hiện 9 dòng (sau khi xóa 1), ta lấy dòng thứ 10
        $sql_Next = mysqli_query($mysqli, "SELECT * FROM hoadon WHERE TrangThaiDonHang = 0 AND HinhThucThanhToan != 'Chưa chọn' ORDER BY ID_HoaDon DESC LIMIT 1 OFFSET 9");
        
        if ($row = mysqli_fetch_array($sql_Next)) {
            // Trả về JSON để JS dựng giao diện
            echo json_encode([
                'found' => true,
                'data' => [
                    'id' => $row['ID_HoaDon'],
                    'khach' => $row['ID_ThanhVien'],
                    'sdt' => $row['SoDienThoai'],
                    'tien' => number_format($row['GiaTien']) . ' đ',
                    'diachi' => $row['DiaChi'],
                    // [SỬA] Định dạng đầy đủ Ngày/Tháng/Năm Giờ:Phút:Giây
                    'time' => date('d/m/Y H:i:s', strtotime($row['ThoiGianLap'])) 
                ]
            ]);
        } else {
            echo json_encode(['found' => false]);
        }
        exit(); // Dừng code PHP tại đây
    }
    // -----------------------------------------------------------

    // Kết nối database cho giao diện chính
    include_once("../conection.php"); 

    // 1. THỐNG KÊ SỐ LIỆU
    // Đơn thành công
    $sql_Success = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang = 3");
    $CountOrderSuccess = mysqli_fetch_assoc($sql_Success)['count'];

    // Đang xử lý (Chờ duyệt + Đã duyệt + Đang giao)
    $sql_Processing = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang IN (0, 1, 2) AND HinhThucThanhToan != 'Chưa chọn'");
    $CountOrderProcessing = mysqli_fetch_assoc($sql_Processing)['count'];

    // Doanh thu (Chỉ tính đơn thành công)
    $sql_Revenue = mysqli_query($mysqli, "SELECT SUM(GiaTien) as total FROM hoadon WHERE TrangThaiDonHang = 3");
    $data_Revenue = mysqli_fetch_assoc($sql_Revenue);
    $AllMoney = $data_Revenue['total'] ? $data_Revenue['total'] : 0;

    // Đơn hủy
    $sql_Cancelled = mysqli_query($mysqli, "SELECT COUNT(*) as count FROM hoadon WHERE TrangThaiDonHang = 4");
    $CountOrderCancelled = mysqli_fetch_assoc($sql_Cancelled)['count'];

    // 2. LẤY DANH SÁCH 10 ĐƠN HÀNG MỚI NHẤT
    $sql_NewOrders = mysqli_query($mysqli, "SELECT * FROM hoadon WHERE TrangThaiDonHang = 0 AND HinhThucThanhToan != 'Chưa chọn' ORDER BY ID_HoaDon DESC LIMIT 10");
?>

<div class="container-fluid py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-uppercase font-weight-bold text-dark">Tổng Quan Kinh Doanh</h3>
        <!-- Trạng thái kết nối WebSocket -->
        <span id="connection-status" class="badge badge-secondary shadow-sm px-3 py-2">Connecting Realtime...</span>
    </div>

    <!-- HÀNG THỐNG KÊ (4 Card) -->
    <div class="row">
        <!-- Card 1: Thành công -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-primary h-100 shadow-sm">
                <div class="card-header font-weight-bold">THÀNH CÔNG</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <!-- Sử dụng font-weight-bold thay vì display-4 để đồng bộ cỡ chữ -->
                    <h2 class="card-title font-weight-bold mb-0" id="stat-success"><?php echo $CountOrderSuccess; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 text-center small pt-0">Đơn hàng giao dịch thành công</div>
            </div>
        </div>

        <!-- Card 2: Đang xử lý -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-warning h-100 shadow-sm">
                <div class="card-header font-weight-bold text-dark">ĐANG XỬ LÝ</div>
                <div class="card-body d-flex align-items-center justify-content-center text-dark">
                    <h2 class="card-title font-weight-bold mb-0" id="stat-processing"><?php echo $CountOrderProcessing; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 text-center small pt-0 text-dark">Đơn mới & Đang giao hàng</div>
            </div>
        </div>

        <!-- Card 3: Doanh số -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-success h-100 shadow-sm">
                <div class="card-header font-weight-bold">DOANH SỐ</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <h2 class="card-title font-weight-bold mb-0" id="stat-revenue"><?php echo number_format($AllMoney); ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 text-center small pt-0">Tổng doanh thu thực tế (VNĐ)</div>
            </div>
        </div>

        <!-- Card 4: Đơn hủy -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-dark h-100 shadow-sm">
                <div class="card-header font-weight-bold">ĐƠN HỦY</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <h2 class="card-title font-weight-bold mb-0" id="stat-cancelled"><?php echo $CountOrderCancelled; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 text-center small pt-0">Đơn bị hủy hoặc hoàn trả</div>
            </div>
        </div>
    </div>

    <!-- BẢNG ĐƠN HÀNG MỚI -->
    <div class="card shadow mt-4">
        <div class="card-header bg-white font-weight-bold text-danger d-flex align-items-center">
            <i class="fa fa-bell mr-2"></i> ĐƠN HÀNG MỚI CẦN DUYỆT
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Khách Hàng</th>
                            <th>SĐT</th>
                            <th>Giá Trị</th>
                            <th>Địa Chỉ</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th>Tác vụ</th>
                        </tr>
                    </thead>
                    <tbody id="dashboard-table-body">
                        <?php 
                        if (mysqli_num_rows($sql_NewOrders) > 0) {
                            while($row = mysqli_fetch_array($sql_NewOrders)){
                        ?>
                        <tr id="dashboard-row-<?php echo $row['ID_HoaDon']; ?>">
                            <td class="font-weight-bold text-primary">#<?php echo $row['ID_HoaDon']; ?></td>
                            <td><?php echo $row['ID_ThanhVien']; ?></td>
                            <td><?php echo $row['SoDienThoai']; ?></td>
                            <td class="font-weight-bold text-danger"><?php echo number_format($row['GiaTien']); ?> đ</td>
                            <td><small><?php echo $row['DiaChi']; ?></small></td>
                            
                            <!-- [SỬA] Định dạng thời gian đầy đủ -->
                            <td><?php echo date('d/m/Y H:i:s', strtotime($row['ThoiGianLap'])); ?></td>
                            
                            <td><span class="badge badge-warning px-2 py-1">Mới đặt</span></td>
                            <td>
                                <!-- Nút Duyệt -->
                                <button class="btn btn-info btn-sm" onclick="processOrder(this, <?php echo $row['ID_HoaDon']; ?>, 'confirm')" title="Duyệt">
                                    <i class="fa fa-check"></i> Duyệt
                                </button>
                                <!-- Nút Hủy -->
                                <button class="btn btn-danger btn-sm" onclick="processOrder(this, <?php echo $row['ID_HoaDon']; ?>, 'cancel')" title="Hủy">
                                    <i class="fa fa-trash"></i> Hủy
                                </button>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo '<tr id="empty-row"><td colspan="8" class="text-center text-muted py-4">Hiện tại không có đơn hàng mới nào.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- CONTAINER THÔNG BÁO (TOAST) -->
<div id="toast-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;"></div>

<!-- SCRIPT PUSHER & AJAX -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    // Hàm hiển thị thông báo
    function showToast(message) {
        var toastHtml = `
            <div class="toast show" role="alert" style="min-width: 250px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-left: 5px solid #28a745; margin-bottom: 10px; animation: slideIn 0.3s;">
              <div class="toast-body" style="padding: 15px; font-weight: 500; display:flex; align-items:center;">
                <i class="fa fa-bell text-success mr-2" style="font-size:1.2rem;"></i> ${message}
              </div>
            </div>
        `;
        $('#toast-container').append(toastHtml);
        setTimeout(function() {
            $('#toast-container .toast:first-child').fadeOut(500, function(){ $(this).remove(); });
        }, 5000);
    }

    document.addEventListener("DOMContentLoaded", function() {
        // --- CẤU HÌNH PUSHER (KEY CỦA BẠN) ---
        var pusher = new Pusher('fb57515dc5839464adb0', { cluster: 'ap1' });

        pusher.connection.bind('state_change', function(states) {
            $('#connection-status').text('• ' + states.current.toUpperCase());
            if (states.current === 'connected') {
                $('#connection-status').removeClass('badge-secondary').addClass('badge-success');
            } else {
                $('#connection-status').removeClass('badge-success').addClass('badge-danger');
            }
        });

        var channel = pusher.subscribe('don-hang-channel');
        
        // --- SỰ KIỆN NHẬN ĐƠN MỚI ---
        channel.bind('don-hang-moi', function(data) {
            // 1. Phát âm thanh
            var audio = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-software-interface-start-2574.mp3');
            audio.play().catch(e => {});
            
            // 2. Hiện thông báo
            showToast("Có đơn hàng mới!");

            // 3. Cập nhật thống kê "Đang xử lý"
            var statProc = document.getElementById('stat-processing');
            if(statProc) {
                var currentVal = parseInt(statProc.innerText.replace(/,/g, ''));
                statProc.innerText = currentVal + 1;
                statProc.style.color = 'red'; // Nháy màu
                setTimeout(() => { statProc.style.color = ''; }, 1000);
            }

            // 4. Chèn dòng mới vào bảng (VỚI ĐẦY ĐỦ THÔNG TIN)
            var tbody = document.getElementById('dashboard-table-body');
            var emptyRow = document.getElementById('empty-row');
            if(emptyRow) emptyRow.remove();

            var newRowHTML = `
                <tr id="dashboard-row-${data.id_don}" class="table-success" style="animation: highlight 2s;">
                    <td class="font-weight-bold text-primary">#${data.id_don} <span class="badge badge-danger">New</span></td>
                    <td>${data.id_khach}</td> <!-- Hiển thị đúng ID khách -->
                    <td>${data.sdt}</td> <!-- Hiển thị đúng SĐT -->
                    <td class="font-weight-bold text-danger">${data.tong_tien}</td> <!-- Hiển thị tiền có 'đ' -->
                    <td><small>${data.diachi}</small></td> <!-- Hiển thị đúng Địa chỉ -->
                    
                    <!-- Dữ liệu thời gian đầy đủ từ Pusher -->
                    <td>${data.thoi_gian}</td> 
                    
                    <td><span class="badge badge-warning px-2 py-1">Mới đặt</span></td>
                    <td>
                        <button class="btn btn-info btn-sm" onclick="processOrder(this, ${data.id_don}, 'confirm')" title="Duyệt"><i class="fa fa-check"></i> Duyệt</button>
                        <button class="btn btn-danger btn-sm" onclick="processOrder(this, ${data.id_don}, 'cancel')" title="Hủy"><i class="fa fa-trash"></i> Hủy</button>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML('afterbegin', newRowHTML);
        });
    });

    // --- HÀM TỰ ĐỘNG LẤY ĐƠN HÀNG TIẾP THEO ---
    function loadNextOrder() {
        // Gọi lại chính file này nhưng kèm tham số ajax
        fetch('views/dashboard.php?ajax_next_order=1')
        .then(response => response.json())
        .then(res => {
            if (res.found) {
                var d = res.data;
                var tbody = document.getElementById('dashboard-table-body');
                
                // HTML cho dòng mới (được bù vào dưới cùng)
                var nextRowHTML = `
                    <tr id="dashboard-row-${d.id}" style="animation: highlight 2s;">
                        <td class="font-weight-bold text-primary">#${d.id}</td>
                        <td>${d.khach}</td>
                        <td>${d.sdt}</td>
                        <td class="font-weight-bold text-danger">${d.tien}</td>
                        <td><small>${d.diachi}</small></td>
                        
                        <!-- Thời gian đầy đủ từ AJAX -->
                        <td>${d.time}</td>
                        
                        <td><span class="badge badge-warning px-2 py-1">Mới đặt</span></td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="processOrder(this, ${d.id}, 'confirm')" title="Duyệt"><i class="fa fa-check"></i> Duyệt</button>
                            <button class="btn btn-danger btn-sm" onclick="processOrder(this, ${d.id}, 'cancel')" title="Hủy"><i class="fa fa-trash"></i> Hủy</button>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', nextRowHTML);
            }
        })
        .catch(err => console.log('Không có đơn tiếp theo'));
    }

    // --- HÀM XỬ LÝ DUYỆT / HỦY ---
    function processOrder(btn, id, action) {
        var row = document.getElementById('dashboard-row-' + id);
        var actionText = (action === 'confirm') ? "Duyệt" : "HỦY";

        if (confirm("Bạn chắc chắn muốn " + actionText + " đơn hàng #" + id + "?")) {
            btn.disabled = true;
            btn.innerHTML = '...';

            fetch('views/actionOrder.php?id=' + id + '&action=' + action + '&ajax=1')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Cập nhật thống kê
                    if (action === 'cancel') {
                        // Nếu hủy: Giảm Đang xử lý, Tăng Đơn hủy
                        var statProc = document.getElementById('stat-processing');
                        if(statProc) statProc.innerText = Math.max(0, parseInt(statProc.innerText) - 1);
                        
                        var statCancel = document.getElementById('stat-cancelled');
                        if(statCancel) statCancel.innerText = parseInt(statCancel.innerText) + 1;
                    } 
                    
                    // Hiệu ứng xóa dòng mượt mà
                    row.style.transition = "opacity 0.5s";
                    row.style.opacity = "0";
                    setTimeout(function() {
                        row.remove();
                        // Kiểm tra nếu hết dòng thì hiện thông báo trống
                        var tbody = document.getElementById('dashboard-table-body');
                        if (tbody.children.length === 0) {
                            tbody.innerHTML = '<tr id="empty-row"><td colspan="8" class="text-center text-muted py-4">Hiện tại không có đơn hàng mới nào.</td></tr>';
                        }
                        
                        // [QUAN TRỌNG] Tự động tải đơn hàng tiếp theo để lấp vào chỗ trống
                        loadNextOrder();
                        
                    }, 500);
                    
                    showToast("Đã " + actionText + " đơn hàng thành công!");
                } else {
                    alert('Lỗi: ' + (data.message || 'Có lỗi xảy ra'));
                    btn.disabled = false;
                    btn.innerHTML = (action === 'confirm') ? '<i class="fa fa-check"></i> Duyệt' : '<i class="fa fa-trash"></i> Hủy';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Lỗi kết nối server.');
                btn.disabled = false;
                btn.innerHTML = (action === 'confirm') ? '<i class="fa fa-check"></i> Duyệt' : '<i class="fa fa-trash"></i> Hủy';
            });
        }
    }
</script>

<style>
    @keyframes highlight {
        from { background-color: #d4edda; }
        to { background-color: transparent; }
    }
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
<?php
// Gọi file helper cũ để test hàm gửi
include("pusher_helper.php");

$message = "";

// XỬ LÝ GỬI TIN (PHP)
if (isset($_POST['send_test'])) {
    $data_test = array(
        'message' => 'Test thành công lúc: ' . date('H:i:s'),
        'id_don' => rand(100, 999),
        'khach_hang' => 'Admin Test',
        'tong_tien' => '500,000 đ',
        'thoi_gian' => date('H:i d/m/Y')
    );
    
    // Gọi hàm gửi
    push_to_pusher($data_test);
    $message = "Đã gửi tín hiệu! Hãy nhìn xuống dưới xem có hiện không.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Test Pusher Connection</title>
    <!-- Nhúng jQuery và Pusher -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box { padding: 20px; border: 1px solid #ccc; margin-top: 20px; }
        #log { background: #f0f0f0; padding: 10px; min-height: 100px; border: 1px dashed #999; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Kiểm tra kết nối Real-time (Pusher)</h1>
    
    <div class="box">
        <h3>1. Phần Gửi (PHP)</h3>
        <form method="POST">
            <button type="submit" name="send_test" style="padding: 10px 20px; cursor: pointer;">
                BẤM NÚT NÀY ĐỂ GỬI TÍN HIỆU
            </button>
        </form>
        <p style="color: blue"><?php echo $message; ?></p>
    </div>

    <div class="box">
        <h3>2. Phần Nhận (JavaScript)</h3>
        <p>Trạng thái kết nối: <span id="status">Đang kết nối...</span></p>
        <div id="log">Chờ tín hiệu...</div>
    </div>

    <script>
        // --- CẤU HÌNH (THAY KEY CỦA BẠN VÀO ĐÂY) ---
        // Lưu ý: Key phải giống hệt trong file pusher_helper.php
        var app_key = 'fb57515dc5839464adb0'; 
        var cluster = 'ap1';      
        // --------------------------------------------

        // Bật log chi tiết ra Console để soi lỗi
        Pusher.logToConsole = true;

        var pusher = new Pusher(app_key, {
            cluster: cluster
        });

        // Kiểm tra trạng thái kết nối
        pusher.connection.bind('state_change', function(states) {
            var statusText = states.current;
            $('#status').text(statusText);
            
            if (statusText === 'connected') {
                $('#status').addClass('success').removeClass('error');
                $('#log').append('<div>✅ Đã kết nối thành công đến Pusher Server!</div>');
            } else if (statusText === 'failed' || statusText === 'unavailable') {
                $('#status').addClass('error');
                $('#log').append('<div class="error">❌ Lỗi kết nối! Kiểm tra lại Key hoặc Cluster.</div>');
            }
        });

        // Đăng ký kênh
        var channel = pusher.subscribe('don-hang-channel');

        // Lắng nghe sự kiện
        channel.bind('don-hang-moi', function(data) {
            console.log("Đã nhận dữ liệu:", data);
            
            var html = '<div class="success">🔔 NHẬN ĐƯỢC TÍN HIỆU:</div>';
            html += '<div>- Lời nhắn: ' + data.message + '</div>';
            html += '<div>- Khách: ' + data.khach_hang + '</div>';
            html += '<div>- Tiền: ' + data.tong_tien + '</div>';
            html += '<hr>';
            
            $('#log').prepend(html);
        });

        // In ra console để chắc chắn code JS đang chạy
        console.log("Script Test Pusher đang chạy...");
    </script>
</body>
</html>
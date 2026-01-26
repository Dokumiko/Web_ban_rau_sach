<?php
// Hàm gửi thông báo qua Pusher API (Đã sửa lỗi cấu trúc JSON)
function push_to_pusher($data) {
    // --- THÔNG TIN CỦA BẠN ---
    $app_id = '2098483';
    $key = 'fb57515dc5839464adb0';
    $secret = '2023209d312f0be53d70';
    $cluster = 'ap1';
    // -------------------------

    $channel_name = 'don-hang-channel'; 
    $event_name = 'don-hang-moi';     

    // BƯỚC 1: Chuẩn bị nội dung tin nhắn (Phải là một chuỗi String JSON)
    $data_string = json_encode($data, JSON_UNESCAPED_UNICODE);

    // BƯỚC 2: Gói dữ liệu theo đúng chuẩn Pusher yêu cầu
    // Bắt buộc phải có 3 tham số: name, channel, data
    $wrapper = array(
        'name' => $event_name,
        'channel' => $channel_name,
        'data' => $data_string
    );

    // BƯỚC 3: Encode gói dữ liệu này để gửi đi
    $body = json_encode($wrapper);

    // --- Tạo chữ ký bảo mật (Giữ nguyên logic cũ) ---
    $auth_timestamp = time();
    $auth_version = '1.0';

    $string_to_sign = "POST\n/apps/$app_id/events\nauth_key=$key&auth_timestamp=$auth_timestamp&auth_version=$auth_version&body_md5=" . md5($body);
    $auth_signature = hash_hmac('sha256', $string_to_sign, $secret);

    $url = "https://api-$cluster.pusher.com/apps/$app_id/events?auth_key=$key&auth_timestamp=$auth_timestamp&auth_version=$auth_version&body_md5=" . md5($body) . "&auth_signature=$auth_signature";

    // --- Gửi cURL ---
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Tắt kiểm tra SSL để chạy trên XAMPP
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error_msg = curl_error($ch);
    curl_close($ch);

    // --- GHI LOG ---
    $log_message = "[" . date('Y-m-d H:i:s') . "] Đơn #" . $data['id_don'] . " - ";
    if ($http_code == 200) {
        $log_message .= "✅ THÀNH CÔNG! (HTTP 200)\n";
    } else {
        $log_message .= "❌ THẤT BẠI! HTTP Code: $http_code. Phản hồi: $result\n";
    }
    file_put_contents(__DIR__ . '/pusher_log.txt', $log_message, FILE_APPEND);
}
?>
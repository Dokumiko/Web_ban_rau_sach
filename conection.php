<?php
$mysqli = new mysqli("127.0.0.1","root","","banthucpham");
// Check connection
if ($mysqli -> connect_errno) {
  echo "Kết nối thất bại: " . $mysqli -> connect_error;
  exit();
}
?>
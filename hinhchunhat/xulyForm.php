<?php
// Hiển thị lỗi khi code sai — giúp debug dễ hơn
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy dữ liệu từ form nếu có
$cd = isset($_POST['cd']) ? (float)$_POST['cd'] : 0;
$cr = isset($_POST['cr']) ? (float)$_POST['cr'] : 0;

// Khởi tạo $dt
$dt = 0;

// Chỉ tính khi người dùng submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dt = $cd * $cr;
}
?>

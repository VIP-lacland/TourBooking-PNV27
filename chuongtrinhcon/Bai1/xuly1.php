<?php 
    function ktChanLe($number) {
        if ($number % 2 == 0) {
            return "Đây là số chẳn";
        } else {
            return "Đây là số lẻ";
        }
    }
 

//     if (isset($_POST['so'])) {        // ✅ Chỉ chạy khi người dùng đã nhập và bấm OK
//     $so = $_POST['so'];
//     if ($so % 2 == 0) {
//         echo "Số chẵn";
//     } else {
//         echo "Số lẻ";
//     }
// }
?>
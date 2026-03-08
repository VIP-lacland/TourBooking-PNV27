<?php 

function tinhDienTich($a , $b) {
    $dt = 0;
    $dt = $a * $b;
    return $dt;
}

$cd = $_POST['cd'];
$cr = $_POST['cr'];

$kq = tinhDienTich($cd, $cr);

?>
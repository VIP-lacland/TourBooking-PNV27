<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra chẳn lẻ</title>
</head>
<body>
    <h1>Chương trình kiểm tra tính chẳn lẻ</h1>
    <form action="./xuly1.php" method="post">
        <input type="text" name="num"  placeholder="Nhập số" value="<?php echo $number ?>">
        <input type="submit" value="OK"> 
        <br><br>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "Kết quả: " . $result;
    }
?>
</body>
</html>
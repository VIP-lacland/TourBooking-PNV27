<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        include "./xulyformFunction.php";
    ?>
<form method="post">
    <input type="text" name="cd" placeholder="Chiều dài" value="<?php echo $cd ?> ">
    <input type="text" name="cr" placeholder="Chiều rộng" value="<?php echo $cr ?>">
    <input type="text" name="dt" value="<?php echo $kq ?>">
    <input type="submit" value="Submit">
</form>
</body>
</html>
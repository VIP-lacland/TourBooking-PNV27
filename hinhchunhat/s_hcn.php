<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hình Chữ Nhật</title>
</head>
<body>
    <?php include "./hinhchunhat/xulyForm.php" ?>
    <form action="" method="post">
    <input type="text" name="cd" value="<?php echo $cd ?? ''; ?>">
    <input type="text" name="cr" value="<?php echo $cr ?? ''; ?>">
    <input type="text" name="dt" value="<?php echo $dt ?? ''; ?>">
    <input type="submit" value="Tính">
    </form>
</body>
</html>
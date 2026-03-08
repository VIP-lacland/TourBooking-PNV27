<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $so_a = $_POST['Heso_a'];

        if (!is_numeric($so_a)) {
            if($so_a % 3 == 0) {
                echo "Hệ số a is divisible by 3";
            } else {
                echo "he so a is not divisible by 3.";
            }
        } else {
            echo "Please enter a valid number for he so a";
        }
}
?>
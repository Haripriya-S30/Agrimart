<?php
include "db.php"; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $farmer_name   = mysqli_real_escape_string($conn, $_POST['farmer_name']);
    $village       = mysqli_real_escape_string($conn, $_POST['village']);
    $mobile        = mysqli_real_escape_string($conn, $_POST['mobile']);
    $farming_type  = mysqli_real_escape_string($conn, $_POST['farming_type']);
    $product_name  = mysqli_real_escape_string($conn, $_POST['product_name']);
    $quantity      = floatval($_POST['quantity']);
    $unit          = mysqli_real_escape_string($conn, $_POST['unit']);
    $price         = floatval($_POST['price']);

    if ($quantity <= 0 || $price <= 0) {
        echo "<script>alert('Quantity and Price must be greater than 0'); window.history.back();</script>";
        exit();
    }

    $sql = "INSERT INTO farmers1 (farmer_name, village, mobile, farming_type, product_name, quantity, unit, price)
            VALUES ('$farmer_name', '$village', '$mobile', '$farming_type', '$product_name', $quantity, '$unit', $price)";

    if ($conn->query($sql) === TRUE) {
        header("Location: view.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>

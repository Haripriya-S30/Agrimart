<?php
include "db.php"; // Database connection

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch current farmer data
$sql = "SELECT * FROM farmers1 WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
    echo "Farmer not found!";
    exit();
}

$farmer = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $farmer_name = mysqli_real_escape_string($conn, $_POST['farmer_name']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $farming_type = mysqli_real_escape_string($conn, $_POST['farming_type']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $quantity = floatval($_POST['quantity']);
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $price = floatval($_POST['price']);

    $update_sql = "UPDATE farmers1 SET 
        farmer_name='$farmer_name',
        village='$village',
        mobile='$mobile',
        farming_type='$farming_type',
        product_name='$product_name',
        quantity=$quantity,
        unit='$unit',
        price=$price
        WHERE id=$id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: view.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Farmer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 400px;
            padding: 30px;
            border-radius: 15px;
            background-color: #fff;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #6dd5fa, #2980b9);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
        }
        input[type="submit"]:hover {
            background: linear-gradient(to right, #2980b9, #6dd5fa);
        }
        .view-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Farmer</h2>
    <form method="POST">
        <input type="text" name="farmer_name" value="<?= htmlspecialchars($farmer['farmer_name']); ?>" placeholder="Farmer Name" required>
        <input type="text" name="village" value="<?= htmlspecialchars($farmer['village']); ?>" placeholder="Village" required>
        <input type="text" name="mobile" value="<?= htmlspecialchars($farmer['mobile']); ?>" placeholder="Mobile Number" required>

        <select name="farming_type" required>
            <option value="">Select Farming Type</option>
            <option value="Crop" <?= $farmer['farming_type'] == 'Crop' ? 'selected' : ''; ?>>Crop</option>
            <option value="Dairy" <?= $farmer['farming_type'] == 'Dairy' ? 'selected' : ''; ?>>Dairy</option>
            <option value="Poultry" <?= $farmer['farming_type'] == 'Poultry' ? 'selected' : ''; ?>>Poultry</option>
            <option value="Fruits" <?= $farmer['farming_type'] == 'Fruits' ? 'selected' : ''; ?>>Fruits</option>
            <option value="Vegetables" <?= $farmer['farming_type'] == 'Vegetables' ? 'selected' : ''; ?>>Vegetables</option>
        </select>

        <input type="text" name="product_name" value="<?= htmlspecialchars($farmer['product_name']); ?>" placeholder="Product Name" required>
        <input type="number" step="0.01" name="quantity" value="<?= $farmer['quantity']; ?>" placeholder="Quantity" required>

        <select name="unit" required>
            <option value="">Select Unit</option>
            <option value="kg" <?= $farmer['unit'] == 'kg' ? 'selected' : ''; ?>>kg</option>
            <option value="litre" <?= $farmer['unit'] == 'litre' ? 'selected' : ''; ?>>litre</option>
            <option value="dozen" <?= $farmer['unit'] == 'dozen' ? 'selected' : ''; ?>>dozen</option>
            <option value="packet" <?= $farmer['unit'] == 'packet' ? 'selected' : ''; ?>>packet</option>
            <option value="piece" <?= $farmer['unit'] == 'piece' ? 'selected' : ''; ?>>piece</option>
        </select>

        <input type="number" step="0.01" name="price" value="<?= $farmer['price']; ?>" placeholder="Price per unit" required>
        <input type="submit" value="Update Farmer">
    </form>

    <a href="view.php" class="view-link">Back to Farmers List</a>
</div>

</body>
</html>

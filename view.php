<?php
include "db.php"; // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers Records</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #2980b9;
            color: #fff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Action Buttons */
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            color: #fff;
            font-weight: 500;
            transition: 0.3s;
        }
        .edit-btn {
            background-color: #27ae60;
        }
        .edit-btn:hover {
            background-color: #219150;
        }
        .delete-btn {
            background-color: #c0392b;
        }
        .delete-btn:hover {
            background-color: #a83224;
        }

        /* Add New Button */
        .add-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #2980b9;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .add-btn:hover {
            background-color: #2471a3;
        }

        /* Responsive Table */
        @media screen and (max-width: 768px) {
            table, tr, td, th {
                display: block;
            }
            tr { margin-bottom: 15px; }
            td, th {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            td::before, th::before {
                position: absolute;
                left: 15px;
                width: 45%;
                white-space: nowrap;
                font-weight: 600;
                text-align: left;
            }
            td:nth-of-type(1)::before { content: "ID"; }
            td:nth-of-type(2)::before { content: "Name"; }
            td:nth-of-type(3)::before { content: "Village"; }
            td:nth-of-type(4)::before { content: "Mobile"; }
            td:nth-of-type(5)::before { content: "Farming Type"; }
            td:nth-of-type(6)::before { content: "Product Name"; }
            td:nth-of-type(7)::before { content: "Quantity"; }
            td:nth-of-type(8)::before { content: "Unit"; }
            td:nth-of-type(9)::before { content: "Price"; }
            td:nth-of-type(10)::before { content: "Actions"; }
            th { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Farmers Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Village</th>
            <th>Mobile</th>
            <th>Farming Type</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Unit</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php
        $sql = "SELECT * FROM farmers1 ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['farmer_name']}</td>";
                echo "<td>{$row['village']}</td>";
                echo "<td>{$row['mobile']}</td>";
                echo "<td>{$row['farming_type']}</td>";
                echo "<td>{$row['product_name']}</td>";
                echo "<td>{$row['quantity']}</td>";
                echo "<td>{$row['unit']}</td>";
                echo "<td>{$row['price']}</td>";
                echo "<td>
                        <a href='update.php?id={$row['id']}' class='btn edit-btn'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this farmer?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='10'>No records found</td></tr>";
        }
        ?>
    </table>

    <a href="index.html" class="add-btn">Add New Farmer</a>
</div>

</body>
</html>

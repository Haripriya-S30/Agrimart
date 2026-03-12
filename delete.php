<?php
include "db.php";

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = intval($_GET['id']);

// Delete record
$sql = "DELETE FROM farmers1 WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    // Redirect back to the list after successful deletion
    header("Location: view.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}
?>

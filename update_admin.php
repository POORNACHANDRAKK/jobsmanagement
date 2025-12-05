<?php
include 'connect.php';

// Update admin name to Lanchan
$stmt = $conn->prepare("UPDATE admin SET name = ? WHERE id = 1");
$adminName = "Lanchan";
$stmt->bind_param("s", $adminName);

if ($stmt->execute()) {
    echo "Admin name updated to Lanchan successfully!";
} else {
    echo "Error updating admin name: " . $conn->error;
}

$conn->close();
?>
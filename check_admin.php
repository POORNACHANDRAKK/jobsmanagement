<?php
include 'connect.php';

// Update admin name to Lanchan
$stmt = $conn->prepare("UPDATE admin SET name = ? WHERE id = 1");
$adminName = "Lanchan";
$stmt->bind_param("s", $adminName);

if ($stmt->execute()) {
    echo "<h3>Admin name updated to Lanchan successfully!</h3>";
} else {
    echo "Error updating admin name: " . $conn->error;
}

// Show updated admin details
$stmt = $conn->prepare("SELECT id, name, email FROM admin");
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Updated Admin Details:</h3>";
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . "<br>";
    echo "Name: " . $row['name'] . "<br>";
    echo "Email: " . $row['email'] . "<br><br>";
}

$conn->close();
?>
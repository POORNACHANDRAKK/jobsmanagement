<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $newPassword = $_POST['newPassword'];
    
    $updated = false;
    
    // Update admin
    $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $newPassword, $email);
    $stmt->execute();
    if ($stmt->affected_rows > 0) $updated = true;
    
    // Update employer
    if (!$updated) {
        $stmt = $conn->prepare("UPDATE employer SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $newPassword, $email);
        $stmt->execute();
        if ($stmt->affected_rows > 0) $updated = true;
    }
    
    // Update seeker
    if (!$updated) {
        $stmt = $conn->prepare("UPDATE seeker SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $newPassword, $email);
        $stmt->execute();
        if ($stmt->affected_rows > 0) $updated = true;
    }
    
    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Password changed successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Email not found!']);
    }
}
?>
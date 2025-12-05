<?php
include 'connect.php';

$token = isset($_GET['token']) ? $_GET['token'] : '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } else {
        // Verify token
        $stmt = $conn->prepare("SELECT email, user_type, user_id FROM password_resets WHERE token = ? AND expires_at > NOW()");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $email = $row['email'];
            $userType = $row['user_type'];
            $userId = $row['user_id'];
            
            // Update password in appropriate table
            $table = $userType;
            $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $password, $userId);
            
            if ($stmt->execute()) {
                // Delete used token
                $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $stmt->bind_param("s", $token);
                $stmt->execute();
                
                $success = 'Password updated successfully! You can now login with your new password.';
            } else {
                $error = 'Error updating password!';
            }
        } else {
            $error = 'Invalid or expired token!';
        }
    }
}

// Verify token for GET request
if ($token && $_SERVER['REQUEST_METHOD'] == 'GET') {
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $error = 'Invalid or expired token!';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password - JobsConnect</title>
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .reset-container { max-width: 400px; margin: 100px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .form-control { margin-bottom: 15px; }
        .alert { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="reset-container">
            <h3 class="text-center mb-4">Reset Password</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <div class="text-center">
                    <a href="index.php" class="btn btn-primary">Go to Login</a>
                </div>
            <?php elseif ($token && !$error): ?>
                <form method="POST">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="form-group">
                        <label>New Password:</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm Password:</label>
                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Update Password</button>
                </form>
            <?php else: ?>
                <div class="text-center">
                    <p>Invalid or missing token.</p>
                    <a href="index.php" class="btn btn-primary">Go to Login</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
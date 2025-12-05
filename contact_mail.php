<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userName = filter_var($_POST['userName'], FILTER_SANITIZE_STRING);
    $userEmail = filter_var($_POST['userEmail'], FILTER_SANITIZE_EMAIL);
    $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
    $content = filter_var($_POST['content'], FILTER_SANITIZE_STRING);
    
    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact.php?msg=invalid_email');
        exit;
    }
    
    $to = "info@jobsconnect.com";
    $headers = "From: " . $userEmail . "\r\n";
    $headers .= "Reply-To: " . $userEmail . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $message = "<h3>Contact Form Submission</h3>";
    $message .= "<p><strong>Name:</strong> " . htmlspecialchars($userName) . "</p>";
    $message .= "<p><strong>Email:</strong> " . htmlspecialchars($userEmail) . "</p>";
    $message .= "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>";
    $message .= "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($content)) . "</p>";
    
    if (mail($to, $subject, $message, $headers)) {
        header('Location: contact.php?msg=success');
    } else {
        header('Location: contact.php?msg=error');
    }
} else {
    header('Location: contact.php');
}
?>
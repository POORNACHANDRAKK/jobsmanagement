<?php
session_start();

if(isset($_GET['id'])){
    $pid = intval($_GET['id']);
    
    if(isset($_SESSION['sid'])){
        include 'connect.php';
        $sid = intval($_SESSION['sid']);
        
        $stmt = $conn->prepare("SELECT * FROM jobsapplied WHERE pid = ? AND sid = ?");
        $stmt->bind_param("ii", $pid, $sid);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
            header('location: index.php?msg=dup');
            die();
        }
        
        // Get job and seeker details for email
        $jobStmt = $conn->prepare("SELECT p.name as job_title, p.desc, e.name as employer_name, e.email as employer_email FROM post p JOIN employer e ON p.eid = e.id WHERE p.id = ?");
        $jobStmt->bind_param("i", $pid);
        $jobStmt->execute();
        $jobResult = $jobStmt->get_result();
        $jobData = $jobResult->fetch_assoc();
        
        $seekerStmt = $conn->prepare("SELECT name, email, qualification, skills FROM seeker WHERE id = ?");
        $seekerStmt->bind_param("i", $sid);
        $seekerStmt->execute();
        $seekerResult = $seekerStmt->get_result();
        $seekerData = $seekerResult->fetch_assoc();
        
        $stmt = $conn->prepare("INSERT INTO jobsapplied (date, pid, sid, status) VALUES (CURRENT_DATE(), ?, ?, 'Applied')");
        $stmt->bind_param("ii", $pid, $sid);
        
        if ($stmt->execute()) {
            // Send email to employer
            $to = $jobData['employer_email'];
            $subject = "New Job Application - " . $jobData['job_title'];
            $headers = "From: noreply@jobsconnect.com\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            $message = "<h3>New Job Application Received</h3>";
            $message .= "<p><strong>Job Title:</strong> " . htmlspecialchars($jobData['job_title']) . "</p>";
            $message .= "<p><strong>Applicant Name:</strong> " . htmlspecialchars($seekerData['name']) . "</p>";
            $message .= "<p><strong>Applicant Email:</strong> " . htmlspecialchars($seekerData['email']) . "</p>";
            $message .= "<p><strong>Qualification:</strong> " . htmlspecialchars($seekerData['qualification']) . "</p>";
            $message .= "<p><strong>Skills:</strong> " . htmlspecialchars($seekerData['skills']) . "</p>";
            $message .= "<p>Please log in to your JobsConnect account to review the application.</p>";
            
            mail($to, $subject, $message, $headers);
            
            // Send confirmation email to seeker
            $seekerTo = $seekerData['email'];
            $seekerSubject = "Application Submitted - " . $jobData['job_title'];
            $seekerMessage = "<h3>Application Submitted Successfully</h3>";
            $seekerMessage .= "<p>Dear " . htmlspecialchars($seekerData['name']) . ",</p>";
            $seekerMessage .= "<p>Your application for <strong>" . htmlspecialchars($jobData['job_title']) . "</strong> has been submitted successfully.</p>";
            $seekerMessage .= "<p><strong>Company:</strong> " . htmlspecialchars($jobData['employer_name']) . "</p>";
            $seekerMessage .= "<p>You will be notified once the employer reviews your application.</p>";
            $seekerMessage .= "<p>Thank you for using JobsConnect!</p>";
            
            mail($seekerTo, $seekerSubject, $seekerMessage, $headers);
            
            header('location: jobs.php?msg=success');
        } else {
            header('location: jobs.php?msg=failed');
        }
    } else {
        header('location: index.php?msg=login');
    }
}
?>
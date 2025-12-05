<?php
session_start();
include 'connect.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    
    // Check if it's an AJAX request
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    
    if(!isset($_POST['email']) || !isset($_POST['password'])){
        $output = json_encode(array('type' => 'error', 'text' => 'Please enter credentials!'));
        die($output);
    }
    
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $output = json_encode(array('type' => 'error', 'text' => 'Please enter a valid email!'));
        die($output);
    }
    
    // Check admin login
    $stmtA = $conn->prepare("SELECT id, name FROM admin WHERE email = ? AND password = ?");
    $stmtA->bind_param("ss", $email, $password);
    $stmtA->execute();
    $resultA = $stmtA->get_result();
    
    if ($resultA->num_rows > 0) {
        $rowA = $resultA->fetch_assoc();
        $_SESSION["aid"] = $rowA["id"];
        $_SESSION["login_admin"] = $rowA["name"];
        if ($isAjax) {
            $output = json_encode(array('type' => 'success', 'text' => 'Login successful'));
            die($output);
        } else {
            header('Location: adminAccount.php');
            exit;
        }
    }
    
    // Check employer login
    $stmtE = $conn->prepare("SELECT id, name FROM employer WHERE email = ? AND password = ?");
    $stmtE->bind_param("ss", $email, $password);
    $stmtE->execute();
    $resultE = $stmtE->get_result();
    
    if ($resultE->num_rows > 0) {
        $rowE = $resultE->fetch_assoc();
        $_SESSION["eid"] = $rowE["id"];
        $_SESSION["login_employer"] = $rowE["name"];
        if ($isAjax) {
            $output = json_encode(array('type' => 'success', 'text' => 'Login successful'));
            die($output);
        } else {
            header('Location: employerAccount.php');
            exit;
        }
    }
    
    // Check seeker login
    $stmtS = $conn->prepare("SELECT id, name FROM seeker WHERE email = ? AND password = ?");
    $stmtS->bind_param("ss", $email, $password);
    $stmtS->execute();
    $resultS = $stmtS->get_result();
    
    if ($resultS->num_rows > 0) {
        $rowS = $resultS->fetch_assoc();
        $_SESSION["sid"] = $rowS["id"];
        $_SESSION["login_user"] = $rowS["name"];
        if ($isAjax) {
            $output = json_encode(array('type' => 'success', 'text' => 'Login successful'));
            die($output);
        } else {
            header('Location: jobs.php');
            exit;
        }
    }
    
    if ($isAjax) {
        $output = json_encode(array('type' => 'error', 'text' => 'Invalid credentials!'));
        die($output);
    } else {
        header('Location: index.php?msg=error');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
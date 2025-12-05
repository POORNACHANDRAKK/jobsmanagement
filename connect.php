<?php
error_reporting(0);
ini_set('display_errors', 0);

$conn = new mysqli("localhost", "root", "", "jobportal");

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Connection failed. Please try again later.");
}

$conn->set_charset("utf8");
?>
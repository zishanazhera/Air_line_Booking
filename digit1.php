<?php
session_start(); 
if (!isset($_COOKIE['code'])) {
    die('Verification code has expired or is not set.');
}
$storedCode = $_COOKIE['code'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enCode = isset($_POST['code']) ? trim($_POST['code']) : '';
    if ($enteredCode === $storedCode) {
        echo "Verification successful! You can now reset your password.";
        header("Location:conform_pass.php");
        } else {
        echo "Invalid verification code. Please try again.";
    }
}
?>

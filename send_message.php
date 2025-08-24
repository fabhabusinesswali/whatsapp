<?php
session_start();
include 'config.php';

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'];
$message = mysqli_real_escape_string($conn, $_POST['message']);

$sql = "INSERT INTO messages (sender_id, receiver_id, message) 
        VALUES ($sender_id, $receiver_id, '$message')";

mysqli_query($conn, $sql);
echo "success";
?> 

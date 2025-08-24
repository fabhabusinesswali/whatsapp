<?php
session_start();
include 'config.php';

$user_id = $_SESSION['user_id'];
$other_user_id = $_GET['user_id'];

$sql = "SELECT * FROM messages 
        WHERE (sender_id = $user_id AND receiver_id = $other_user_id)
        OR (sender_id = $other_user_id AND receiver_id = $user_id)
        ORDER BY sent_time ASC";

$result = mysqli_query($conn, $sql);

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

header('Content-Type: application/json');
echo json_encode($messages);
?> 

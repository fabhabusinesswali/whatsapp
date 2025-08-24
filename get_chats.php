<?php
session_start();
include 'config.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id != $user_id";
$result = mysqli_query($conn, $sql);

$chats = [];
while ($row = mysqli_fetch_assoc($result)) {
    $chats[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'unique_number' => $row['unique_number']
    ];
}

header('Content-Type: application/json');
echo json_encode($chats);
?> 

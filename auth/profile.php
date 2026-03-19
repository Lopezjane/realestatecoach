<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"unauthorized"]);
    exit;
}

$id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$id'");
$user = $result->fetch_assoc();

echo json_encode($user);
?>
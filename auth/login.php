<?php
session_start();
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$pass  = $data['pass'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(["status"=>"success"]);
    } else {
        echo json_encode(["status"=>"wrong"]);
    }
} else {
    echo json_encode(["status"=>"notfound"]);
}
?>
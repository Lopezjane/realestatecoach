<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$fname = $data['fname'];
$lname = $data['lname'];
$email = $data['email'];
$pass  = password_hash($data['pass'], PASSWORD_DEFAULT);

$gender = $data['gender'];
$bdate  = $data['bdate'];
$street = $data['street'];
$city   = $data['city'];
$country= $data['country'];
$phone  = $data['phone'];

$sql = "INSERT INTO users 
(first_name,last_name,email,password,gender,birthdate,street,city,country,phone)
VALUES ('$fname','$lname','$email','$pass','$gender','$bdate','$street','$city','$country','$phone')";

if ($conn->query($sql)) {
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error"]);
}
?>
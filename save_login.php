<?php
header("Content-Type: application/json");
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$type     = mysqli_real_escape_string($conn, $data["type"] ?? "standard");
$email    = mysqli_real_escape_string($conn, trim($data["email"] ?? ""));
$password = trim($data["password"] ?? "");
$action   = mysqli_real_escape_string($conn, $data["action"] ?? "login");

if (!$email || !$password) {
    die(json_encode(["error" => "Email and password required"]));
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO login_records (type, email, password, timestamp, action) 
        VALUES ('$type', '$email', '$hash', NOW(), '$action')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["error" => mysqli_error($conn)]);
}

mysqli_close($conn);
?>
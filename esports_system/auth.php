<?php
session_start();
include "db.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && $password === trim($user['password'])) {

    $_SESSION['user']   = $user['username'];
    $_SESSION['role']   = $user['role'];
    $_SESSION['TeamID'] = $user['TeamID'];

    header("Location: dashboard.php");
    exit();

} else {
    echo "Incorrect username or password";
}

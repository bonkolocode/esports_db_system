<?php
$conn = new mysqli("localhost", "root", "", "esports_org_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

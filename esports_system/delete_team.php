<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$user_stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$user_stmt->bind_param("s", $_SESSION['user']);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

$role = $user['role']; // admin, manager, visitor

if ($role !== 'admin') {
    echo "<p class='text-center mt-5'>Access denied!</p>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "Team not specified!";
    exit();
}
$team_id = $_GET['id'];

$stmt = $conn->prepare("SELECT TeamID, TeamName, Region FROM team WHERE TeamID=?");
$stmt->bind_param("i", $team_id);
$stmt->execute();
$team = $stmt->get_result()->fetch_assoc();

if (!$team) {
    echo "Team not found!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM team WHERE TeamID=?");
    $stmt->bind_param("i", $team_id);
    $stmt->execute();
    header("Location: teams.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Team - Esports System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body { 
    background-color:#0e0e10; 
    color:#fff; 
    font-family: 'Inter', sans-serif; 
}
h2 { 
    font-family: 'Orbitron', sans-serif; 
    margin-bottom: 20px; 
}
.card { 
    background-color:#1a1a1d; 
    border-radius:15px; 
    padding:25px; 
    box-shadow:0 5px 25px rgba(0,0,0,0.35); 
}
.btn { 
    background-color:#1f1f23; 
    border:1px solid #3a3a3a; 
    color:#fff; 
    transition: all 0.3s ease; 
}
.btn:hover { 
    background-color:#2a2a2e; 
    border-color:#fff; 
    color:#fff; 
    transform: translateY(-2px); 
    box-shadow:0 0 20px rgba(255,255,255,0.4); 
}
p { color:#fff; font-weight:500; }
</style>
</head>
<body>
<div class="container mt-5">

<div class="mb-4">
    <a href="teams.php" class="btn">&larr; Back to Teams</a>
</div>

<h2>Delete Team</h2>
<div class="card p-4 text-center">
    <p>Are you sure you want to delete <strong><?php echo $team['TeamName']; ?> (<?php echo $team['Region']; ?>)</strong>?</p>
    <form method="POST">
        <div class="d-flex justify-content-center gap-2">
            <button type="submit" class="btn">Yes, Delete</button>
            <a href="teams.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

</div>
</body>
</html>

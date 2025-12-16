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

$role = $user['role']; 
$user_team = $user['TeamID'];

if ($role === 'visitor') {
    echo "<p class='text-center mt-5'>You do not have permission to access this page.</p>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "Tournament not specified!";
    exit();
}
$tournament_id = $_GET['id'];

$stmt = $conn->prepare("SELECT TournamentID, TournamentName FROM tournament WHERE TournamentID=?");
$stmt->bind_param("i", $tournament_id);
$stmt->execute();
$tournament = $stmt->get_result()->fetch_assoc();

if (!$tournament) {
    echo "Tournament not found!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM tournament WHERE TournamentID=?");
    $stmt->bind_param("i", $tournament_id);
    $stmt->execute();
    header("Location: tournaments.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Tournament - Esports System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body { 
    background-color: #0e0e10; 
    color: #fff; 
    font-family: 'Inter', sans-serif; 
}
h2 { 
    font-family: 'Orbitron', sans-serif; 
    margin-bottom: 20px; 
}
.btn { 
    background-color: #1f1f23; 
    border:1px solid #3a3a3a; 
    color: #fff; 
    transition: all 0.3s ease;
}
.btn:hover { 
    background-color: #2a2a2e; 
    border-color: #fff; 
    color: #fff; 
    transform: translateY(-2px); 
    box-shadow:0 0 20px rgba(255,255,255,0.4);
}
.card { 
    background-color: #1a1a1d; 
}
.confirm-text {
    color: #ffffff;
    margin-bottom: 20px;
    font-weight: 500;
}
</style>
</head>
<body>
<div class="container mt-5">

<div class="mb-4">
    <a href="tournaments.php" class="btn">&larr; Back to Tournaments</a>
</div>

<h2>Delete Tournament</h2>
<div class="card p-4 text-center">
    <p class="confirm-text">Are you sure you want to delete <strong><?php echo htmlspecialchars($tournament['TournamentName']); ?></strong>?</p>
    <form method="POST">
        <div class="d-flex justify-content-center gap-2">
            <button type="submit" class="btn">Yes, Delete</button>
            <a href="tournaments.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

</div>
</body>
</html>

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

function check_team_access($team_id) {
    global $role, $user_team;
    if ($role === 'manager' && $team_id != $user_team) {
        echo "<p class='text-center mt-5'>You can only manage your assigned team.</p>";
        exit();
    }
}

if (!isset($_GET['id'])) {
    echo "Player not specified!";
    exit();
}
$player_id = $_GET['id'];

$stmt = $conn->prepare("SELECT PlayerID, PlayerName, IGN, TeamID FROM player WHERE PlayerID=?");
$stmt->bind_param("i", $player_id);
$stmt->execute();
$player = $stmt->get_result()->fetch_assoc();

if (!$player) {
    echo "Player not found!";
    exit();
}

check_team_access($player['TeamID']);

$deleted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM player WHERE PlayerID=?");
    $stmt->bind_param("i", $player_id);
    $stmt->execute();
    $deleted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Player - Esports System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #0e0e10; 
            color: #fff; 
            font-family: 'Inter', sans-serif; }
        h2 { 
            font-family: 'Orbitron', sans-serif; 
            margin-bottom: 20px; }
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
            color: #ffffff;
            background-color: #1a1a1d; 
        }
        .popup {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #1f1f23;
            color: #ffffff;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0,0,0,0.8);
            font-weight: 500;
            z-index: 9999;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.5s ease;
        }
        .popup.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
<div class="container mt-5">

    <div class="mb-4">
        <a href="players.php" class="btn">&larr; Back to Manage Players</a>
    </div>

    <h2>Delete Player</h2>
    <div class="card p-4 text-center">
        <p>Are you sure you want to delete <strong><?php echo $player['PlayerName']; ?> (<?php echo $player['IGN']; ?>)</strong>?</p>
        <form method="POST">
            <div class="d-flex justify-content-center gap-2">
                <button type="submit" class="btn">Yes, Delete</button>
                <a href="players.php" class="btn">Cancel</a>
            </div>
        </form>

        <?php if($deleted): ?>
        <div class="popup show" id="popup">
            <p>Player deleted successfully!</p>
        </div>
        <script>
            setTimeout(() => { window.location.href = "players.php"; }, 2500);
        </script>
        <?php endif; ?>
    </div>

</div>
</body>
</html>

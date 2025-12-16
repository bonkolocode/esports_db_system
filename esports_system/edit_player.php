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

$stmt = $conn->prepare("SELECT * FROM player WHERE PlayerID=?");
$stmt->bind_param("i", $player_id);
$stmt->execute();
$player = $stmt->get_result()->fetch_assoc();

check_team_access($player['TeamID']);

if (!$player) {
    echo "Player not found!";
    exit();
}

$teams = $conn->query("SELECT TeamID, TeamName FROM team ORDER BY TeamName");
$games = $conn->query("SELECT GameID, Title FROM game ORDER BY Title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['PlayerName'];
    $ign    = $_POST['IGN'];
    $role   = $_POST['Role'];
    $join   = $_POST['JoinDate'];
    $teamid = $_POST['TeamID'] ?: NULL;
    $gameid = $_POST['GameID'] ?: NULL;

    $stmt = $conn->prepare("
        UPDATE player 
        SET PlayerName=?, IGN=?, Role=?, JoinDate=?, TeamID=?, GameID=? 
        WHERE PlayerID=?
    ");
    $stmt->bind_param("ssssiii", $name, $ign, $role, $join, $teamid, $gameid, $player_id);
    $stmt->execute();

    $saved = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Player - Esports System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    body { 
        background-color: #0e0e10; 
        color: #fff; 
        font-family: 'Inter', sans-serif; 
    }
    h2  { 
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
    .form-label {
        color: #ffffff;
    }
    .form-control { 
        background-color: #2a2a2e; 
        color: #fff; 
        border:1px solid #444; 
        transition: all 0.3s ease;
    }
    .form-control:focus { 
        background-color:#2a2a2e; 
        color:#fff; 
        border-color:#fff; 
        box-shadow:none; 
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

    <h2>Edit Player</h2>
    <div class="card p-4">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Player Name</label>
                <input type="text" name="PlayerName" class="form-control" required value="<?php echo htmlspecialchars($player['PlayerName']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">IGN</label>
                <input type="text" name="IGN" class="form-control" required value="<?php echo htmlspecialchars($player['IGN']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <input type="text" name="Role" class="form-control" required value="<?php echo htmlspecialchars($player['Role']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Join Date</label>
                <input type="date" name="JoinDate" class="form-control" required value="<?php echo $player['JoinDate']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Team</label>
                <select name="TeamID" class="form-control">
                    <option value="">-- No Team --</option>
                    <?php while($team = $teams->fetch_assoc()): ?>
                        <option value="<?php echo $team['TeamID']; ?>" <?php if($player['TeamID']==$team['TeamID']) echo 'selected'; ?>>
                            <?php echo $team['TeamName']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Game</label>
                <select name="GameID" class="form-control">
                    <option value="">-- None --</option>
                    <?php while($game = $games->fetch_assoc()): ?>
                        <option value="<?php echo $game['GameID']; ?>" <?php if($player['GameID']==$game['GameID']) echo 'selected'; ?>>
                            <?php echo $game['Title']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>

        <?php if(isset($saved) && $saved): ?>
        <div class="popup" id="popup">
            <p>Player details saved successfully!</p>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('popup');
    if(popup){
        popup.classList.add('show');
        setTimeout(() => { popup.classList.remove('show'); }, 3000);
    }
});
</script>

</body>
</html>

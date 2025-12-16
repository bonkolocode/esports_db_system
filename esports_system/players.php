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

if($_SESSION['role'] == 'manager' && $_SESSION['TeamID'] != NULL){
    $team_id = $_SESSION['TeamID'];
    $players = $conn->query("
        SELECT p.*, t.TeamName, g.Title as GameTitle
        FROM player p
        LEFT JOIN team t ON p.TeamID = t.TeamID
        LEFT JOIN game g ON p.GameID = g.GameID
        WHERE p.TeamID = $team_id
    ");
} else {
    
    $players = $conn->query("
        SELECT p.*, t.TeamName, g.Title as GameTitle
        FROM player p
        LEFT JOIN team t ON p.TeamID = t.TeamID
        LEFT JOIN game g ON p.GameID = g.GameID
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Players - Esports System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #0e0e10;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        .btn {
            background-color: #1f1f23;
            border: 1px solid #3a3a3a;
            color: #ffffff;
        }
        .btn:hover {
            background-color: #2a2a2e;
            border-color: #ffffff;
            color: #ffffff;
        }

        .table {
            background-color: #f5f5f5 !important;
            color: #000000 !important;
            border-color: #cccccc !important;
        }

        .table thead {
            background-color: #e0e0e0 !important;
            color: #000000 !important;
            font-family: 'Orbitron', sans-serif;
        }

        .table th,
        .table td {
            background-color: #f5f5f5 !important;
            border-color: #cccccc !important;
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #fafafa !important;
        }

        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: #f0f0f0 !important;
        }

        .table tbody tr:hover > * {
            background-color: #e8e8e8 !important;
            transition: 0.2s ease;
        }

        a.player-link {
            color: #000000ff;
            font-weight: 600;
            text-decoration: none;
        }

        a.player-link:hover {
            text-decoration: underline;
            color: #201f1fff;
        }

        .action-btns .btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="mb-4 d-flex justify-content-between">
            <a href="dashboard.php" class="btn">&larr; Back to Dashboard</a>
    </div>
        <h2 class="mb-3">Players</h2>
        <?php if($role==='admin' || $role==='manager'): ?>
    <div class="mb-3">
            <a href="add_player.php" class="btn">+ Add Player</a>
    </div>

        <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Player Name</th>
                    <th>IGN</th>
                    <th>Role</th>
                    <th>Join Date</th>
                    <th>Team</th>
                    <th>Game</th>
                <?php if($_SESSION['role'] != 'visitor'): ?>
                        <th>Actions</th>
                <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($player = $players->fetch_assoc()) { ?>
                <tr>
                    <td>
                        <a class="player-link" href="card.php?id=<?php echo $player['PlayerID']; ?>">
                            <?php echo $player['PlayerName']; ?>
                        </a>
                    </td>
                    <td><?php echo $player['IGN']; ?></td>
                    <td><?php echo $player['Role']; ?></td>
                    <td><?php echo $player['JoinDate']; ?></td>
                    <td><?php echo $player['TeamName'] ?? "No Team"; ?></td>
                    <td><?php echo $player['GameTitle'] ?? "Unknown"; ?></td>
                    <?php if(
                        $_SESSION['role'] === 'admin' ||
                        ($_SESSION['role'] === 'manager' && $player['TeamID'] == $user_team)
                            ): ?>
                        <td class="action-btns">
                            <a href="edit_player.php?id=<?php echo $player['PlayerID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_player.php?id=<?php echo $player['PlayerID']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                        <?php elseif($_SESSION['role'] !== 'visitor'): ?>
                        <td></td>
                    <?php endif; ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

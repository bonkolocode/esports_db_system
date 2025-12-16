<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

if (!isset($_GET['id'])) {
    echo "Team not specified!";
    exit();
}
$team_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM team WHERE TeamID=?");
$stmt->bind_param("i", $team_id);
$stmt->execute();
$team_result = $stmt->get_result();
$team = $team_result->fetch_assoc();

if (!$team) {
    echo "Team not found!";
    exit();
}

$stmt2 = $conn->prepare("SELECT * FROM player WHERE TeamID=?");
$stmt2->bind_param("i", $team_id);
$stmt2->execute();
$players_result = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $team['TeamName']; ?> - Esports System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0e0e10;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        h2, h4 {
            font-family: 'Orbitron', sans-serif;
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

        img {
            border-radius: 10px;
        }

        /* Soft-white table styling */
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
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="mb-4 d-flex justify-content-between">
        <a href="dashboard.php" class="btn">&larr; Back to Home</a>
        <div class="d-flex gap-2">
            <a href="teams.php" class="btn">View Teams</a>
            <a href="players.php" class="btn">View Players</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?php 
            $logo_path = "images/" . strtolower($team['TeamName']) . ".png";
            if (file_exists($logo_path)) {
                echo "<img src='$logo_path' class='img-fluid shadow' alt='Team Logo'>";
            } else {
                echo "<div class='bg-secondary text-white text-center p-5 rounded shadow'>No Logo</div>";
            }
            ?>
        </div>
        <div class="col-md-8">
            <h2><?php echo $team['TeamName']; ?></h2>
            <p><strong>Region:</strong> <?php echo $team['Region']; ?></p>
            <p><strong>Founded Year:</strong> <?php echo $team['FoundedYear']; ?></p>

            <h4 class="mt-4">Players</h4>
            <?php if ($players_result->num_rows > 0) { ?>
            <table class="table table-striped table-bordered mt-2">
                <thead>
                    <tr>
                        <th>Player Name</th>
                        <th>IGN</th>
                        <th>Role</th>
                        <th>Join Date</th>
                        <th>Game</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($player = $players_result->fetch_assoc()) { 
                        $game = $conn->query("SELECT Title FROM game WHERE GameID=".$player['GameID'])->fetch_assoc()['Title'];
                    ?>
                    <tr>
                        <td><?php echo $player['PlayerName']; ?></td>
                        <td><?php echo $player['IGN']; ?></td>
                        <td><?php echo $player['Role']; ?></td>
                        <td><?php echo $player['JoinDate']; ?></td>
                        <td><?php echo $game; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
                <p>No players in this team yet.</p>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>

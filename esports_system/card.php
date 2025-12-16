<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

// Get player ID from URL
if (!isset($_GET['id'])) {
    echo "Player not specified!";
    exit();
}
$player_id = $_GET['id'];

// Get player info + team + game
$stmt = $conn->prepare("
    SELECT p.*, t.TeamName, t.TeamID, t.Region, t.FoundedYear, g.Title as GameTitle, g.Genre
    FROM player p
    LEFT JOIN team t ON p.TeamID = t.TeamID
    LEFT JOIN game g ON p.GameID = g.GameID
    WHERE p.PlayerID = ?
");
$stmt->bind_param("i", $player_id);
$stmt->execute();
$player_result = $stmt->get_result();
$player = $player_result->fetch_assoc();

if (!$player) {
    echo "Player not found!";
    exit();
}

// Set team logo path for card background
$logo = "images/" . $player['TeamName'] . ".png"; // keep spaces
if(!file_exists($logo)) {
    $logo = ""; // empty if no logo
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $player['PlayerName']; ?> - Player Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0e0e10;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        .player-card {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(255,255,255,0.2);
            position: relative;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .player-card:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 35px rgba(255,255,255,0.3);
        }

        .player-overlay {
            background: rgba(0,0,0,0.6);
            padding: 25px;
            border-radius: 15px;
        }

        .player-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ffffff;
            margin: 0 auto 20px;
            display: block;
        }

        h3 {
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 10px;
        }

        p {
            font-size: 0.95rem;
            margin-bottom: 6px;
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
    </style>
</head>
<body>

<div class="container">
    <div class="mb-4 d-flex justify-content-between">
        <a href="players.php" class="btn">&larr; Back to Players</a>
    </div>

    <div class="player-card" <?php if($logo) echo "style='background-image: url(\"$logo\");'"; ?>>
        <div class="player-overlay text-center">
            <?php 
            $player_photo = "images/" . strtolower($player['PlayerName']) . ".png";
            if(file_exists($player_photo)) {
                echo "<img src='$player_photo' class='player-photo' alt='Player Photo'>";
            } else {
                echo "<div class='player-photo bg-secondary d-flex align-items-center justify-content-center'>No Photo</div>";
            }
            ?>

            <h3><?php echo $player['PlayerName']; ?> (<?php echo $player['IGN']; ?>)</h3>
            <p><strong>Role:</strong> <?php echo $player['Role']; ?></p>
            <p><strong>Team:</strong> <?php echo $player['TeamName'] ?? "No Team"; ?></p>
            <p><strong>Game:</strong> <?php echo $player['GameTitle'] ?? "Unknown"; ?></p>
            <p><strong>Genre:</strong> <?php echo $player['Genre'] ?? "Unknown"; ?></p>
        </div>
    </div>
</div>

</body>
</html>

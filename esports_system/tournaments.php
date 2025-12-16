<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

// Get all tournaments
$tournaments = $conn->query("
    SELECT t.*, g.Title as GameTitle 
    FROM tournament t
    LEFT JOIN game g ON t.GameID = g.GameID
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tournaments - Esports System</title>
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
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="mb-4">
        <a href="dashboard.php" class="btn">&larr; Back to Home</a>
    </div>

    <h2>Tournaments</h2>
    
        <?php if ($_SESSION['role'] === 'admin'): ?>
    <div class="mb-3">
        <a href="add_tournament.php" class="btn">+ Add Tournament</a>
    </div>
        <?php endif; ?>

    <table class="table table-striped table-bordered mt-3">
        <thead>
            <tr>
                <th>Tournament Name</th>
                <th>Game</th>
                <th>Location</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Teams</th>

                <?php if($_SESSION['role'] !== 'visitor'): ?>
                        <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php while($tour = $tournaments->fetch_assoc()) { 
                
                $tour_id = $tour['TournamentID'];
                $teams_result = $conn->query("
                    SELECT team.TeamName 
                    FROM teamtournament tt
                    JOIN team ON tt.TeamID = team.TeamID
                    WHERE tt.TournamentID = $tour_id
                ");
                $teams = [];
                while($team = $teams_result->fetch_assoc()) {
                    $teams[] = $team['TeamName'];
                }
            ?>
            <tr>
                <td><?php echo $tour['TournamentName']; ?></td>
                <td><?php echo $tour['GameTitle']; ?></td>
                <td><?php echo $tour['Location']; ?></td>
                <td><?php echo $tour['StartDate']; ?></td>
                <td><?php echo $tour['EndDate']; ?></td>
                <td><?php echo implode(", ", $teams); ?></td>

                <?php if($_SESSION['role'] !== 'visitor'): ?>
                    <td>
                        <a href="edit_tournament.php?id=<?php echo $tour['TournamentID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete_tournament.php?id=<?php echo $tour['TournamentID']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                    <?php endif; ?>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

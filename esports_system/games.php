<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$games = $conn->query("SELECT * FROM game");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Games - Esports DB System</title>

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

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-responsive {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="mb-4">
        <a href="dashboard.php" class="btn">&larr; Back to Home</a>
    </div>

    <div class="header-flex">
        <h2>Games</h2>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="add_game.php" class="btn">+ Add Game</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead>
                <tr>
                    <th>Game ID</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Release Year</th>
                    <?php if($_SESSION['role'] !== 'visitor'): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($game = $games->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $game['GameID']; ?></td>
                    <td><?php echo $game['Title']; ?></td>
                    <td><?php echo $game['Genre'] ?? '—'; ?></td>
                    <td><?php echo $game['ReleaseYear'] ?? '—'; ?></td>

                    <?php if($_SESSION['role'] !== 'visitor'): ?>
                    <td>
                        <a href="edit_game.php?id=<?php echo $game['GameID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete_game.php?id=<?php echo $game['GameID']; ?>" class="btn btn-danger btn-sm">Delete</a>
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

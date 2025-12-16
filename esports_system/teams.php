<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

// Fetch teams based on role
if($_SESSION['role'] == 'manager' && $_SESSION['TeamID'] != NULL){
    $team_id = $_SESSION['TeamID'];
    $result = $conn->query("SELECT * FROM team WHERE TeamID = $team_id");
} else {
    $result = $conn->query("SELECT * FROM team");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teams - Esports System</title>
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
            margin-bottom: 20px;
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

        .action-btns .btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">  
        <a href="dashboard.php" class="btn">&larr; Back to Home</a>
    </div>

    <h2>Teams</h2>

        <?php if ($_SESSION['role'] === 'admin'): ?>
    <div class="mb-3">
        <a href="add_team.php" class="btn">+ Add Team</a>
    </div>
        <?php endif; ?>

    <div class="table responsive">    
        <table class="table table-striped table-bordered">
            <thead>
                 <tr>
                    <th>Team ID</th>
                    <th>Team Name</th>
                    <th>Region</th>
                    <th>Founded Year</th>
                    <th>View</th>
                <?php if($_SESSION['role'] != 'visitor'): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php while ($team = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $team['TeamID']; ?></td>
                <td><?php echo $team['TeamName']; ?></td>
                <td><?php echo $team['Region']; ?></td>
                <td><?php echo $team['FoundedYear']; ?></td>
                <td><a href="team.php?id=<?php echo $team['TeamID']; ?>" class="btn btn-sm">View</a></td>
                <?php if($_SESSION['role'] != 'visitor'): ?>
                <td class="action-btns">
                    <a href="edit_team.php?id=<?php echo $team['TeamID']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_team.php?id=<?php echo $team['TeamID']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>

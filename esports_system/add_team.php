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

// Only allow admin
if($role != 'admin') {
    echo "Access denied!";
    exit();
}

// Handle form submission
$added = false;
if(isset($_POST['submit'])) {
    $team_name = $_POST['TeamName'];
    $region = $_POST['Region'];
    $founded_year = $_POST['FoundedYear'];

    $stmt = $conn->prepare("INSERT INTO team (TeamName, Region, FoundedYear) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $team_name, $region, $founded_year);
    $stmt->execute();

    $added = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Team - Esports System</title>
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
        letter-spacing: 1px; 
        margin-bottom: 20px;
    }
    .btn { 
        background-color: #1f1f23; 
        border: 1px solid #3a3a3a; 
        color: #fff; 
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn:hover { 
        background-color: #2a2a2e; 
        border-color: #fff; 
        color: #fff; 
        transform: translateY(-2px); 
        box-shadow: 0 0 20px rgba(255,255,255,0.4);
    }
    .card { 
        background-color: #1a1a1d; 
        border-radius: 15px; 
        padding: 25px; 
        box-shadow: 0 5px 25px rgba(0,0,0,0.35);
        transition: all 0.3s ease;
    }
    .card:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 8px 30px rgba(255,255,255,0.2);
    }
    .form-label { 
        color: #fff; 
    }
    input, select { 
        background-color: #2a2a2e; 
        color: #fff; 
        border: 1px solid #3a3a3a; 
        transition: all 0.3s ease;
    }
    input:focus, select:focus { 
        background-color: #2a2a2e; 
        color: #fff; 
        border-color: #fff; 
        box-shadow: none; 
    }
    .popup {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #1f1f23;
        color: #fff;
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
    <a href="teams.php" class="btn mb-4">&larr; Back to Teams</a>
    <h2>Add Team</h2>
    <div class="card mt-3">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Team Name</label>
                <input type="text" name="TeamName" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Region</label>
                <input type="text" name="Region" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Founded Year</label>
                <input type="number" name="FoundedYear" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn w-100">Add Team</button>
        </form>
        <?php if($added): ?>
            <div class="popup show" id="popup">
                <p>Team added successfully!</p>
            </div>
            <script>
                setTimeout(() => { window.location.href = "teams.php"; }, 2500);
            </script>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

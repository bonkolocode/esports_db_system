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

if ($role !== 'admin') {
    echo "<p class='text-center mt-5'>Access denied!</p>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "Team not specified!";
    exit();
}
$team_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM team WHERE TeamID=?");
$stmt->bind_param("i", $team_id);
$stmt->execute();
$team = $stmt->get_result()->fetch_assoc();

if (!$team) {
    echo "Team not found!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_name = $_POST['TeamName'];
    $region = $_POST['Region'];
    $founded_year = $_POST['FoundedYear'];

    $stmt = $conn->prepare("UPDATE team SET TeamName=?, Region=?, FoundedYear=? WHERE TeamID=?");
    $stmt->bind_param("ssii", $team_name, $region, $founded_year, $team_id);
    $stmt->execute();

    $saved = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Team - Esports System</title>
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
    <a href="teams.php" class="btn">&larr; Back to Teams</a>
</div>

<h2>Edit Team</h2>
<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Team Name</label>
            <input type="text" name="TeamName" class="form-control" required value="<?php echo htmlspecialchars($team['TeamName']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Region</label>
            <input type="text" name="Region" class="form-control" required value="<?php echo htmlspecialchars($team['Region']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Founded Year</label>
            <input type="number" name="FoundedYear" class="form-control" required value="<?php echo $team['FoundedYear']; ?>">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn">Save Changes</button>
        </div>

    </form>

    <?php if(isset($saved) && $saved): ?>
    <div class="popup" id="popup">
        <p>Team details saved successfully!</p>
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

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

if ($user['role'] === 'visitor') {
    echo "<p class='text-center mt-5'>Access denied.</p>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "Tournament not specified!";
    exit();
}
$tournament_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM tournament WHERE TournamentID=?");
$stmt->bind_param("i", $tournament_id);
$stmt->execute();
$tournament = $stmt->get_result()->fetch_assoc();

if (!$tournament) {
    echo "Tournament not found!";
    exit();
}

$games = $conn->query("SELECT GameID, Title FROM game ORDER BY Title");
$teams = $conn->query("SELECT TeamID, TeamName FROM team ORDER BY TeamName");

$selectedTeams = [];
$team_stmt = $conn->prepare("
    SELECT TeamID 
    FROM teamtournament 
    WHERE TournamentID = ?
");
$team_stmt->bind_param("i", $tournament_id);
$team_stmt->execute();
$result = $team_stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $selectedTeams[] = $row['TeamID'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['TournamentName'];
    $game  = $_POST['GameID'] ?: NULL;
    $start = $_POST['StartDate'];
    $end   = $_POST['EndDate'];

    $stmt = $conn->prepare("
        UPDATE tournament 
        SET TournamentName=?, GameID=?, StartDate=?, EndDate=? 
        WHERE TournamentID=?
    ");
    $stmt->bind_param("sissi", $name, $game, $start, $end, $tournament_id);
    $stmt->execute();

    $del = $conn->prepare("DELETE FROM teamtournament WHERE TournamentID=?");
    $del->bind_param("i", $tournament_id);
    $del->execute();

    if (!empty($_POST['teams'])) {
        $ins = $conn->prepare("
            INSERT INTO teamtournament (TournamentID, TeamID)
            VALUES (?,?)
        ");
        foreach ($_POST['teams'] as $team_id) {
            $ins->bind_param("ii", $tournament_id, $team_id);
            $ins->execute();
        }
    }

    $saved = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Tournament</title>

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
    border: 1px solid #3a3a3a; 
    color: #fff; 
    transition: all 0.3s ease;
}
.btn:hover { 
    background-color: #2a2a2e; 
    border-color: #fff; 
    transform: translateY(-2px); 
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}
.card { 
    background-color: #1a1a1d; 
    border-radius: 15px;
}
.form-label { 
    color: #fff; 
}
.form-control { 
    background-color: #2a2a2e; 
    color: #fff; 
    border: 1px solid #444; 
}
.form-control:focus { 
    background-color: #2a2a2e; 
    color: #fff; 
    border-color: #fff; 
    box-shadow: none; 
}
.form-check-input {
    background-color: #2a2a2e;
    border: 1px solid #555;
}
.form-check-input:checked {
    background-color: #fff;
    border-color: #fff;
}
.popup {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #1f1f23;
    padding: 16px 24px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.8);
    font-weight: 500;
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

<a href="tournaments.php" class="btn mb-4">&larr; Back</a>

<h2>Edit Tournament</h2>

<div class="card p-4">
<form method="POST">

    <div class="mb-3">
        <label class="form-label">Tournament Name</label>
        <input type="text" name="TournamentName" class="form-control"
               value="<?php echo htmlspecialchars($tournament['TournamentName']); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Game</label>
        <select name="GameID" class="form-control">
            <option value="">-- None --</option>
            <?php while($game = $games->fetch_assoc()): ?>
                <option value="<?php echo $game['GameID']; ?>"
                    <?php if($tournament['GameID'] == $game['GameID']) echo 'selected'; ?>>
                    <?php echo $game['Title']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="StartDate" class="form-control"
               value="<?php echo $tournament['StartDate']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">End Date</label>
        <input type="date" name="EndDate" class="form-control"
               value="<?php echo $tournament['EndDate']; ?>" required>
    </div>

    <div class="mb-4">
        <label class="form-label">Participating Teams</label>
        <div class="row">
            <?php while($team = $teams->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="teams[]"
                               value="<?php echo $team['TeamID']; ?>"
                               id="team_<?php echo $team['TeamID']; ?>"
                               <?php if(in_array($team['TeamID'], $selectedTeams)) echo 'checked'; ?>>
                        <label class="form-check-label text-white"
                               for="team_<?php echo $team['TeamID']; ?>">
                            <?php echo $team['TeamName']; ?>
                        </label>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn">Save Changes</button>
    </div>

</form>
</div>

<?php if(isset($saved)): ?>
<div class="popup show" id="popup">Tournament updated successfully!</div>
<?php endif; ?>

</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('popup');
    if(popup){
        setTimeout(() => popup.classList.remove('show'), 3000);
    }
});
</script>

</body>
</html>

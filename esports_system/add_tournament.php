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
if($role != 'admin') {
    echo "<p class='text-center mt-5'>Access denied!</p>";
    exit();
}

/* FETCH TEAMS */
$teams = $conn->query("SELECT TeamID, TeamName FROM team ORDER BY TeamName");

/* HANDLE FORM */
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['TournamentName'];
    $location = $_POST['Location'];
    $start = $_POST['StartDate'];
    $end = $_POST['EndDate'];
    $gameid = $_POST['GameID'] ?: NULL;

    $stmt = $conn->prepare("
        INSERT INTO tournament 
        (TournamentName, Location, StartDate, EndDate, GameID) 
        VALUES (?,?,?,?,?)
    ");
    $stmt->bind_param("ssssi", $name, $location, $start, $end, $gameid);
    $stmt->execute();

    $tournament_id = $stmt->insert_id;

    /* INSERT SELECTED TEAMS */
    if (!empty($_POST['teams'])) {
        $team_stmt = $conn->prepare("
            INSERT INTO teamtournament (TournamentID, TeamID)
            VALUES (?,?)
        ");

        foreach ($_POST['teams'] as $team_id) {
            $team_stmt->bind_param("ii", $tournament_id, $team_id);
            $team_stmt->execute();
        }
    }

    $saved = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Tournament - Esports System</title>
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

    <div class="mb-4">
        <a href="tournaments.php" class="btn">&larr; Back to Tournaments</a>
    </div>

    <h2>Add Tournament</h2>
    <div class="card mt-3">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Tournament Name</label>
                <input type="text" name="TournamentName" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="Location" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="StartDate" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="EndDate" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Game</label>
                <select name="GameID" class="form-control">
                    <option value="">-- None --</option>
                    <?php
                        $games = $conn->query("SELECT GameID, Title FROM game ORDER BY Title");
                        while($game = $games->fetch_assoc()):
                    ?>
                    <option value="<?php echo $game['GameID']; ?>">
                        <?php echo $game['Title']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- PARTICIPATING TEAMS -->
            <div class="mb-3">
                <label class="form-label">Participating Teams</label>
                <div class="row">
                    <?php while($team = $teams->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    name="teams[]" 
                                    value="<?php echo $team['TeamID']; ?>"
                                    id="team_<?php echo $team['TeamID']; ?>"
                                >
                                <label class="form-check-label text-white" for="team_<?php echo $team['TeamID']; ?>">
                                    <?php echo $team['TeamName']; ?>
                                </label>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn">Add Tournament</button>
            </div>

        </form>

        <?php if(isset($saved) && $saved): ?>
        <div class="popup show">
            <p>Tournament added successfully!</p>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const popup = document.querySelector('.popup');
    if(popup){
        setTimeout(() => { popup.classList.remove('show'); }, 3000);
    }
});
</script>

</body>
</html>

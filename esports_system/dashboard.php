<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$players_count = $conn->query("SELECT COUNT(*) as total FROM player")->fetch_assoc()['total'];
$teams_count = $conn->query("SELECT COUNT(*) as total FROM team")->fetch_assoc()['total'];
$games_count = $conn->query("SELECT COUNT(*) as total FROM game")->fetch_assoc()['total'];
$tournaments_count = $conn->query("SELECT COUNT(*) as total FROM tournament")->fetch_assoc()['total'];

$teams = $conn->query("SELECT * FROM team ORDER BY TeamName");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Esports System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
    body {
    background-color: #0e0e10;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    transition: all 0.5s ease, color 0.5s ease;
}

.navbar {
    box-shadow: 0 4px 20px rgba(0,0,0,0.8);
    transition: box-shadow 0.5s ease;
}

h2, h3 {
    font-family: 'Orbitron', sans-serif;
    letter-spacing: 1px;
    transition: color 0.5s ease;
}

.stats-card {
    border-radius: 14px;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
    padding: 22px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.5s ease, box-shadow 0.5s ease, all 0.5s ease, color 0.5s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 35px rgba(108,99,255,0.4);
}

.bg-players { background: linear-gradient(135deg, #00b4ff, #005eff); }
.bg-teams { background: linear-gradient(135deg, #00ff9c, #00b368); }
.bg-games { background: linear-gradient(135deg, #ffcc00, #b38f00); }
.bg-tournaments { background: linear-gradient(135deg, #ff4d4d, #b30000); }

.team-card {
    height: 260px;
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    background-size: cover;
    background-position: center;
    box-shadow: 0 0 25px rgba(0,0,0,0.7);
    transition: transform 0.5s ease, box-shadow 0.5s ease;
}

.team-card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 50px rgba(108,99,255,0.4);
}

.team-overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0));
    padding: 18px;
    text-align: center;
    transition: all 0.5s ease, opacity 0.5s ease;
}

.team-overlay h5 {
    font-family: 'Orbitron', sans-serif;
    margin-bottom: 5px;
    transition: transform 0.5s ease, color 0.5s ease;
}

.team-overlay p {
    font-size: 0.9rem;
    opacity: 0.85;
    transition: opacity 0.5s ease, color 0.5s ease;
}

.team-card:hover .team-overlay h5,
.team-card:hover .team-overlay p {
    transform: translateY(-2px);
}

a, a:hover {
    color: #ffffff;
    text-decoration: none;
    transition: color 0.3s ease;
}

.btn {
    background-color: #1f1f23;
    border: 1px solid #3a3a3a;
    color: #ffffff;
    font-weight: 500;
    transition: all 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.btn:hover {
    background-color: #2a2a2e;
    border-color: #ffffff;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 0 20px rgba(108,99,255,0.4);
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Esports System</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>

<div class="row mt-4 g-3">
    <div class="col-md-3">
        <a href="players.php" style="text-decoration:none;">
            <div class="stats-card bg-players">
                <h3><?php echo $players_count; ?></h3>
                <p>Players</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="teams.php" style="text-decoration:none;">
            <div class="stats-card bg-teams">
                <h3><?php echo $teams_count; ?></h3>
                <p>Teams</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="games.php" style="text-decoration:none;">
        <div class="stats-card bg-games">
            <h3><?php echo $games_count; ?></h3>
            <p>Games</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="tournaments.php" style="text-decoration:none;">
            <div class="stats-card bg-tournaments">
                <h3><?php echo $tournaments_count; ?></h3>
                <p>Tournaments</p>
            </div>
        </a>
    </div>
</div>

    <h3 class="mt-5 mb-3">Teams</h3>
    <div class="row g-3">
        <?php while($team = $teams->fetch_assoc()) { 
            $logo_file = "images/" . $team['TeamName'] . ".png";
            $logo_file_url = file_exists($logo_file) ? str_replace(' ', '%20', $logo_file) : "";
        ?>
        <div class="col-md-3">
            <a href="team.php?id=<?php echo $team['TeamID']; ?>" style="text-decoration:none;">
                <div class="team-card" <?php if($logo_file_url) echo "style='background-image: url(\"$logo_file_url\");'"; ?>>
                    <div class="team-overlay">
                        <h5><?php echo $team['TeamName']; ?></h5>
                        <p class="mb-0">Region: <?php echo $team['Region']; ?></p>
                        <button class="btn btn-primary btn-sm mt-2">View Team</button>
                    </div>
                </div>
            </a>
        </div>
        <?php } ?>
    </div>

</div>

</body>
</html>

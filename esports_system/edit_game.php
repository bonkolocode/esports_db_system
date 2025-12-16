<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include "db.php";

$user_stmt=$conn->prepare("SELECT * FROM users WHERE username=?");
$user_stmt->bind_param("s", $_SESSION['user']);
$user_stmt->execute();
$user=$user_stmt->get_result()->fetch_assoc();

$role=$user['role'];
if($role==='visitor'){
    echo "<p class='text-center mt-5'>You do not have permission to access this page.</p>";
    exit();
}

if(!isset($_GET['id'])){
    echo "Game not specified!";
    exit();
}
$game_id = $_GET['id'];

$stmt=$conn->prepare("SELECT * FROM game WHERE GameID=?");
$stmt->bind_param("i",$game_id);
$stmt->execute();
$game=$stmt->get_result()->fetch_assoc();

if(!$game){
    echo "Game not found!";
    exit();
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = $_POST['Title'];
    $genre = $_POST['Genre'];
    $year  = $_POST['ReleaseYear'];

    $stmt=$conn->prepare("
        UPDATE game 
        SET Title=?, Genre=?, ReleaseYear=? 
        WHERE GameID=?
    ");
    $stmt->bind_param("ssii",$title,$genre,$year,$game_id);
    $stmt->execute();

    $saved=true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Game - Esports System</title>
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
    <a href="games.php" class="btn mb-4">&larr; Back to Games</a>

    <h2>Edit Game</h2>
    <div class="card p-4">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Game Title</label>
                <input type="text" name="Title" class="form-control" required
                       value="<?php echo htmlspecialchars($game['Title']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Genre</label>
                <input type="text" name="Genre" class="form-control" required
                       value="<?php echo htmlspecialchars($game['Genre']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Release Year</label>
                <input type="number" name="ReleaseYear" class="form-control" required
                       value="<?php echo htmlspecialchars($game['ReleaseYear']); ?>">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>

        <?php if(isset($saved) && $saved): ?>
        <div class="popup" id="popup">
            <p>Game details saved successfully!</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded',()=>{
    const popup=document.getElementById('popup');
    if(popup){
        popup.classList.add('show');
        setTimeout(()=>{popup.classList.remove('show');},3000);
    }
});
</script>

</body>
</html>

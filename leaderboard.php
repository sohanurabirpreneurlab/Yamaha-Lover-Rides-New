<?php
// ---- Input validation ----
$name      = $_GET['name']      ?? '';
$phone     = $_GET['phone']     ?? '';
$currentId = $_GET['currentid'] ?? '';

// ---- Safe URL build ----
$isLocalRequest = in_array($_SERVER['HTTP_HOST'] ?? '', ['127.0.0.1:8080', 'localhost:8080', '127.0.0.1', 'localhost'], true);
$baseGameUrl = $isLocalRequest
    ? '/game/index.php'
    : 'https://play.gamehobe.com/YamahaLoveRides/game/index.php';
$url = $baseGameUrl . "?name=" . urlencode($name) . "&number=" . urlencode($phone);

// ---- Database connection ----
$scores = [];
$scoresall = [];

try {
    $db = new PDO(
        'mysql:host=localhost;dbname=serverpeace_yamaha;charset=utf8',
        'serverpeace_yamaha',
        '@#yamaha..//1234#@',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $stmt = $db->query("SELECT id, name, score FROM yamaha_loverides ORDER BY score DESC");
    $scores = $stmt->fetchAll();

    $stmtTop = $db->query(
        "SELECT name, score FROM yamaha_loverides ORDER BY score DESC LIMIT 5"
    );
    $scoresall = $stmtTop->fetchAll();
} catch (PDOException $ex) {
    // Allow local preview without the production database.
}

// ---- Find current player rank safely ----
$myrank  = null;
$myscore = null;
$myname  = null;

foreach ($scores as $index => $row) {
    if ((string)$row['id'] === (string)$currentId) {
        $myrank  = $index + 1;
        $myscore = $row['score'];
        $myname  = $row['name'];
        break;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Yamaha Love Rides</title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <style>
        body{
            margin:0;
            background:#222;
            height:100vh;
            font-family:'Montserrat',sans-serif;
            font-weight:100;
            text-align:center;
        }
        .lead_main{
            background:url('assets/images/Asset 7.png') center/contain no-repeat;
            height:100vh;
            width:100%;
        }
        .lead_main span{ position:relative; top:35%; }
        .btn-secondary{
            font-weight:800;
            color:#000;
            background:#fff;
            border-color:#fff;
        }
        .btn-toolbar{
            margin-top:10px;
            justify-content:center;
        }
        .btn_num{ width:30px; }
        .btn_name{ width:215px; }
        .btn_score{ width:90px; }
        .btm_logo img{ width:50%; margin-top:60px; }
    </style>
</head>

<body>
<div class="container d-flex justify-content-center">
    <div class="lead_main d-flex justify-content-center">
        <span>

        <?php $i = 1; foreach ($scoresall as $row): ?>
            <div class="btn-toolbar">
                <div class="btn-group">
                    <button class="btn btn-secondary btn_num"><?= $i++; ?></button>
                    <button class="btn btn-secondary btn_name"><?= htmlspecialchars($row['name']); ?></button>
                    <button class="btn btn-secondary btn_score"><?= (int)$row['score']; ?></button>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if ($myrank !== null): ?>
            <!-- optional personal rank display -->
            <!--
            <div class="btn-toolbar">
                <button class="btn btn-secondary">
                    My Rank: <?= $myrank ?><br>
                    My Score: <?= $myscore ?>
                </button>
            </div>
            -->
        <?php endif; ?>

        <br>
        <div class="btm_logo">
            <a href="<?= $url; ?>">
                <button class="btn btn-secondary">Play Again</button>
            </a>
        </div>

        </span>
    </div>
</div>
</body>
</html>

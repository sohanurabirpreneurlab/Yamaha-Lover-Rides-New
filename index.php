<?php
// ---------------- DB CONNECTION ----------------
$leaderboard = [];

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

  $stmt = $db->query(
    "SELECT name, score FROM yamaha_loverides ORDER BY score DESC LIMIT 10"
  );
  $leaderboard = $stmt->fetchAll();
} catch (PDOException $e) {
  // Allow the homepage to render locally even when the production DB is unavailable.
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Yamaha 7 Years Celebration</title>

  <link rel="icon" type="image/x-icon" href="assets/images/Favicon.png">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/gh/twbs/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --yamaha-red: #e10600;
      --card-bg: rgba(0, 0, 0, .88);
      --row-bg: #ffffff;
    }

    html,
    body {
      height: 100%;
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background:
        radial-gradient(circle at 20% 10%, rgba(225, 6, 0, .35), rgba(0, 0, 0, 0) 55%),
        linear-gradient(180deg, #050505, #0a0a0a);
    }

    .stage {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      width: min(1100px, 100%);
    }

    @media(max-width:900px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }

    .card-shell {
      height: 680px;
      border-radius: 20px;
      background: var(--card-bg);
      box-shadow:
        0 30px 80px rgba(0, 0, 0, .65),
        0 0 60px rgba(225, 6, 0, .25);
      padding: 28px 26px;
      display: flex;
      flex-direction: column;
    }

    .logo {
      text-align: center;
      margin-bottom: 22px;
    }

    .logo img {
      max-width: 250px;
    }

    label {
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1.5px;
      margin-bottom: 6px;
    }

    input {
      height: 48px;
      border-radius: 12px;
      border: none;
      padding: 0 16px;
      font-weight: 600;
    }

    .play-area {
      margin-top: 50px;
      padding-bottom: 32px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }

    .play-btn {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      border: 3px solid #fff;
      background: radial-gradient(circle, #ff2a2a, #7a0000);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      animation: pulse 2.2s infinite;
    }

    .play-btn i {
      color: #fff;
      font-size: 34px;
    }

    @keyframes pulse {
      0% {
        transform: scale(1)
      }

      50% {
        transform: scale(1.06)
      }

      100% {
        transform: scale(1)
      }
    }

    /* -------- Leaderboard -------- */

    .leaderboard-header {
      color: #fff;
      font-weight: 800;
      font-size: 20px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .leaderboard-list {
      flex: 1;
      overflow-y: auto;
      padding-right: 6px;
    }

    .leaderboard-list::-webkit-scrollbar {
      width: 6px;
    }

    .leaderboard-list::-webkit-scrollbar-thumb {
      background: #e10600;
      border-radius: 10px;
    }

    .leader-row {
      display: grid;
      grid-template-columns: 40px 1fr 90px;
      align-items: center;
      background: var(--row-bg);
      border-radius: 10px;
      padding: 10px 14px;
      margin-bottom: 10px;
      font-weight: 700;
      font-size: 14px;
    }

    .leader-rank {
      font-weight: 800;
    }

    .leader-name {
      text-align: left;
    }

    .leader-score {
      text-align: right;
    }
  </style>

  <script>
    function submitGame() {
      document.getElementById("gameForm").submit();
    }
  </script>
</head>

<body>
  <div class="stage">
    <div class="grid">

      <!-- ================= GAME LOGIN ================= -->
      <div class="card-shell">
        <form id="gameForm" action="game/index.php" method="get">
          <div class="logo">
            <img src="assets/images/Asset 1.png" alt="Yamaha">
          </div>

          <label>NAME</label>
          <input type="text" name="name" required maxlength="23" class="w-100 mb-3">

          <label>PHONE NUMBER</label>
          <input type="text" name="number" required maxlength="11" class="w-100">

          <div class="play-area">
            <div class="play-btn" onclick="submitGame()">
              <i class="fa-solid fa-play"></i>
            </div>
            <div class="text-white fw-bold mt-2">PLAY</div>
          </div>
        </form>
      </div>

      <!-- ================= LEADERBOARD ================= -->
      <div class="card-shell">
        <div class="leaderboard-header">🏆 Leaderboard</div>

        <div class="leaderboard-list">
          <?php if (!empty($leaderboard)): ?>
            <?php $i = 1;
            foreach ($leaderboard as $row): ?>

              <?php
              $class = '';
              $badge = '';

              if ($i === 1) {
                $class = 'top-1';
                $badge = '🥇';
              } elseif ($i === 2) {
                $class = 'top-2';
                $badge = '🥈';
              } elseif ($i === 3) {
                $class = 'top-3';
                $badge = '🥉';
              }
              ?>

              <div class="leader-row <?= $class ?>">
                <div class="leader-rank">
                  <?= $badge ?: $i ?>
                </div>

                <div class="leader-name">
                  <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                </div>

                <div class="leader-score">
                  <?= (int)$row['score']; ?>
                </div>
              </div>

            <?php $i++;
            endforeach; ?>
          <?php else: ?>
            <p class="text-white text-center mt-4">No scores yet</p>
          <?php endif; ?>
        </div>
      </div>



    </div>
  </div>
</body>

</html>

<?php
$isLocalRequest = in_array($_SERVER['HTTP_HOST'] ?? '', ['127.0.0.1:8080', 'localhost:8080', '127.0.0.1', 'localhost'], true);

if (!empty($_GET['name']) && !empty($_GET['number'])) {

    $name  = $_GET['name'];
    $phone = $_GET['number'];

    if (strlen($phone) != 11) {
        $redirectUrl = $isLocalRequest ? '/' : 'https://play.gamehobe.com/YamahaLoveRides';
        echo "<script>
            alert('Please Provide a Valid Phone Number!!!');
            window.location = " . json_encode($redirectUrl) . ";
        </script>";
        exit;
    }
} else {
    header('Location: ' . ($isLocalRequest ? '/' : 'https://play.gamehobe.com/YamahaLoveRides'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<title>Yamaha Love Rides</title>

<link rel="icon" type="image/x-icon" href="assets/favicon.png">

<meta name="title" content="Yamaha Love Rides">
<meta name="keywords" content="yamaha, racing, bike, game, speed">

<!-- Open Graph -->
<meta property="og:title" content="Yamaha Love Rides">
<meta property="og:site_name" content="Yamaha Love Rides">

<!-- Normalize + Game CSS -->
<link rel="stylesheet" href="css/normalize.css">
<link rel="stylesheet" href="css/main.css">

<!-- Modernizr -->
<script src="js/vendor/modernizr-2.6.2.min.js"></script>

<!-- ✅ Google Analytics 4 ONLY -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DL6XG0XSYS"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-DL6XG0XSYS');
</script>
</head>

<body>

<!-- Loader -->
<div id="mainLoader">
    <img src="assets/loader.png" alt="Loading"><br>
    <span>0</span>
</div>

<!-- Hidden user data -->
<input type="hidden" id="name" value="<?php echo htmlspecialchars($name); ?>">
<input type="hidden" id="phone" value="<?php echo htmlspecialchars($phone); ?>">


<div id="mainHolder">

    <!-- Unsupported browser -->
    <div id="notSupportHolder">
        <div class="notSupport">
            YOUR BROWSER ISN'T SUPPORTED.<br>
            PLEASE UPDATE YOUR BROWSER
        </div>
    </div>

    <!-- Rotate notice -->
    <div id="rotateHolder">
        <div class="mobileRotate">
            <div class="rotateImg">
                <img src="assets/rotate.png" alt="Rotate">
            </div>
            <div class="rotateDesc">
                Rotate your device <br>to portrait
            </div>
        </div>
    </div>

    <!-- Game canvas -->
    <div id="canvasHolder">
        <canvas id="gameCanvas" width="768" height="1024"></canvas>
    </div>

</div>

<!-- ✅ Single, latest jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Game dependencies (KEEP AS IS) -->
<script src="js/vendor/detectmobilebrowser.js"></script>
<script src="js/vendor/createjs.min.js"></script>
<script src="js/vendor/TweenMax.min.js"></script>

<!-- Game logic -->
<script src="js/plugins.js"></script>
<script src="js/sound.js"></script>
<script src="js/canvas.js"></script>
<script src="js/game.js"></script>
 
<script src="js/mobile.js"></script>
<script src="js/main.js"></script>
<script src="js/loader.js"></script>
<script src="js/init.js"></script>

<script>
document.addEventListener('contextmenu', e => e.preventDefault());
</script>


</body>
</html>

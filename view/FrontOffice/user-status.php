<?php
session_start();
require_once __DIR__ . '/../../controller/config.php';

$username = $_SESSION['pending_username'] ?? null;
if (!$username) {
    header('Location: login.php');
    exit;
}

$pendingFile  = __DIR__ . '/../../controller/pending/' . $username . '.json';
$approvedFile = __DIR__ . '/../../controller/approved/' . $username . '.json';
$refusedDir   = __DIR__ . '/../../controller/refused/';

if (file_exists($approvedFile)) {
    header('Location: user-dashboard.html');
    exit;
}

if (!file_exists($pendingFile)) {
    unset($_SESSION['pending_username']);
    header('Location: login.php');
    exit;
}

$data = json_decode(file_get_contents($pendingFile), true);
$createdAt = filemtime($pendingFile);
$remaining = 48 * 3600 - (time() - $createdAt);

if ($remaining <= 0) {
    // Auto-refus
    if (!is_dir($refusedDir)) mkdir($refusedDir, 0777, true);
    rename($pendingFile, $refusedDir . $username . '.json');
    unset($_SESSION['pending_username']);
    header('Location: login.php?refused=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>En attente de validation - PerfRan</title>
    <style>
        body {font-family:Arial;background:#f4f4f4;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;}
        .box {background:#fff;padding:40px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);text-align:center;max-width:500px;}
        .timer {font-size:3em;font-weight:bold;color:#e67e22;margin:20px 0;}
        .name {font-size:1.5em;margin:15px 0;color:#333;}
    </style>
</head>
<body>
<div class="box">
    <h1 class="name">Bonjour <?= htmlspecialchars($data['firstName'] . ' ' . $data['lastName']) ?> !</h1>
    <p>Votre compte est <strong style="color:orange;">en attente de validation</strong> par l'administrateur.</p>
    <div class="timer" id="timer">
        <?= sprintf("%02d:%02d:%02d", floor($remaining/3600), floor(($remaining%3600)/60), $remaining%60) ?>
    </div>
    <p>Temps restant avant refus automatique</p>
</div>

<script>
let time = <?= $remaining ?>;
const timer = document.getElementById('timer');
setInterval(() => {
    if (time <= 0) {
        location.reload();
        return;
    }
    const h = String(Math.floor(time / 3600)).padStart(2, '0');
    const m = String(Math.floor((time % 3600) / 60)).padStart(2, '0');
    const s = String(time % 60).padStart(2, '0');
    timer.textContent = h + ':' + m + ':' + s;
    time--;
}, 1000);
</script>
</body>
</html>
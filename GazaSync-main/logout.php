<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="2;url=login.php">
    <title>تسجيل الخروج | Gaza Sync</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:"Tajawal",sans-serif;color:#17211e;background:radial-gradient(circle at 15% 10%,rgba(216,155,72,.12),transparent 28%),linear-gradient(135deg,#edf3ef,#f8faf9)}
        .card{width:min(420px,calc(100% - 32px));text-align:center;padding:42px 28px;border:1px solid rgba(18,61,53,.08);border-radius:24px;background:rgba(255,255,255,.96);box-shadow:0 24px 70px rgba(30,64,54,.12)}
        .icon{width:76px;height:76px;margin:0 auto 20px;border-radius:22px;display:block;object-fit:cover;background:#fff;box-shadow:0 10px 24px rgba(18,61,53,.10)}
        h1{margin:0 0 8px;font-size:28px}.card p{margin:0;color:#66756f;line-height:1.8}.progress{height:5px;margin-top:24px;border-radius:99px;background:#e7eeea;overflow:hidden}.progress::after{content:"";display:block;height:100%;width:100%;background:#123d35;border-radius:99px;animation:close 2s linear}@keyframes close{from{width:100%}to{width:0}}
    </style>
<link rel="stylesheet" href="assets/modern-dashboard.css?v=20261215">
<script src="assets/preferences.js?v=20261215" defer></script>
</head>
<body>
    <main class="card">
        <img class="icon" src="assets/logo.jpg" alt="Gaza Sync">
        <h1>تم تسجيل خروجك بأمان</h1>
        <p>جارٍ نقلك إلى صفحة تسجيل الدخول...</p>
        <div class="progress"></div>
    </main>
    <script>setTimeout(() => { window.location.replace('login.php'); }, 1800);</script>
</body>
</html>

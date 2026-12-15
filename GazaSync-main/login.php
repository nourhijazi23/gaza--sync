<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$error_message = '';
$success_message = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!gs_csrf_validate()) {
        $error_message = 'انتهت صلاحية الصفحة. حدّث الصفحة وحاول مرة أخرى.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error_message = 'يرجى إدخال اسم المستخدم وكلمة المرور.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $loginOk = false;

                if ($user) {
                    $storedPassword = (string)($user['password'] ?? $user['password_hash'] ?? '');
                    $bcryptOk = password_verify($password, $storedPassword);
                    $plainOk = hash_equals($storedPassword, $password);
                    $md5Ok = hash_equals($storedPassword, md5($password));
                    $loginOk = $bcryptOk || $plainOk || $md5Ok;

                    if ($loginOk && !$bcryptOk) {
                        $newHash = password_hash($password, PASSWORD_BCRYPT);
                        $up = $pdo->prepare("UPDATE users SET password = :pass WHERE id = :id");
                        $up->execute([':pass' => $newHash, ':id' => $user['id']]);
                    }
                }

                if ($user && $loginOk) {
                    session_regenerate_id(true);
                    $roleMap = [
                        'admin'=>'admin','مشرف'=>'admin','supervisor'=>'admin',
                        'supplier'=>'supplier','مورد'=>'supplier',
                        'beneficiary'=>'beneficiary','مستفيد'=>'beneficiary','user'=>'beneficiary'
                    ];
                    $normalizedRole = $roleMap[(string)($user['role'] ?? '')] ?? (string)($user['role'] ?? '');
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['user_role'] = $normalizedRole;
                    $_SESSION['username'] = $user['username'];

                    $displayName = '';
                    $knownNames = [
                        '407722859' => 'نجاح القيق',
                        '408663979' => 'نور عاطف ديب حجاري',
                        '409048972' => 'تسنيم جبر اشتيوي',
                        '901825539' => 'نور عاطف ديب حجاري'
                    ];
                    if (isset($knownNames[(string)$user['username']])) {
                        $displayName = $knownNames[(string)$user['username']];
                    }
                    try {
                        $nameStmt = $pdo->prepare("SELECT full_name FROM beneficiaries WHERE user_id=:uid OR national_id=:nid LIMIT 1");
                        $nameStmt->execute([':uid'=>$user['id'], ':nid'=>$user['username']]);
                        if ($realName = $nameStmt->fetchColumn()) {
                            $displayName = $realName;
                        }
                    } catch (Exception $e) {}
                    if ($displayName === '') {
                        foreach (['full_name', 'name', 'display_name'] as $nameColumn) {
                            if (gs_column_exists($pdo, 'users', $nameColumn)) {
                                $nameStmt = $pdo->prepare("SELECT `$nameColumn` FROM users WHERE id=:uid LIMIT 1");
                                $nameStmt->execute([':uid'=>$user['id']]);
                                $realName = $nameStmt->fetchColumn();
                                if (is_string($realName) && trim($realName) !== '') {
                                    $displayName = trim($realName);
                                    break;
                                }
                            }
                        }
                    }
                    if ($displayName === '' || preg_match('/^\d+$/u', $displayName)) {
                        $displayName = 'مستخدم';
                    }
                    $_SESSION['display_name'] = $displayName;

                    $targets = ['admin'=>'dhad.php','supplier'=>'dhbm.php','beneficiary'=>'dhbuser.php'];
                    if (isset($targets[$normalizedRole])) {
                        header('Location: '.$targets[$normalizedRole]);
                        exit();
                    }
                    $error_message = 'نوع الحساب غير معروف داخل قاعدة البيانات.';
                } else {
                    $error_message = 'اسم المستخدم غير مسجل أو كلمة المرور خاطئة.';
                }
            } catch (Exception $e) {
                $error_message = 'تعذر الاتصال بالخدمة حالياً.';
            }
        }
    }
}
$csrf_token = gs_csrf_token();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#123d35">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title>تسجيل الدخول | Gaza Sync</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/auth.css?v=20261215">
  <style>
    :root{--green:#123d35;--gold:#d89b48;--ink:#17211e;--muted:#66756f;--line:#dde6e2;--auth-bg:#eef4f1;--card-bg:#fff}
    body.dark-login{--ink:#edf5f1;--muted:#b9cac4;--line:#35544b;--auth-bg:#091711;--card-bg:#102820}
    *{box-sizing:border-box}body{margin:0;min-height:100vh;font-family:"Tajawal",sans-serif;color:var(--ink);background:#eef4f1}
    body.dark-login{background:linear-gradient(145deg,#091711,#102820)}
    .page{min-height:100vh;display:grid;grid-template-columns:1fr 1fr}.brand-panel{position:relative;overflow:hidden;background:linear-gradient(145deg,#123d35,#1e6657);color:#fff;padding:64px;display:flex;flex-direction:column;justify-content:space-between}.brand-panel::before,.brand-panel::after{content:"";position:absolute;border:1px solid rgba(255,255,255,.12);border-radius:50%}.brand-panel::before{width:520px;height:520px;left:-260px;bottom:-260px}.brand-panel::after{width:280px;height:280px;right:-140px;top:-140px}
    .brand{display:flex;align-items:center;gap:12px;font-size:22px;font-weight:800}.mark{width:58px;height:58px;border-radius:14px;display:block;object-fit:contain;background:#fff;border:1px solid rgba(18,61,53,.12);padding:4px}.brand-panel h1{font-size:clamp(42px,5vw,66px);line-height:1.12;margin:0 0 18px}.brand-panel h1 span{color:#efbf7d}.brand-panel p{font-size:18px;line-height:1.9;color:#d7e7e2;max-width:500px}.brand-note{font-size:13px;color:#bdd1ca}
    .auth{display:grid;place-items:center;padding:40px 24px}.card{width:min(440px,100%)}.card-head{margin-bottom:28px}.card-head h2{font-size:32px;margin:0 0 8px}.card-head p{margin:0;color:var(--muted)}
    .alert{border-radius:12px;padding:12px 14px;margin-bottom:16px;font-weight:700}.alert.error{background:#fff0ed;color:#9c3328}.alert.success{background:#edf8f3;color:#176347}.field{margin-bottom:17px}.field label{display:block;font-size:14px;font-weight:800;margin-bottom:8px}.field input{width:100%;border:1.5px solid var(--line);border-radius:12px;background:#fff;padding:14px;font:inherit;font-size:15px;outline:none}.field input:focus{border-color:#5c887c;box-shadow:0 0 0 4px rgba(18,61,53,.08)}
    .submit{width:100%;border:0;border-radius:12px;padding:15px;background:var(--green);color:#fff;font:800 16px "Tajawal",sans-serif;cursor:pointer;box-shadow:0 12px 24px rgba(18,61,53,.17)}.links{display:flex;justify-content:space-between;margin-top:20px}.links a{color:var(--green);text-decoration:none;font-weight:700;font-size:14px}
    .auth-tools{position:absolute;z-index:5;top:18px;left:18px;display:flex;gap:8px}.tool-btn{height:42px;min-width:42px;border:1.5px solid var(--line);border-radius:10px;background:var(--card-bg);color:var(--ink);font-family:inherit;font-weight:800;cursor:pointer;padding:0 12px;box-shadow:0 8px 20px rgba(18,61,53,.08)}body.dark-login .tool-btn{background:#15342b;border-color:#35544b;color:#edf5f1}.auth{position:relative}.auth .card{background:transparent}.field input{background:var(--card-bg);color:var(--ink)}body.dark-login .auth{background:var(--auth-bg)}body.dark-login .field input{border-color:var(--line)}body.dark-login .links a{color:#84bda9}
    @media(max-width:850px){.page{grid-template-columns:1fr}.brand-panel{min-height:230px;padding:28px}.brand-panel h1{font-size:36px;margin-top:38px}.brand-panel p{font-size:15px}.brand-note{display:none}.auth{padding:38px 20px}}
  </style>
</head>
<body>
<main class="page">
  <section class="brand-panel">
    <div class="brand"><img class="mark" src="assets/logo.jpg" alt="Gaza Sync"><span>Gaza Sync</span></div>
    <div><h1>بوابة العمل<br><span>والاستجابة.</span></h1><p>ادخل إلى لوحة الدور المناسبة وتابع العمليات والمساعدات بوضوح وأمان.</p></div>
    <div class="brand-note">نظام إدارة المساعدات والعمليات الإنسانية</div>
  </section>
  <section class="auth">
    <div class="auth-tools" aria-label="إعدادات العرض">
      <button class="tool-btn" id="loginLanguageToggle" type="button" title="تغيير اللغة" aria-label="تغيير اللغة">EN</button>
      <button class="tool-btn" id="loginThemeToggle" type="button" title="تفعيل الوضع الليلي" aria-label="تفعيل الوضع الليلي">☾</button>
    </div>
    <div class="card">
      <div class="card-head"><h2 data-i18n="title">تسجيل الدخول</h2><p data-i18n="subtitle">أدخل بيانات حسابك للمتابعة</p></div>
      <?php if ($success_message): ?><div class="alert success"><?= gs_h($success_message) ?></div><?php endif; ?>
      <?php if ($error_message): ?><div class="alert error"><?= gs_h($error_message) ?></div><?php endif; ?>
      <form method="POST" action="login.php" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= gs_h($csrf_token) ?>">
        <div class="field"><label for="username" data-i18n="usernameLabel">رقم الهوية / اسم الحساب</label><input id="username" name="username" placeholder="أدخل رقم الهوية أو اسم الحساب" value="<?= gs_h($_POST['username'] ?? '') ?>" required autofocus></div>
        <div class="field"><label for="password" data-i18n="passwordLabel">كلمة المرور</label><input id="password" name="password" type="password" placeholder="أدخل كلمة المرور" required></div>
        <button class="submit" type="submit" data-i18n="submit">تسجيل الدخول</button>
      </form>
      <div class="links"><a href="register.php" data-i18n="register">تسجيل مستفيد جديد</a><a href="FF.htm" data-i18n="home">العودة للرئيسية</a></div>
    </div>
  </section>
</main>
<script>
(function () {
  const translations = {
    ar: {
      title: "تسجيل الدخول", subtitle: "أدخل بيانات حسابك للمتابعة",
      usernameLabel: "رقم الهوية / اسم الحساب", passwordLabel: "كلمة المرور",
      submit: "تسجيل الدخول", register: "تسجيل مستفيد جديد", home: "العودة للرئيسية",
      usernamePlaceholder: "أدخل رقم الهوية أو اسم الحساب", passwordPlaceholder: "أدخل كلمة المرور"
    },
    en: {
      title: "Sign In", subtitle: "Enter your account details to continue",
      usernameLabel: "National ID / Account Name", passwordLabel: "Password",
      submit: "Sign In", register: "Register Beneficiary", home: "Back to Home",
      usernamePlaceholder: "Enter national ID or account name", passwordPlaceholder: "Enter password"
    }
  };
  let language = localStorage.getItem("gazaSyncLanguage") || "ar";
  let theme = localStorage.getItem("gazaSyncTheme") || "light";

  function applyLanguage() {
    const t = translations[language];
    document.documentElement.lang = language;
    document.documentElement.dir = language === "ar" ? "rtl" : "ltr";
    document.querySelectorAll("[data-i18n]").forEach(el => {
      const key = el.getAttribute("data-i18n");
      if (t[key]) el.textContent = t[key];
    });
    document.getElementById("username").placeholder = t.usernamePlaceholder;
    document.getElementById("password").placeholder = t.passwordPlaceholder;
    const button = document.getElementById("loginLanguageToggle");
    button.textContent = language === "ar" ? "EN" : "ع";
    button.title = language === "ar" ? "Switch to English" : "التغيير إلى العربية";
  }

  function applyTheme() {
    document.body.classList.toggle("dark-login", theme === "dark");
    const button = document.getElementById("loginThemeToggle");
    button.textContent = theme === "dark" ? "☀" : "☾";
    button.title = theme === "dark" ? "تفعيل الوضع النهاري" : "تفعيل الوضع الليلي";
    button.setAttribute("aria-label", button.title);
  }

  document.getElementById("loginLanguageToggle").addEventListener("click", function () {
    language = language === "ar" ? "en" : "ar";
    localStorage.setItem("gazaSyncLanguage", language);
    applyLanguage();
  });
  document.getElementById("loginThemeToggle").addEventListener("click", function () {
    theme = theme === "dark" ? "light" : "dark";
    localStorage.setItem("gazaSyncTheme", theme);
    applyTheme();
  });

  applyLanguage();
  applyTheme();
})();
</script>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!gs_csrf_validate()) {
        $error_msg = 'انتهت صلاحية الصفحة. حدّث الصفحة وحاول مرة أخرى.';
    } else {
        $id_number = trim($_POST['id_number'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $complaint_text = trim($_POST['complaint_text'] ?? '');

        if ($id_number === '' || $email === '' || $complaint_text === '') {
            $error_msg = 'يرجى تعبئة جميع الحقول.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = 'البريد الإلكتروني غير صحيح.';
        } elseif (!preg_match('/^[0-9]{9,14}$/', $id_number)) {
            $error_msg = 'رقم الهوية يجب أن يتكون من 9 إلى 14 رقماً.';
        } elseif (mb_strlen($complaint_text, 'UTF-8') < 10) {
            $error_msg = 'يرجى كتابة تفاصيل أوضح لا تقل عن 10 أحرف.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO complaints (id_number, email, complaint_text, status, created_at)
                     VALUES (:idn, :email, :txt, 'pending', NOW())"
                );
                $stmt->execute([
                    ':idn' => $id_number,
                    ':email' => $email,
                    ':txt' => $complaint_text
                ]);
                $success_msg = 'تم إرسال الشكوى بنجاح، وسيتم مراجعتها من قبل الفريق المختص.';
                $_POST = [];
            } catch (PDOException $e) {
                $error_msg = 'تعذر حفظ الشكوى حالياً. يرجى المحاولة مرة أخرى.';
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
    <title>تقديم شكوى | Gaza Sync</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/complaint.css?v=20261215">
    <style>
        :root{--ink:#17211e;--muted:#66756f;--green:#123d35;--gold:#d89b48;--line:#dde6e2;--surface:#fff;--bg:#eef4f1}
        *{box-sizing:border-box} body{margin:0;min-height:100vh;font-family:"Tajawal",sans-serif;color:var(--ink);background:radial-gradient(circle at 15% 10%,rgba(216,155,72,.12),transparent 28%),linear-gradient(135deg,#edf3ef,#f8faf9)}
        .page{min-height:100vh;display:grid;grid-template-columns:minmax(300px,.8fr) minmax(420px,600px);align-items:center;gap:clamp(32px,7vw,96px);max-width:1180px;margin:auto;padding:48px 24px}
        .intro{padding:24px}.brand{display:flex;align-items:center;gap:12px;color:var(--green);font-size:22px;font-weight:800;text-decoration:none}.mark{width:58px;height:58px;border-radius:14px;display:block;object-fit:cover;background:#fff;box-shadow:0 12px 30px rgba(18,61,53,.18)}
        .intro h1{font-size:clamp(38px,6vw,66px);line-height:1.08;margin:56px 0 18px}.intro h1 span{color:#b17832}.intro p{font-size:18px;line-height:1.9;color:var(--muted);max-width:480px}.steps{display:flex;gap:10px;margin-top:30px}.step{border:1px solid var(--line);background:rgba(255,255,255,.7);border-radius:12px;padding:12px 14px;font-size:13px;color:var(--muted)}
        .card{background:rgba(255,255,255,.96);border:1px solid rgba(18,61,53,.08);border-radius:28px;padding:38px;box-shadow:0 24px 70px rgba(30,64,54,.12)}
        .card-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:26px}.card-head h2{margin:0;font-size:26px}.card-head a{color:var(--muted);text-decoration:none;font-size:14px}
        .alert{border-radius:12px;padding:12px 14px;margin-bottom:16px;font-weight:700}.alert.error{background:#fff0ed;color:#9c3328}.alert.success{background:#edf8f3;color:#176347}
        .field{margin-bottom:18px}.field label{display:block;margin-bottom:8px;font-size:14px;font-weight:800}.field input,.field textarea{width:100%;border:1.5px solid var(--line);border-radius:12px;background:#fbfdfc;font:inherit;font-size:15px;color:var(--ink);padding:13px 14px;outline:none;transition:.2s}.field textarea{min-height:150px;resize:vertical}.field input:focus,.field textarea:focus{border-color:#5c887c;box-shadow:0 0 0 4px rgba(18,61,53,.08);background:#fff}
        .submit{width:100%;border:0;border-radius:12px;padding:15px;background:var(--green);color:#fff;font:800 16px "Tajawal",sans-serif;cursor:pointer;box-shadow:0 12px 24px rgba(18,61,53,.18);transition:.2s}.submit:hover{transform:translateY(-2px);background:#0d3028}
        @media(max-width:850px){.page{grid-template-columns:1fr;padding-top:28px}.intro{padding:0}.intro h1{margin:28px 0 12px}.steps{display:none}.card{padding:26px}}
        @media(max-width:480px){.page{padding:18px 12px}.card{border-radius:20px;padding:20px}.intro h1{font-size:36px}.card-head{align-items:center}}
    </style>
    <link rel="stylesheet" href="assets/modern-dashboard.css?v=20261215">
    <script src="assets/preferences.js?v=20261215" defer></script>
</head>
<body>
<main class="page">
    <section class="intro">
        <a class="brand" href="FF.htm"><img class="mark" src="assets/logo.jpg" alt="Gaza Sync"><span>Gaza Sync</span></a>
        <h1>صوتك جزء من <span>التحسين</span></h1>
        <p>أرسل ملاحظتك أو شكواك بشكل واضح وآمن. ستصل إلى الفريق المختص للمراجعة والمتابعة.</p>
        <div class="steps"><span class="step">١. أدخل بياناتك</span><span class="step">٢. وصف التفاصيل</span><span class="step">٣. إرسال آمن</span></div>
    </section>
    <section class="card">
        <div class="card-head"><h2>نموذج تقديم شكوى</h2><a href="FF.htm">العودة للرئيسية ←</a></div>
        <?php if ($success_msg): ?><div class="alert success"><?= gs_h($success_msg) ?></div><?php endif; ?>
        <?php if ($error_msg): ?><div class="alert error"><?= gs_h($error_msg) ?></div><?php endif; ?>
        <form method="POST" action="complaint.php">
            <input type="hidden" name="csrf_token" value="<?= gs_h($csrf_token) ?>">
            <div class="field"><label for="id_number">رقم الهوية</label><input id="id_number" name="id_number" inputmode="numeric" pattern="[0-9]{9,14}" maxlength="14" placeholder="مثال: 408663979" value="<?= gs_h($_POST['id_number'] ?? '') ?>" required></div>
            <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" placeholder="name@example.com" value="<?= gs_h($_POST['email'] ?? '') ?>" required></div>
            <div class="field"><label for="complaint_text">تفاصيل الشكوى</label><textarea id="complaint_text" name="complaint_text" minlength="10" placeholder="اشرح ما حدث بالتفصيل..." required><?= gs_h($_POST['complaint_text'] ?? '') ?></textarea></div>
            <button class="submit" type="submit">إرسال الشكوى</button>
        </form>
    </section>
</main>
</body>
</html>

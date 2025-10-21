<?php
session_start();
require_once("class/DBController.php");
require_once("class/User.php");

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? "");
    $username = trim($_POST['username'] ?? "");
    $email    = trim($_POST['email'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $confirm  = trim($_POST['confirm'] ?? "");

    if ($fullName === "" || $username === "" || $email === "" || $password === "" || $confirm === "") {
        $error = "جميع الحقول مطلوبة.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "صيغة البريد الإلكتروني غير صحيحة.";
    } elseif ($password !== $confirm) {
        $error = "كلمتا المرور غير متطابقتين.";
    } else {
        $db = new DBController();
        // تحقق من عدم تكرار اسم المستخدم
        $existingUser = $db->runQuery("SELECT id FROM users WHERE username = ?", "s", [$username]);
        // تحقق من عدم تكرار البريد
        $existingEmail = $db->runQuery("SELECT id FROM users WHERE email = ?", "s", [$email]);

        if (!empty($existingUser)) {
            $error = "اسم المستخدم مستخدم مسبقاً.";
        } elseif (!empty($existingEmail)) {
            $error = "البريد الإلكتروني مستخدم مسبقاً.";
        } else {
            $user = new User();
            $insertId = $user->addUser($fullName, $username, $email, $password, 'user');

// NEW: تحقق من نجاح الإنشاء بدون الاعتماد على insert_id
            $createdRow = $db->runQuery("SELECT id FROM users WHERE username = ?", "s", [$username]);
            if (!empty($createdRow)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "حدث خطأ أثناء إنشاء الحساب.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>إنشاء حساب</title>
    <link href="web/css/style.css" type="text/css" rel="stylesheet" />
    <style>
        .register-form { width: 350px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; }
        .btn-register { background-color: #2196F3; color: white; padding: 10px 15px; border: none; border-radius: 3px; cursor: pointer; width: 100%; }
        .error-message { color: red; margin-top: 10px; }
        .success-message { color: green; margin-top: 10px; }
        .back-link { margin-top: 10px; text-align: center; }
    </style>
</head>
<body>
    <h2>إنشاء حساب جديد</h2>
    <div class="register-form">
        <form method="POST">
            <div class="form-group">
                <label>الاسم الكامل:</label>
                <input type="text" name="fullName" required>
            </div>
            <div class="form-group">
                <label>اسم المستخدم:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>تأكيد كلمة المرور:</label>
                <input type="password" name="confirm" required>
            </div>
            <button type="submit" class="btn-register">إنشاء حساب</button>

            <?php if (!empty($error)): ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <p class="success-message"><?php echo $success; ?></p>
            <?php endif; ?>

            <div class="back-link">
                <a href="login.php">لديك حساب؟ تسجيل الدخول</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
session_start();
require_once ("class/DBController.php");
require_once ("class/User.php");

// إذا كان المستخدم مسجل دخول بالفعل، توجيهه إلى الصفحة الرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$notice = ""; // رسالة نجاح بعد التسجيل
if (isset($_GET['registered'])) {
    $notice = "تم إنشاء الحساب بنجاح. سجّل دخولك الآن.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $user = new User();
    $result = $user->loginUser($username, $password);
    
    if (!empty($result)) {
        $_SESSION['user_id'] = $result[0]['id'];
        $_SESSION['username'] = $result[0]['username'];
        $_SESSION['role'] = $result[0]['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>تسجيل الدخول</title>
    <link href="web/css/style.css" type="text/css" rel="stylesheet" />
    <style>
        .login-form { width: 300px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; }
        .btn-login { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 3px; cursor: pointer; width: 100%; }
        .error-message { color: red; margin-top: 10px; }
        .success-message { color: green; margin-top: 10px; } /* إضافة ستايل لرسالة النجاح */
        .register-link { margin-top: 10px; text-align: center; }
    </style>
</head>
<body>
    <h2>تسجيل الدخول</h2>
    <div class="login-form">
        <form method="POST">
            <div class="form-group">
                <label>اسم المستخدم:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">دخول</button>
            <?php if (!empty($notice)): ?>
                <p class="success-message"><?php echo $notice; ?></p>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php endif; ?>
            <div class="register-link">
                <a href="register.php">ليس لديك حساب؟ إنشاء حساب</a>
            </div>
        </form>
    </div>
</body>
</html>

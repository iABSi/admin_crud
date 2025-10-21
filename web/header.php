<?php
// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$isAdmin = ($_SESSION['role'] == 'admin');
?>
<html>
<head>
<title>نظام إدارة الطلاب والحضور</title>
<link href="web/css/style.css" type="text/css" rel="stylesheet" />
</head>
<body>
    <h2>نظام إدارة الطلاب والحضور</h2>
    <div>
        <ul class="menu-list">
            <?php if ($isAdmin): ?>
                <li><a href="index.php">الطلاب</a></li>
                <li><a href="index.php?action=attendance">الحضور</a></li>
                <li><a href="index.php?action=users">المستخدمين</a></li>
            <?php else: ?>
                <li><a href="index.php?action=attendance">الحضور</a></li>
            <?php endif; ?>
            <li style="float: right;"><a href="logout.php">تسجيل الخروج (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </div>
</body>
</html>
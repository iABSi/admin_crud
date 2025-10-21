<?php require_once "web/header.php"; ?>
<form name="frmAdd" method="post" action="" id="frmAdd" onSubmit="return validate();">
    <div id="mail-status"></div>
    <div>
        <label style="padding-top: 20px;">الاسم الكامل</label>
        <span id="name-info" class="info"></span><br/>
        <input type="text" name="fullName" id="fullName" class="demoInputBox" value="<?php echo $result[0]["fullName"]; ?>">
    </div>
    <div>
        <label>اسم المستخدم</label>
        <span id="username-info" class="info"></span><br/>
        <input type="text" name="username" id="username" class="demoInputBox" value="<?php echo $result[0]["username"]; ?>" readonly>
    </div>
    <div>
        <label>البريد الإلكتروني</label>
        <span id="email-info" class="info"></span><br/>
        <input type="email" name="email" id="email" class="demoInputBox" value="<?php echo $result[0]["email"]; ?>">
    </div>
    <div>
        <label>كلمة المرور (اتركها فارغة إذا لم ترغب في تغييرها)</label>
        <span id="password-info" class="info"></span><br/>
        <input type="password" name="password" id="password" class="demoInputBox">
    </div>
    <div>
        <label>الصلاحية</label>
        <span id="role-info" class="info"></span><br/>
        <select name="role" id="role" class="demoInputBox">
            <option value="user" <?php if($result[0]["role"] == 'user') echo 'selected'; ?>>مستخدم</option>
            <option value="admin" <?php if($result[0]["role"] == 'admin') echo 'selected'; ?>>مشرف</option>
        </select>
    </div>
    <div>
        <input type="submit" name="add" id="btnSubmit" value="تحديث">
    </div>
</div>
</form>
</body>
</html>
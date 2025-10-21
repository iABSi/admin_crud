<?php require_once "web/header.php"; ?>
    <div style="text-align: right; margin: 20px 0px 10px;">
        <a id="btnAddAction" href="index.php?action=user-add"><img src="web/image/icon-add.png" />إضافة مستخدم</a>
    </div>
    <div id="toys-grid">
        <table cellpadding="10" cellspacing="1">
            <thead>
                <tr>
                    <th><strong>الاسم الكامل</strong></th>
                    <th><strong>اسم المستخدم</strong></th>
                    <th><strong>البريد الإلكتروني</strong></th>
                    <th><strong>الصلاحية</strong></th>
                    <th><strong>الإجراءات</strong></th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (! empty($result)) {
                    foreach ($result as $k => $v) {
                ?>
                <tr>
                    <td><?php echo $result[$k]["fullName"]; ?></td>
                    <td><?php echo $result[$k]["username"]; ?></td>
                    <td><?php echo $result[$k]["email"]; ?></td>
                    <td><?php echo ($result[$k]["role"] == 'admin') ? 'مشرف' : 'مستخدم'; ?></td>
                    <td>
                        <a class="btnEditAction" href="index.php?action=user-edit&id=<?php echo $result[$k]["id"]; ?>">
                            <img src="web/image/icon-edit.png" />
                        </a>
                        <a class="btnDeleteAction"
                           href="index.php?action=user-delete&id=<?php echo $result[$k]["id"]; ?>&username=<?php echo urlencode($result[$k]["username"]); ?>"
                           onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                            <img src="web/image/icon-delete.png" />
                        </a>
                    </td>
                </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
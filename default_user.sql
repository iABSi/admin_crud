-- إضافة مستخدمين جدد

-- مستخدم مشرف
INSERT INTO `users` (`fullName`, `username`, `email`, `password`, `role`) VALUES
(' admin', 'tset1', 'tset1@example.com', '12345', 'admin');

-- مستخدم عادي
INSERT INTO `users` (`fullName`, `username`, `email`, `password`, `role`) VALUES
(' user', 'tset2', 'tset2@example.com', '12345', 'user');
<?php 
require_once ("DBController.php");
class User {
    private $db_handle;
    
    function __construct() {
        $this->db_handle = new DBController();
    }
    
    function addUser($fullName, $username, $email, $password, $role = 'user') {
        // تم إزالة تشفير كلمة المرور
        $query = "INSERT INTO users (fullName, username, email, password, role) VALUES (?, ?, ?, ?, ?)";
        $paramType = "sssss";
        $paramValue = array(
            $fullName,
            $username,
            $email,
            $password,
            $role
        );
        
        $insertId = $this->db_handle->insert($query, $paramType, $paramValue);
        return $insertId;
    }
    
    function loginUser($username, $password) {
        // تم إزالة تشفير كلمة المرور
        $query = "SELECT * FROM users WHERE username = ? AND password = ?";
        $paramType = "ss";
        $paramValue = array($username, $password);
        
        $userInfo = $this->db_handle->runQuery($query, $paramType, $paramValue);
        return $userInfo;
    }
    
    function getAllUsers() {
        $query = "SELECT * FROM users";
        $userList = $this->db_handle->runBaseQuery($query);
        return $userList;
    }
    
    function getUserById($userId) {
        $query = "SELECT * FROM users WHERE id = ?";
        $paramType = "i";
        $paramValue = array($userId);
        
        $userInfo = $this->db_handle->runQuery($query, $paramType, $paramValue);
        return $userInfo;
    }
    
    function updateUser($userId, $fullName, $email, $role) {
        $query = "UPDATE users SET fullName = ?, email = ?, role = ? WHERE id = ?";
        $paramType = "sssi";
        $paramValue = array(
            $fullName,
            $email,
            $role,
            $userId
        );
        
        $this->db_handle->update($query, $paramType, $paramValue);
    }
    
    function deleteUser($userId) {
        if ($userId <= 0) {
            return;
        }
        $query = "DELETE FROM users WHERE id = ?";
        $paramType = "i";
        $paramValue = array($userId);
        $this->db_handle->update($query, $paramType, $paramValue);
    }

    // NEW: حذف مستخدم بالاسم عند الحاجة
    function deleteUserByUsername($username) {
        $query = "DELETE FROM users WHERE username = ?";
        $paramType = "s";
        $paramValue = array($username);
        $this->db_handle->update($query, $paramType, $paramValue);
    }
    
    function updatePassword($userId, $password) {
        // تم الإبقاء على كلمة المرور بدون تشفير حسب التعديلات السابقة
        $query = "UPDATE users SET password = ? WHERE id = ?";
        $paramType = "si";
        $paramValue = array($password, $userId);
        $this->db_handle->update($query, $paramType, $paramValue);
    }

    function updateUserByUsername($username, $fullName, $email, $role) {
        $query = "UPDATE users SET fullName = ?, email = ?, role = ? WHERE username = ?";
        $paramType = "ssss";
        $paramValue = array($fullName, $email, $role, $username);
        $this->db_handle->update($query, $paramType, $paramValue);
    }

    function updatePasswordByUsername($username, $password) {
        // كلمة المرور بدون تشفير حسب الإعداد الحالي
        $query = "UPDATE users SET password = ? WHERE username = ?";
        $paramType = "ss";
        $paramValue = array($password, $username);
        $this->db_handle->update($query, $paramType, $paramValue);
    }
}
?>
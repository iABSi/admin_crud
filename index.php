
<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once ("class/DBController.php");
require_once ("class/Student.php");
require_once ("class/Attendance.php");
require_once ("class/User.php");

$db_handle = new DBController();
$isAdmin = ($_SESSION['role'] == 'admin');

$action = "";
if (! empty($_GET["action"])) {
    $action = $_GET["action"];
}

// NEW: السماح للمستخدم العادي بعرض الحضور فقط ومنع أي مسارات أخرى
if (!$isAdmin) {
    if ($action !== "attendance") {
        header("Location: index.php?action=attendance");
        exit;
    }
}

switch ($action) {
    case "attendance-add":
        if (isset($_POST['add'])) {
            $attendance = new Attendance();
            
            $attendance_timestamp = strtotime($_POST["attendance_date"]);
            $attendance_date = date("Y-m-d", $attendance_timestamp);
            
            if(!empty($_POST["student_id"])) {
                $attendance->deleteAttendanceByDate($attendance_date);
                foreach($_POST["student_id"] as $k=> $student_id) {
                    $present = 0;
                    $absent = 0;
                    
                    if($_POST["attendance-$student_id"] == "present") {
                        $present = 1;
                    }
                    else if($_POST["attendance-$student_id"] == "absent") {
                        $absent = 1;
                    }
                    
                    $attendance->addAttendance($attendance_date, $student_id, $present, $absent);
                }
            }
            header("Location: index.php?action=attendance");
        }
        $student = new Student();
        $studentResult = $student->getAllStudent();
        require_once "web/attendance-add.php";
        break;
    
    case "attendance-edit":
        $attendance_date = $_GET["date"];
        $attendance = new Attendance();
        if (isset($_POST['add'])) {
            $attendance->deleteAttendanceByDate($attendance_date);
            if(!empty($_POST["student_id"])) {
                foreach($_POST["student_id"] as $k=> $student_id) {
                    $present = 0;
                    $absent = 0;
                    
                    if($_POST["attendance-$student_id"] == "present") {
                        $present = 1;
                    }
                    else if($_POST["attendance-$student_id"] == "absent") {
                        $absent = 1;
                    }
                    
                    $attendance->addAttendance($attendance_date, $student_id, $present, $absent);
                }
            }
            header("Location: index.php?action=attendance");
        }
        $student = new Student();
        $studentResult = $student->getAllStudent();
        $result = $attendance->getAttendanceByDate($attendance_date);
        require_once "web/attendance-edit.php";
        break;
    
    case "attendance-delete":
        $attendance_date = $_GET["date"];
        $attendance = new Attendance();
        $attendance->deleteAttendanceByDate($attendance_date);
        header("Location: index.php?action=attendance");
        break;
    
    case "attendance":
        $attendance = new Attendance();
        $result = $attendance->getAttendance();
        require_once "web/attendance.php";
        break;
    
    case "student-add":
        if (isset($_POST['add'])) {
            $name = $_POST['name'];
            $roll_number = $_POST['roll_number'];
            $dob = "";
            if ($_POST["dob"]) {
                $dob_timestamp = strtotime($_POST["dob"]);
                $dob = date("Y-m-d", $dob_timestamp);
            }
            $class = $_POST['class'];
            
            $student = new Student();
            $insertId = $student->addStudent($name, $roll_number, $dob, $class);
            if (empty($insertId)) {
                $response = array(
                    "message" => "Problem in Adding New Record",
                    "type" => "error"
                );
            } else {
                header("Location: index.php");
            }
        }
        require_once "web/student-add.php";
        break;
    
    case "student-edit":
        $student_id = $_GET["id"];
        $student = new Student();
        
        if (isset($_POST['add'])) {
            $name = $_POST['name'];
            $roll_number = $_POST['roll_number'];
            $dob = "";
            if ($_POST["dob"]) {
                $dob_timestamp = strtotime($_POST["dob"]);
                $dob = date("Y-m-d", $dob_timestamp);
            }
            $class = $_POST['class'];
            
            $student->editStudent($name, $roll_number, $dob, $class, $student_id);
            header("Location: index.php");
        }
        
        $result = $student->getStudentById($student_id);
        require_once "web/student-edit.php";
        break;
    
    case "student-delete":
        $student_id = $_GET["id"];
        $student = new Student();
        $student->deleteStudent($student_id);
        header("Location: index.php");
        break;
        
    case "user-add":
        if (isset($_POST['add'])) {
            $fullName = $_POST['fullName'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'];
            
            $user = new User();
            $insertId = $user->addUser($fullName, $username, $email, $password, $role);
            if (empty($insertId)) {
                $response = array(
                    "message" => "مشكلة في إضافة مستخدم جديد",
                    "type" => "error"
                );
            } else {
                header("Location: index.php?action=users");
            }
        }
        require_once "web/user-add.php";
        break;
        
    case "user-edit":
        $user_id = $_GET["id"];
        $user = new User();
        
        if (isset($_POST['add'])) {
            $fullName = $_POST['fullName'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $username = $_POST['username']; // نأخذ اسم المستخدم من النموذج (readonly)

            // تحديث بيانات المستخدم باستخدام اسم المستخدم لضمان صف واحد فقط
            $user->updateUserByUsername($username, $fullName, $email, $role);

            // تحديث كلمة المرور عند إدخالها، بالاعتماد على اسم المستخدم أيضاً
            if (isset($_POST['password']) && !empty($_POST['password'])) {
                $user->updatePasswordByUsername($username, $_POST['password']);
            }

            header("Location: index.php?action=users");
        }
        
        $result = $user->getUserById($user_id);
        require_once "web/user-edit.php";
        break;
        
    case "user-delete":
        $user_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
        $username = isset($_GET["username"]) ? $_GET["username"] : null;

        if ($isAdmin) {
            $user = new User();
            if ($user_id > 0) {
                $user->deleteUser($user_id);
            } elseif (!empty($username)) {
                $user->deleteUserByUsername($username);
            }
        }

        header("Location: index.php?action=users");
        break;
        
    case "users":
        $user = new User();
        $result = $user->getAllUsers();
        require_once "web/users.php";
        break;
    
    default:
        $student = new Student();
        $result = $student->getAllStudent();
        require_once "web/student.php";
        break;
}
?>
<?php

$url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';

switch ($url) {
    case '':
    header('Location: /attendify/login');
    exit;

case 'tes-routing':
        echo "Routing Attendify berhasil!";
        break;
 case 'login':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once 'app/controllers/AuthController.php';

        $auth = new AuthController();
        $auth->login();
    } else {
        require_once 'app/views/auth/login.php';
    }
    break;


case 'register':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once 'app/controllers/RegisterController.php';

        $controller = new RegisterController();
        $controller->register();
    } else {
        require_once 'app/config/Database.php';

        $database = new Database();
        $conn = $database->connect();

        $query = $conn->query("
            SELECT id, class_name
            FROM classes
            ORDER BY class_name ASC
        ");

        $classes = $query->fetchAll();

        require 'app/views/auth/register.php';
    }
    break;

case 'dashboard':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
        require_once 'app/controllers/AdminDashboardController.php';

        $controller = new AdminDashboardController();
        $controller->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;

    case 'logout':
    require_once 'app/controllers/LogoutController.php';

    $logout = new LogoutController();
    $logout->logout();
    break;
case 'students':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
        require_once 'app/controllers/StudentController.php';

        $student = new StudentController();
        $student->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/edit':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
        require_once 'app/controllers/StudentController.php';

        $studentController = new StudentController();
        $studentController->edit();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/update':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Metode tidak diizinkan.";
            break;
        }

        require_once 'app/controllers/StudentController.php';

        $studentController = new StudentController();
        $studentController->update();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
   
case 'student/dashboard':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/StudentDashboardController.php';
        $controller = new StudentDashboardController();
        $controller->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/profile':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/StudentProfileController.php';

        $controller = new StudentProfileController();
        $controller->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
    
case 'student/classroom':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/ClassroomController.php';
        $controller = new ClassroomController();
        $controller->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/classroom/detail':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/ClassroomController.php';
        $controller = new ClassroomController();
        $controller->detail();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/classroom/meeting':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/ClassroomController.php';
        $controller = new ClassroomController();
        $controller->meeting();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/schedules':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/ScheduleController.php';
        $controller = new ScheduleController();
        $controller->index();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;

case 'student/attend':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/AttendanceController.php';
        $controller = new AttendanceController();
        $controller->attend();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;
case 'student/attendance':
    if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
        require_once 'app/controllers/AttendanceController.php';
        $controller = new AttendanceController();
        $controller->history();
    } else {
        header('Location: /attendify/login');
        exit;
    }
    break;

    case 'student/delete':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/StudentController.php';
    $controller = new StudentController();
    $controller->delete();
    break;
    case 'classes':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ClassController.php';
    $controller = new ClassController();
    $controller->index();
    break;
    case 'class/edit':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ClassController.php';
    $controller = new ClassController();
    $controller->edit();
    break;

case 'class/update':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ClassController.php';
    $controller = new ClassController();
    $controller->update();
    break;

case 'class/delete':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ClassController.php';
    $controller = new ClassController();
    $controller->delete();
    break;
    case 'courses':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/CourseController.php';
    $controller = new CourseController();
    $controller->index();
    break;
    case 'course/edit':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/CourseController.php';
    $controller = new CourseController();
    $controller->edit();
    break;

case 'course/update':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/CourseController.php';
    $controller = new CourseController();
    $controller->update();
    break;

case 'course/delete':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/CourseController.php';
    $controller = new CourseController();
    $controller->delete();
    break;
    case 'schedules':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ScheduleAdminController.php';
    $controller = new ScheduleAdminController();
    $controller->index();
    break;
    case 'schedule/edit':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ScheduleAdminController.php';
    $controller = new ScheduleAdminController();
    $controller->edit();
    break;

case 'schedule/update':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ScheduleAdminController.php';
    $controller = new ScheduleAdminController();
    $controller->update();
    break;

case 'schedule/delete':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/ScheduleAdminController.php';
    $controller = new ScheduleAdminController();
    $controller->delete();
    break;
    case 'attendances':
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /attendify/login');
        exit;
    }

    require_once 'app/controllers/AttendanceAdminController.php';

    $controller = new AttendanceAdminController();
    $controller->index();
    break;
    case 'google/login':
    require_once 'app/controllers/GoogleAuthController.php';
    $controller = new GoogleAuthController();
    $controller->login();
    break;

case 'google/callback':
    require_once 'app/controllers/GoogleAuthController.php';
    $controller = new GoogleAuthController();
    $controller->callback();
    break;

    default:
        http_response_code(404);
        echo "Halaman tidak ditemukan.";
        break;
}
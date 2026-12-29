
<?php

require_once 'app/config/Database.php';

class AdminDashboardController
{
    public function index()
    {
        $database = new Database();
        $conn = $database->connect();

        // STATISTIK UTAMA
        $totalStudents = $conn->query("
            SELECT COUNT(*) FROM users
            WHERE role = 'student'
        ")->fetchColumn();

        $totalClasses = $conn->query("
            SELECT COUNT(*) FROM classes
        ")->fetchColumn();

        $totalCourses = $conn->query("
            SELECT COUNT(*) FROM courses
        ")->fetchColumn();

        $totalAttendances = $conn->query("
            SELECT COUNT(*) FROM attendances
        ")->fetchColumn();


$attendanceChart = $conn->query("
    SELECT
        DATE(attendance_time) AS attendance_day,
        COUNT(*) AS total
    FROM attendances
    WHERE DATE(attendance_time) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(attendance_time)
    ORDER BY attendance_day ASC
")->fetchAll(PDO::FETCH_ASSOC);


        // JADWAL KULIAH HARI INI
$todaySchedules = $conn->query("
    SELECT
        schedules.*,
        courses.course_name,
        courses.lecturer_name,
        classes.class_name
    FROM schedules
    JOIN courses ON schedules.course_id = courses.id
    JOIN classes ON schedules.class_id = classes.id
    WHERE schedules.schedule_date = CURDATE()
    ORDER BY schedules.start_time ASC
")->fetchAll(PDO::FETCH_ASSOC);

        require 'app/views/admin/dashboard.php';
    }
}
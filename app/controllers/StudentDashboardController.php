
<?php

require_once 'app/config/Database.php';

class StudentDashboardController
{
    public function index()
    {
        
        $database = new Database();
        $conn = $database->connect();

        $userId = $_SESSION['user_id'];
        $classId = $_SESSION['class_id'];
        $query = $conn->prepare("
    SELECT class_name
    FROM classes
    WHERE id = :class_id
");

$query->execute(['class_id' => $classId]);
$className = $query->fetchColumn();

        // Total jadwal mahasiswa
        $query = $conn->prepare("
            SELECT COUNT(*)
            FROM schedules
            WHERE class_id = :class_id
        ");
        $query->execute(['class_id' => $classId]);
        $totalSchedules = $query->fetchColumn();

        // Total kehadiran mahasiswa
        $query = $conn->prepare("
            SELECT COUNT(*)
            FROM attendances
            WHERE user_id = :user_id
            AND status = 'hadir'
        ");
        $query->execute(['user_id' => $userId]);
        $totalAttendances = $query->fetchColumn();
        // Total jadwal yang sudah berlangsung
$query = $conn->prepare("
    SELECT COUNT(*)
    FROM schedules
    WHERE class_id = :class_id
    AND schedule_date <= CURDATE()
");

$query->execute(['class_id' => $classId]);
$completedSchedules = $query->fetchColumn();

// Persentase kehadiran
$attendancePercentage = $completedSchedules > 0
    ? round(($totalAttendances / $completedSchedules) * 100)
    : 0;

       // Semua jadwal kuliah hari ini
$query = $conn->prepare("
    SELECT
        schedules.id,
        courses.course_name,
        courses.course_code,
        schedules.schedule_date,
        schedules.start_time,
        schedules.end_time,
        schedules.room_name
    FROM schedules
    JOIN courses ON schedules.course_id = courses.id
    WHERE schedules.class_id = :class_id
    AND schedules.schedule_date = CURDATE()
    ORDER BY schedules.start_time ASC
");

$query->execute(['class_id' => $classId]);
$todaySchedules = $query->fetchAll();
// Jadwal kuliah untuk kalender bulan ini
$query = $conn->prepare("
    SELECT
        courses.course_name,
        schedules.schedule_date
    FROM schedules
    JOIN courses ON schedules.course_id = courses.id
    WHERE schedules.class_id = :class_id
    AND MONTH(schedules.schedule_date) = MONTH(CURDATE())
    AND YEAR(schedules.schedule_date) = YEAR(CURDATE())
    ORDER BY schedules.schedule_date ASC
");

$query->execute(['class_id' => $classId]);
$calendarSchedules = $query->fetchAll();

// Daftar mata kuliah mahasiswa
$query = $conn->prepare("
    SELECT DISTINCT
        courses.id,
        courses.course_name,
        courses.course_code
    FROM schedules
    JOIN courses ON schedules.course_id = courses.id
    WHERE schedules.class_id = :class_id
    ORDER BY courses.course_name ASC
");

$query->execute(['class_id' => $classId]);
$myCourses = $query->fetchAll();

        require 'app/views/student/dashboard.php';
    }
}

<?php

require_once 'app/config/Database.php';

class ClassroomController
{
    public function index()
    {
        $database = new Database();
        $conn = $database->connect();

        $classId = $_SESSION['class_id'];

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

        require 'app/views/student/classroom.php';
    }

    public function detail()
    {
        $database = new Database();
        $conn = $database->connect();

        $courseId = $_GET['id'] ?? 0;
        $classId = $_SESSION['class_id'];

     $query = $conn->prepare("
    SELECT
        courses.id,
        courses.course_name,
        courses.course_code,
        courses.lecturer_name,
        schedules.schedule_date,
        schedules.start_time,
        schedules.end_time,
        schedules.room_name
    FROM courses
    JOIN schedules ON schedules.course_id = courses.id
    WHERE courses.id = :course_id
    AND schedules.class_id = :class_id
    LIMIT 1
");

$query->execute([
    'course_id' => $courseId,
    'class_id' => $classId
]);

$course = $query->fetch();

        if (!$course) {
            header('Location: /attendify/student/classroom');
            exit;
        }

        require 'app/views/student/classroom_detail.php';
    }
    public function meeting()
{
    $database = new Database();
    $conn = $database->connect();

    $courseId = $_GET['course_id'] ?? 0;
    $meetingNumber = $_GET['meeting'] ?? 0;
    $classId = $_SESSION['class_id'];

    $query = $conn->prepare("
        SELECT
            courses.id,
            courses.course_name,
            courses.course_code
        FROM courses
        JOIN schedules ON schedules.course_id = courses.id
        WHERE courses.id = :course_id
        AND schedules.class_id = :class_id
        LIMIT 1
    ");

    $query->execute([
        'course_id' => $courseId,
        'class_id' => $classId
    ]);

    $course = $query->fetch();

    if (!$course || $meetingNumber < 1 || $meetingNumber > 16) {
        header('Location: /attendify/student/classroom');
        exit;
    }

    $meeting = (int) $meetingNumber;

    require 'app/views/student/meeting_detail.php';
}
}
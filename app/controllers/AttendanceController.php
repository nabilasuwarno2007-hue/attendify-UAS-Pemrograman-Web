
<?php

require_once 'app/models/Attendance.php';

class AttendanceController
{
    public function attend()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /attendify/student/schedules');
            exit;
        }

        $attendance = new Attendance();

        $message = $attendance->markAttendance(
            $_SESSION['user_id'],
            $_SESSION['class_id'],
            $_POST['schedule_id']
        );

        $_SESSION['attendance_message'] = $message;

       header('Location: /attendify/student/dashboard');
       exit;
    }
    public function history()
{
    $attendance = new Attendance();

    $myAttendances = $attendance->getByUserId($_SESSION['user_id']);

    require 'app/views/student/attendance.php';
}
}

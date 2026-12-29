
<?php

require_once 'app/models/Schedule.php';

class ScheduleController
{
    public function index()
    {
        $scheduleModel = new Schedule();

        $classId = $_SESSION['class_id'] ?? null;

        $schedules = $scheduleModel->getByClassId($classId);

        require 'app/views/student/schedules.php';
    }
}

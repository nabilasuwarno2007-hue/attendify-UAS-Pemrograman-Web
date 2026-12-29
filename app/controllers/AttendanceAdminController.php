<?php

require_once 'app/models/Attendance.php';

class AttendanceAdminController
{
    public function index()
    {
        $attendanceModel = new Attendance();

        $keyword = trim($_GET['search'] ?? '');

        $limit = 5;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * $limit;

        $totalAttendances = $attendanceModel->getTotal($keyword);
        $totalPages = ceil($totalAttendances / $limit);

        $attendances = $attendanceModel->search(
            $keyword,
            $limit,
            $offset
        );

        require 'app/views/admin/attendances.php';
    }
}
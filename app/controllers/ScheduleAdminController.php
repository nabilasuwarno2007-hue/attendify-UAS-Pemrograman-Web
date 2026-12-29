<?php

require_once 'app/models/Schedule.php';
require_once 'app/models/ClassModel.php';
require_once 'app/models/Course.php';

class ScheduleAdminController
{
    public function index()
    {
        $scheduleModel = new Schedule();
        $classModel = new ClassModel();
        $courseModel = new Course();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $classId = $_POST['class_id'] ?? '';
            $courseId = $_POST['course_id'] ?? '';
            $date = $_POST['schedule_date'] ?? '';
            $startTime = $_POST['start_time'] ?? '';
            $endTime = $_POST['end_time'] ?? '';

            if (
                $classId === '' || $courseId === '' ||
                $date === '' || $startTime === '' || $endTime === ''
            ) {
                $error = 'Semua data jadwal wajib diisi.';
            } elseif ($startTime >= $endTime) {
                $error = 'Jam selesai harus setelah jam mulai.';
            } else {
                try {
                    $scheduleModel->create(
                        $classId,
                        $courseId,
                        $date,
                        $startTime,
                        $endTime
                    );

                    header('Location: /attendify/schedules');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Gagal menambahkan jadwal.';
                }
            }
        }

        $schedules = $scheduleModel->getAll();
        $classes = $classModel->getAll();
        $courses = $courseModel->getAll();

        require 'app/views/admin/schedules.php';
    }
    public function edit()
{
    $scheduleModel = new Schedule();
    $classModel = new ClassModel();
    $courseModel = new Course();

    $id = $_GET['id'] ?? null;

    if (!$id) {
        header('Location: /attendify/schedules');
        exit;
    }

    $schedule = $scheduleModel->getById($id);

    if (!$schedule) {
        header('Location: /attendify/schedules');
        exit;
    }

    $classes = $classModel->getAll();
    $courses = $courseModel->getAll();

    require 'app/views/admin/schedule_edit.php';
}

public function update()
{
    $scheduleModel = new Schedule();

    $id = $_POST['id'] ?? '';
    $classId = $_POST['class_id'] ?? '';
    $courseId = $_POST['course_id'] ?? '';
    $date = $_POST['schedule_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';

    if (
        $id === '' || $classId === '' || $courseId === '' ||
        $date === '' || $startTime === '' || $endTime === '' ||
        $startTime >= $endTime
    ) {
        die('Data jadwal tidak valid. Pastikan semua kolom terisi dan jam selesai setelah jam mulai.');
    }

    $scheduleModel->update(
        $id,
        $classId,
        $courseId,
        $date,
        $startTime,
        $endTime
    );

    header('Location: /attendify/schedules');
    exit;
}

public function delete()
{
    $scheduleModel = new Schedule();
    $id = $_POST['id'] ?? '';

    if ($id === '') {
        header('Location: /attendify/schedules');
        exit;
    }

    try {
        $scheduleModel->delete($id);
        header('Location: /attendify/schedules');
        exit;
    } catch (PDOException $e) {
        die('Jadwal tidak dapat dihapus karena sudah memiliki data absensi.');
    }
}
}
<?php

require_once 'app/models/Course.php';

class CourseController
{
    public function index()
    {
        $courseModel = new Course();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $courseName = trim($_POST['course_name'] ?? '');
            $courseCode = trim($_POST['course_code'] ?? '');

            if ($courseName === '' || $courseCode === '') {
                $error = 'Nama dan kode mata kuliah wajib diisi.';
            } else {
                try {
                    $courseModel->create($courseName, $courseCode);
                    header('Location: /attendify/courses');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Gagal menambahkan mata kuliah. Kode mungkin sudah digunakan.';
                }
            }
        }

        $courses = $courseModel->getAll();

        require 'app/views/admin/courses.php';
    }
    public function edit()
{
    $courseModel = new Course();
    $id = $_GET['id'] ?? null;

    if (!$id) {
        header('Location: /attendify/courses');
        exit;
    }

    $course = $courseModel->getById($id);

    if (!$course) {
        header('Location: /attendify/courses');
        exit;
    }

    require 'app/views/admin/course_edit.php';
}

public function update()
{
    $courseModel = new Course();

    $id = $_POST['id'] ?? null;
    $courseName = trim($_POST['course_name'] ?? '');
    $courseCode = trim($_POST['course_code'] ?? '');

    if (!$id || $courseName === '' || $courseCode === '') {
        header('Location: /attendify/courses');
        exit;
    }

    try {
        $courseModel->update($id, $courseName, $courseCode);
        header('Location: /attendify/courses');
        exit;
    } catch (PDOException $e) {
        die('Gagal memperbarui mata kuliah. Kode mungkin sudah digunakan.');
    }
}

public function delete()
{
    $courseModel = new Course();
    $id = $_POST['id'] ?? null;

    if (!$id) {
        header('Location: /attendify/courses');
        exit;
    }

    try {
        $courseModel->delete($id);
        header('Location: /attendify/courses');
        exit;
    } catch (PDOException $e) {
        die('Mata kuliah tidak dapat dihapus karena masih digunakan oleh jadwal.');
    }
}
}
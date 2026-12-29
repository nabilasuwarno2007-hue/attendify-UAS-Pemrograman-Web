<?php

require_once 'app/models/Student.php';

class StudentController
{
    public function index()
    {
        $studentModel = new Student();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $classId = $_POST['class_id'] ?? '';

            if ($name === '' || $username === '' || $password === '' || $classId === '') {
                $error = 'Semua kolom wajib diisi.';
            } else {
                try {
                    $studentModel->create($name, $username, $password, $classId);
                    header('Location: /attendify/students');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Username sudah digunakan atau data tidak valid.';
                }
            }
        }

$keyword = trim($_GET['keyword'] ?? '');

$limit = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$totalStudents = $studentModel->getTotal($keyword);
$totalPages = max(1, ceil($totalStudents / $limit));

if ($keyword !== '') {
    $students = $studentModel->search($keyword, $limit, $offset);
} else {
    $students = $studentModel->getAll($limit, $offset);
}

        $database = new Database();
        $conn = $database->connect();
        $classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC")->fetchAll();

        require 'app/views/admin/students.php';
    }

    public function edit()
    {
        $studentModel = new Student();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /attendify/students');
            exit;
        }

        $student = $studentModel->getById($id);
        $student = (array) $student;
        if (!$student) {
            header('Location: /attendify/students');
            exit;
        }

        $database = new Database();
        $conn = $database->connect();
        $classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC")->fetchAll();
        $classes = (array) $classes;

        require 'app/views/admin/student_edit.php';
    }

    public function update()
    {
        $studentModel = new Student();

        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $classId = $_POST['class_id'] ?? '';

        if (!$id || $name === '' || $username === '' || $classId === '') {
            header('Location: /attendify/students');
            exit;
        }

        try {
            $studentModel->update($id, $name, $username, $classId);
            header('Location: /attendify/students');
            exit;
        } catch (PDOException $e) {
            die('Gagal memperbarui data mahasiswa. Username mungkin sudah digunakan.');
        }
    }
    public function delete()
{
    $studentModel = new Student();
    $id = $_POST['id'] ?? null;

    if (!$id) {
        header('Location: /attendify/students');
        exit;
    }

    try {
        $studentModel->delete($id);
        header('Location: /attendify/students');
        exit;
    } catch (PDOException $e) {
        die('Mahasiswa tidak dapat dihapus karena masih memiliki riwayat absensi.');
    }
}
}

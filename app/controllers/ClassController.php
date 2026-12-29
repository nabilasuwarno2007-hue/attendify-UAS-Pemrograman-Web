<?php

require_once 'app/models/ClassModel.php';

class ClassController
{
    public function index()
    {
        $classModel = new ClassModel();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $className = trim($_POST['class_name'] ?? '');

            if ($className === '') {
                $error = 'Nama kelas wajib diisi.';
            } else {
                try {
                    $classModel->create($className);
                    header('Location: /attendify/classes');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Gagal menambahkan kelas.';
                }
            }
        }

        $classes = $classModel->getAll();

        require 'app/views/admin/classes.php';
    }

    public function edit()
    {
        $classModel = new ClassModel();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /attendify/classes');
            exit;
        }

        $class = $classModel->getById($id);

        if (!$class) {
            header('Location: /attendify/classes');
            exit;
        }

        require 'app/views/admin/class_edit.php';
    }

    public function update()
    {
        $classModel = new ClassModel();

        $id = $_POST['id'] ?? null;
        $className = trim($_POST['class_name'] ?? '');

        if (!$id || $className === '') {
            header('Location: /attendify/classes');
            exit;
        }

        try {
            $classModel->update($id, $className);
            header('Location: /attendify/classes');
            exit;
        } catch (PDOException $e) {
            die('Gagal memperbarui data kelas.');
        }
    }

    public function delete()
    {
        $classModel = new ClassModel();
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: /attendify/classes');
            exit;
        }

        try {
            $classModel->delete($id);
            header('Location: /attendify/classes');
            exit;
        } catch (PDOException $e) {
            die('Kelas tidak dapat dihapus karena masih digunakan oleh data mahasiswa atau jadwal.');
        }
    }
}
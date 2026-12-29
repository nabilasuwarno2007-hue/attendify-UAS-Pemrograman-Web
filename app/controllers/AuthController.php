<?php

require_once 'app/config/Database.php';

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $conn = $database->connect();

            $username = trim($_POST['username']);
            $password = $_POST['password'];

            $query = $conn->prepare(
                "SELECT * FROM users WHERE username = :username LIMIT 1"
            );

            $query->execute(['username' => $username]);
            $user = $query->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['class_id'] = $user['class_id'];

            if ($user['role'] === 'admin') {
                  header('Location: /attendify/dashboard');
                    } else {
                  header('Location: /attendify/student/dashboard');
            }
            exit;
            }

            $error = "Username atau password salah.";
            require 'app/views/auth/login.php';
        }
    }
}
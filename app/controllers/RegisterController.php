
<?php

require_once 'app/config/Database.php';

class RegisterController
{
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /attendify/register');
            exit;
        }

        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $classId = $_POST['class_id'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($password !== $confirmPassword) {
            die("Konfirmasi password tidak cocok.");
        }

        $database = new Database();
        $conn = $database->connect();

        $query = $conn->prepare("
            SELECT id FROM users
            WHERE username = :username OR email = :email
        ");
        $query->execute([
            'username' => $username,
            'email' => $email
        ]);

        if ($query->fetch()) {
            die("Username atau email sudah digunakan.");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = $conn->prepare("
            INSERT INTO users (name, username, email, password, role, class_id)
            VALUES (:name, :username, :email, :password, 'student', :class_id)
        ");

        $query->execute([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'class_id' => $classId
        ]);

        header('Location: /attendify/login');
        exit;
    }
}

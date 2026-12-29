<?php

require_once 'app/config/Database.php';

class StudentProfileController
{
    public function index()
    {
        $database = new Database();
        $conn = $database->connect();

        $query = $conn->prepare("
            SELECT
                users.id,
                users.name,
                users.username,
                users.role,
                users.class_id,
                classes.class_name
            FROM users
            LEFT JOIN classes ON users.class_id = classes.id
            WHERE users.id = :user_id
            LIMIT 1
        ");

        $query->execute([
            'user_id' => $_SESSION['user_id']
        ]);

        $student = $query->fetch();

        require 'app/views/student/profile.php';
    }
}
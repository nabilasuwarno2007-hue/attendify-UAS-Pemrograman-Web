<?php

require_once 'app/config/Database.php';

class Course
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll()
    {
        $query = $this->conn->prepare(
            "SELECT * FROM courses ORDER BY id DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    public function create($courseName, $courseCode)
    {
        $query = $this->conn->prepare(
            "INSERT INTO courses (course_name, course_code)
             VALUES (:course_name, :course_code)"
        );

        return $query->execute([
            'course_name' => $courseName,
            'course_code' => $courseCode
        ]);
    }
    public function getById($id)
{
    $query = $this->conn->prepare(
        "SELECT * FROM courses WHERE id = :id"
    );

    $query->execute(['id' => $id]);

    return $query->fetch();
}

public function update($id, $courseName, $courseCode)
{
    $query = $this->conn->prepare(
        "UPDATE courses
         SET course_name = :course_name, course_code = :course_code
         WHERE id = :id"
    );

    return $query->execute([
        'id' => $id,
        'course_name' => $courseName,
        'course_code' => $courseCode
    ]);
}

public function delete($id)
{
    $query = $this->conn->prepare(
        "DELETE FROM courses WHERE id = :id"
    );

    return $query->execute(['id' => $id]);
}
}
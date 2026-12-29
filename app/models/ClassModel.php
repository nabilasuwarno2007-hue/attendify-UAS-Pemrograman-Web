<?php

require_once 'app/config/Database.php';

class ClassModel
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
            "SELECT * FROM classes ORDER BY id DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    public function create($className)
    {
        $query = $this->conn->prepare(
            "INSERT INTO classes (class_name) VALUES (:class_name)"
        );

        return $query->execute([
            'class_name' => $className
        ]);
    }
    public function getById($id)
{
    $query = $this->conn->prepare(
        "SELECT * FROM classes WHERE id = :id"
    );

    $query->execute(['id' => $id]);

    return $query->fetch();
}

public function update($id, $className)
{
    $query = $this->conn->prepare(
        "UPDATE classes SET class_name = :class_name WHERE id = :id"
    );

    return $query->execute([
        'id' => $id,
        'class_name' => $className
    ]);
}

public function delete($id)
{
    $query = $this->conn->prepare(
        "DELETE FROM classes WHERE id = :id"
    );

    return $query->execute(['id' => $id]);
}
}
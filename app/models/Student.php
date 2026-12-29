
<?php

require_once 'app/config/Database.php';

class Student
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

   public function getAll($limit = 5, $offset = 0)
{
    $query = $this->conn->prepare(
        "SELECT users.*, classes.class_name
         FROM users
         LEFT JOIN classes ON users.class_id = classes.id
         WHERE users.role = 'student'
         ORDER BY users.id DESC
         LIMIT :limit OFFSET :offset"
    );

    $query->bindValue(':limit', $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', $offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}
public function search($keyword, $limit = 5, $offset = 0)
{
    $query = $this->conn->prepare(
        "SELECT users.*, classes.class_name
         FROM users
         LEFT JOIN classes ON users.class_id = classes.id
         WHERE users.role = 'student'
         AND (users.name LIKE :keyword OR users.username LIKE :keyword)
         ORDER BY users.id DESC
         LIMIT :limit OFFSET :offset"
    );

    $query->bindValue(':keyword', '%' . $keyword . '%');
    $query->bindValue(':limit', $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', $offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}
public function getTotal($keyword = '')
{
    $sql = "SELECT COUNT(*) FROM users WHERE role = 'student'";
    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (name LIKE :keyword OR username LIKE :keyword)";
        $params['keyword'] = '%' . $keyword . '%';
    }

    $query = $this->conn->prepare($sql);
    $query->execute($params);

    return $query->fetchColumn();
}
    public function create($name, $username, $password, $classId)
    {
        $query = $this->conn->prepare(
            "INSERT INTO users (name, username, password, role, class_id)
             VALUES (:name, :username, :password, 'student', :class_id)"
        );

        return $query->execute([
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'class_id' => $classId
        ]);
    }
    public function getById($id)
{
    $query = $this->conn->prepare(
        "SELECT * FROM users WHERE id = :id AND role = 'student'"
    );

    $query->execute(['id' => $id]);

    return $query->fetch();
}

public function update($id, $name, $username, $classId)
{
    $query = $this->conn->prepare(
        "UPDATE users
         SET name = :name, username = :username, class_id = :class_id
         WHERE id = :id AND role = 'student'"
    );

    return $query->execute([
        'id' => $id,
        'name' => $name,
        'username' => $username,
        'class_id' => $classId
    ]);
}
public function delete($id)
{
    $query = $this->conn->prepare(
        "DELETE FROM users WHERE id = :id AND role = 'student'"
    );

    return $query->execute(['id' => $id]);
}
}

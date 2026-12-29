
<?php

require_once 'app/config/Database.php';

class Schedule
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getByClassId($classId)
{
    $query = $this->conn->prepare("
        SELECT
            schedules.id,
            courses.course_name,
            courses.course_code,
            courses.lecturer_name,
            schedules.room_name,
            schedules.schedule_date,
            schedules.start_time,
            schedules.end_time
        FROM schedules
        JOIN courses ON schedules.course_id = courses.id
        WHERE schedules.class_id = :class_id
        ORDER BY schedules.schedule_date ASC, schedules.start_time ASC
    ");

    $query->execute(['class_id' => $classId]);

    return $query->fetchAll();
}  public function getAll()
{
    $query = $this->conn->prepare("
        SELECT
            schedules.*,
            classes.class_name,
            courses.course_name,
            courses.course_code
        FROM schedules
        JOIN classes ON schedules.class_id = classes.id
        JOIN courses ON schedules.course_id = courses.id
        ORDER BY schedules.schedule_date DESC
    ");

    $query->execute();

    return $query->fetchAll();
}

public function create($classId, $courseId, $date, $startTime, $endTime)
{
    $query = $this->conn->prepare("
        INSERT INTO schedules
        (class_id, course_id, schedule_date, start_time, end_time)
        VALUES
        (:class_id, :course_id, :schedule_date, :start_time, :end_time)
    ");

    return $query->execute([
        'class_id' => $classId,
        'course_id' => $courseId,
        'schedule_date' => $date,
        'start_time' => $startTime,
        'end_time' => $endTime
    ]);
}

public function getById($id)
{
    $query = $this->conn->prepare(
        "SELECT * FROM schedules WHERE id = :id"
    );

    $query->execute(['id' => $id]);

    return $query->fetch();
}
public function update($id, $classId, $courseId, $date, $startTime, $endTime)
{
    $query = $this->conn->prepare("
        UPDATE schedules
        SET class_id = :class_id,
            course_id = :course_id,
            schedule_date = :schedule_date,
            start_time = :start_time,
            end_time = :end_time
        WHERE id = :id
    ");

    return $query->execute([
        'id' => $id,
        'class_id' => $classId,
        'course_id' => $courseId,
        'schedule_date' => $date,
        'start_time' => $startTime,
        'end_time' => $endTime
    ]);
}

public function delete($id)
{
    $query = $this->conn->prepare(
        "DELETE FROM schedules WHERE id = :id"
    );

    return $query->execute(['id' => $id]);
}
}

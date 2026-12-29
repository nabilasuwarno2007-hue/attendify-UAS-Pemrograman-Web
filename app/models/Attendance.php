
<?php

require_once 'app/config/Database.php';

class Attendance
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getByUserId($userId)
    {
        $query = $this->conn->prepare("
            SELECT
                attendances.id,
                courses.course_name,
                schedules.schedule_date,
                schedules.start_time,
                schedules.end_time,
                attendances.status,
                attendances.attendance_time
            FROM attendances
            JOIN schedules ON attendances.schedule_id = schedules.id
            JOIN courses ON schedules.course_id = courses.id
            WHERE attendances.user_id = :user_id
            ORDER BY schedules.schedule_date DESC
        ");

        $query->execute(['user_id' => $userId]);

        return $query->fetchAll();
    }

    public function markAttendance($userId, $classId, $scheduleId)
{
    // Cek apakah mahasiswa sudah absen
    $check = $this->conn->prepare("
        SELECT id
        FROM attendances
        WHERE user_id = :user_id
        AND schedule_id = :schedule_id
    ");

    $check->execute([
        'user_id' => $userId,
        'schedule_id' => $scheduleId
    ]);

    if ($check->fetch()) {
        return "Kamu sudah melakukan absensi pada jadwal ini.";
    }

    // Cek apakah jadwal sedang berlangsung
    $query = $this->conn->prepare("
        SELECT id FROM schedules
        WHERE id = :schedule_id
        AND class_id = :class_id
        AND schedule_date = CURDATE()
        AND CURTIME() BETWEEN start_time AND end_time
    ");

    $query->execute([
        'schedule_id' => $scheduleId,
        'class_id' => $classId
    ]);

    if (!$query->fetch()) {
        return "Jadwal tidak tersedia untuk absensi.";
    }

    try {
        $insert = $this->conn->prepare("
            INSERT INTO attendances (user_id, schedule_id, status)
            VALUES (:user_id, :schedule_id, 'hadir')
        ");

        $insert->execute([
            'user_id' => $userId,
            'schedule_id' => $scheduleId
        ]);

        return "Absensi berhasil disimpan.";

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return "Kamu sudah melakukan absensi pada jadwal ini.";
        }

        throw $e;
    }
}

public function getAll()
{
    $query = $this->conn->prepare("
        SELECT
            attendances.id,
            users.name,
            users.username,
            classes.class_name,
            courses.course_name,
            schedules.schedule_date,
            schedules.start_time,
            schedules.end_time,
            attendances.status,
            attendances.attendance_time
        FROM attendances
        JOIN users ON attendances.user_id = users.id
        JOIN classes ON users.class_id = classes.id
        JOIN schedules ON attendances.schedule_id = schedules.id
        JOIN courses ON schedules.course_id = courses.id
        ORDER BY schedules.schedule_date DESC
    ");

    $query->execute();

    return $query->fetchAll();
}
public function search($keyword, $limit, $offset)
{
    $query = $this->conn->prepare("
        SELECT
            attendances.id,
            users.name,
            users.username,
            classes.class_name,
            courses.course_name,
            schedules.schedule_date,
            schedules.start_time,
            schedules.end_time,
            attendances.status,
            attendances.attendance_time
        FROM attendances
        JOIN users ON attendances.user_id = users.id
        JOIN classes ON users.class_id = classes.id
        JOIN schedules ON attendances.schedule_id = schedules.id
        JOIN courses ON schedules.course_id = courses.id
        WHERE users.name LIKE :keyword
           OR users.username LIKE :keyword
           OR classes.class_name LIKE :keyword
        ORDER BY schedules.schedule_date DESC
        LIMIT :limit OFFSET :offset
    ");

    $query->bindValue(':keyword', '%' . $keyword . '%');
    $query->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

    $query->execute();

    return $query->fetchAll();
}

public function getTotal($keyword = '')
{
    $query = $this->conn->prepare("
        SELECT COUNT(*) 
        FROM attendances
        JOIN users ON attendances.user_id = users.id
        JOIN classes ON users.class_id = classes.id
        WHERE users.name LIKE :keyword
           OR users.username LIKE :keyword
           OR classes.class_name LIKE :keyword
    ");

    $query->execute([
        'keyword' => '%' . $keyword . '%'
    ]);

    return $query->fetchColumn();
}
}

<?php
$hariIndonesia = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$schedules = $schedules ?? [];
$studentName = $_SESSION['name'] ?? 'Mahasiswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=18">
</head>
<body>

<div class="schedule-page">

    <div class="schedule-header">
        <div>
            <span class="dashboard-label">AKADEMIK MAHASISWA</span>
            <h1>Jadwal Kuliah</h1>
            <p>Informasi lengkap jadwal perkuliahan kamu.</p>
        </div>

        <a href="/attendify/student/dashboard" class="schedule-back-btn">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="schedule-welcome">
        <div>
            <h3>Halo, <?= htmlspecialchars($studentName); ?>!</h3>
            <p>Berikut daftar jadwal perkuliahan kelas kamu.</p>
        </div>

        <div class="schedule-icon">📚</div>
    </div>

    <div class="schedule-table-card">

        <div class="schedule-table-heading">
            <div>
                <h2>Daftar Jadwal Perkuliahan</h2>
                <p>Seluruh jadwal mata kuliah mahasiswa.</p>
            </div>

            <span class="schedule-total">
                <?= count($schedules); ?> Jadwal
            </span>
        </div>

        <?php if (empty($schedules)): ?>

            <div class="schedule-empty">
                <span>📭</span>
                <h3>Belum Ada Jadwal</h3>
                <p>Jadwal kuliah kamu belum tersedia.</p>
            </div>

        <?php else: ?>

            <div class="schedule-table-wrapper">
                <table class="modern-schedule-table">
                    <thead>
    <tr>
        <th>No</th>
        <th>Mata Kuliah</th>
        <th>Kode</th>
        <th>Dosen Pengampu</th>
        <th>Hari dan Tanggal</th>
        <th>Waktu Perkuliahan</th>
        <th>Ruangan</th>
    </tr>
</thead>

                    <tbody>
                        <?php foreach ($schedules as $i => $schedule): ?>

                            <?php
                            $timestamp = strtotime($schedule['schedule_date']);
                            $hari = $timestamp
                                ? ($hariIndonesia[date('l', $timestamp)] ?? date('l', $timestamp))
                                : '-';
                            $courseName = $schedule['course_name'] ?? '-';
                            $courseCode = $schedule['course_code'] ?? '-';
                            $startTime = $schedule['start_time'] ?? '--:--';
                            $endTime = $schedule['end_time'] ?? '--:--';
                            ?>

                           <tr>
    <td><?= $i + 1; ?></td>

    <td>
        <div class="schedule-course-name">
            <span class="schedule-course-icon">📖</span>
            <strong>
                <?= htmlspecialchars($schedule['course_name']); ?>
            </strong>
        </div>
    </td>

    <td>
        <span class="schedule-course-code">
            <?= htmlspecialchars($schedule['course_code']); ?>
        </span>
    </td>

    <td>
        <?= htmlspecialchars($schedule['lecturer_name'] ?? 'Belum ditentukan'); ?>
    </td>

    <td>
        <strong><?= $hari; ?></strong>
        <span class="schedule-date">
            <?= date('d-m-Y', $timestamp); ?>
        </span>
    </td>

    <td>
        <span class="schedule-time">
            <?= substr($schedule['start_time'], 0, 5); ?>
            -
            <?= substr($schedule['end_time'], 0, 5); ?>
        </span>
    </td>

    <td>
        <?= htmlspecialchars($schedule['room_name'] ?? 'Belum ditentukan'); ?>
    </td>
</tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </div>

    <div class="schedule-footer">
        <p>© <?= date('Y'); ?> Attendify. Sistem Informasi Akademik Mahasiswa.</p>
    </div>

</div>

</body>
</html>
<?php
/** @var array $course */
$activePage = 'classroom';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['course_name']); ?> - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=18">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">
        <div class="student-dashboard">

            <div class="dashboard-welcome">
                <span class="dashboard-label">RUANG KELAS</span>
                <h1><?= htmlspecialchars($course['course_name']); ?></h1>
                <p>Kode Mata Kuliah: <?= htmlspecialchars($course['course_code']); ?></p>
                <div class="course-information">

    <div class="course-info-item">
        <span>Dosen Pengampu</span>
        <strong><?= htmlspecialchars($course['lecturer_name'] ?? '-'); ?></strong>
    </div>

    <div class="course-info-item">
       <span>Hari dan Tanggal Kuliah</span>
<strong>
    <?= [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ][date('l', strtotime($course['schedule_date']))]; ?>,
    <?= date('d-m-Y', strtotime($course['schedule_date'])); ?>
</strong>
    </div>

    <div class="course-info-item">
        <span>Waktu</span>
        <strong>
            <?= date('H:i', strtotime($course['start_time'])); ?>
            -
            <?= date('H:i', strtotime($course['end_time'])); ?>
        </strong>
    </div>

    <div class="course-info-item">
        <span>Ruangan</span>
        <strong><?= htmlspecialchars($course['room_name'] ?? '-'); ?></strong>
    </div>

</div>
            </div>

            <div class="my-courses-section">

                <div class="section-heading">
                    <h2>Sesi Pembelajaran</h2>
                    <span>16 Pertemuan</span>
                </div>

                <div class="sessions-grid">

                    <?php for ($i = 1; $i <= 16; $i++): ?>
                        <a href="/attendify/student/classroom/meeting?course_id=<?= (int) $course['id']; ?>&meeting=<?= $i; ?>"
   class="session-card session-card-link">

                            <div class="session-number">
                                 Sesi <?= $i; ?>
                            </div>

                            <h3>Sesi <?= $i; ?></h3>

                            <p class="session-description">
                                Materi pembelajaran akan tersedia di sini.
                            </p>

                            <div class="session-assignment">
                                <strong> Tugas / Penugasan</strong>
                                <p>Belum ada tugas dari dosen.</p>
                            </div>

                       </a>
                       <?php endfor; ?>
                </div>

            </div>

            <div class="dashboard-footer">
                <span>Attendify © 2026</span>
                <a href="/attendify/student/classroom">Kembali ke Ruang Kelas</a>
            </div>

        </div>
    </main>

</div>

</body>
</html>
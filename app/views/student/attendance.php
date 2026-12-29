<?php
/** @var array $myAttendances */
$activePage = 'attendance';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=7">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">

        <div class="student-dashboard">

            <div class="dashboard-welcome">
                <span class="dashboard-label">STUDENT PORTAL</span>
                <h1>Riwayat Absensi</h1>
                <p>Lihat catatan kehadiran dari seluruh mata kuliahmu.</p>
            </div>

            <div class="my-courses-section">
                <div class="section-heading">
                    <h2>Riwayat Kehadiran</h2>
                    <span><?= count($myAttendances); ?> Data</span>
                </div>

                <?php if (!empty($myAttendances)): ?>

                    <div class="attendance-list">

                        <?php foreach ($myAttendances as $item): ?>
                            <div class="course-card">
                                <div class="course-icon">✓</div>

                                <div>
                                    <h3><?= htmlspecialchars($item['course_name']); ?></h3>
                                    <p>
                                        <?= date('d F Y', strtotime($item['schedule_date'])); ?>
                                        ·
                                        <?= substr($item['start_time'], 0, 5); ?>
                                        - <?= substr($item['end_time'], 0, 5); ?>
                                    </p>
                                    <p>Status:
                                        <?= htmlspecialchars(ucfirst($item['status'])); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p>Belum ada riwayat absensi.</p>

                <?php endif; ?>
            </div>

        </div>

    </main>

</div>

</body>
</html>
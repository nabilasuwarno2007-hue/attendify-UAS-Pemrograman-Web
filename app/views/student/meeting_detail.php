<?php
/** @var array $course */
/** @var int $meeting */
$activePage = 'classroom';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan <?= $meeting; ?> - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=19">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">
        <div class="student-dashboard">

            <div class="dashboard-welcome">
                <span class="dashboard-label">RUANG KELAS</span>

                <h1>Pertemuan <?= $meeting; ?></h1>

                <p>
                    <?= htmlspecialchars($course['course_name']); ?>
                    (<?= htmlspecialchars($course['course_code']); ?>)
                </p>
            </div>

            <div class="meeting-detail-grid">

                <div class="meeting-detail-card">
                    <div class="meeting-detail-icon">📖</div>

                    <h2>Materi Pembelajaran</h2>

                    <p>
                        Materi pembelajaran untuk pertemuan ini
                        belum tersedia.
                    </p>
                </div>

                <div class="meeting-detail-card">
                    <div class="meeting-detail-icon">📝</div>

                    <h2>Tugas / Penugasan</h2>

                    <p>
                        Belum ada tugas yang diberikan oleh dosen.
                    </p>
                </div>

            </div>

            <div class="dashboard-footer">
                <a href="/attendify/student/classroom/detail?id=<?= (int) $course['id']; ?>">
                    ← Kembali ke daftar pertemuan
                </a>
            </div>

        </div>
    </main>

</div>

</body>
</html>
<?php
/** @var array $myCourses */
$activePage = 'classroom';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Kelas - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=17">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">
        <div class="student-dashboard">

            <div class="dashboard-welcome">
                <span class="dashboard-label">STUDENT PORTAL</span>
                <h1>Ruang Kelas</h1>
                <p>Temukan dan kelola mata kuliah yang sedang kamu ikuti.</p>
            </div>

            <div class="my-courses-section">

                <div class="section-heading">
                    <h2>Mata Kuliah Saya</h2>
                    <span><?= count($myCourses); ?> Mata Kuliah</span>
                </div>

                <div class="courses-grid">

                    <?php foreach ($myCourses as $course): ?>
                        <a href="/attendify/student/classroom/detail?id=<?= (int) $course['id']; ?>"
                           class="course-card course-card-link">

                            <div class="course-icon">📚</div>

                            <div>
                                <h3><?= htmlspecialchars($course['course_name']); ?></h3>
                                <p><?= htmlspecialchars($course['course_code']); ?></p>
                            </div>

                        </a>
                    <?php endforeach; ?>

                    <?php if (empty($myCourses)): ?>
                        <p>Belum ada mata kuliah yang tersedia.</p>
                    <?php endif; ?>

                </div>

            </div>

            <div class="dashboard-footer">
                <span>Attendify © 2026</span>
            </div>

        </div>
    </main>

</div>

</body>
</html>
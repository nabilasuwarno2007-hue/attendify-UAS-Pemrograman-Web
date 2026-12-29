<?php
if (empty($student)) {
    echo "Data mahasiswa tidak ditemukan.";
    exit;
}

$activePage = 'profile';
$studentName = $student['name'] ?? 'Mahasiswa';
$studentUsername = $student['username'] ?? '-';
$studentClass = $student['class_name'] ?? 'Belum ditentukan';
$initial = strtoupper(substr($studentName, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=18">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">

        <div class="app-topbar">
            <div>
                <span>AKADEMIK MAHASISWA</span>
                <h2>Profil Saya</h2>
            </div>

            <a href="/attendify/logout" class="topbar-logout">
                ↪ Logout
            </a>
        </div>

        <section class="profile-page">

            <div class="profile-banner">
                <div class="profile-large-avatar">
                    <?= htmlspecialchars($initial); ?>
                </div>

                <div>
                    <h2><?= htmlspecialchars($studentName); ?></h2>
                    <p>Mahasiswa Attendify</p>
                </div>
            </div>

            <div class="profile-information">
                <h3>Informasi Pribadi</h3>

                <div class="profile-info-grid">

                    <div class="profile-info-item">
                        <span>Nama Lengkap</span>
                        <strong><?= htmlspecialchars($studentName); ?></strong>
                    </div>

                    <div class="profile-info-item">
                        <span>Username</span>
                        <strong><?= htmlspecialchars($studentUsername); ?></strong>
                    </div>

                    <div class="profile-info-item">
                        <span>Kelas</span>
                        <strong><?= htmlspecialchars($studentClass); ?></strong>
                    </div>

                    <div class="profile-info-item">
                        <span>Status Akun</span>
                        <strong>Mahasiswa</strong>
                    </div>

                </div>
            </div>

            <a href="/attendify/student/dashboard" class="profile-back-btn">
                ← Kembali ke Dashboard
            </a>

        </section>

    </main>
</div>

</body>
</html>
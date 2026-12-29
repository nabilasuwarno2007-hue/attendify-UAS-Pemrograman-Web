
<?php
/** @var int $totalStudents */
/** @var int $totalClasses */
/** @var int $totalCourses */
/** @var int $totalAttendances */
/** @var array $attendanceChart */
/** @var array $todaySchedules */

$activePage = 'dashboard';

$adminName = $_SESSION['name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=18">
</head>
<body>

<div class="student-app admin-app">

    <?php require 'app/views/layouts/admin_sidebar.php'; ?>

    <main class="student-content">

        <div class="admin-dashboard">

          <!-- TOPBAR -->
<div class="admin-topbar">

    <div>
        <span class="dashboard-label" style="color:#2563eb;">
            ADMINISTRATOR PORTAL
        </span>
        <h2>Dashboard</h2>
    </div>

    <div class="admin-topbar-actions">

        
       <div class="admin-notification-wrap">

    <button type="button" class="admin-notification"
            id="notificationButton" title="Notifikasi">
        <svg viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>
        <span class="notification-dot"></span>
    </button>

    <div class="notification-panel" id="notificationPanel" hidden>
        <h3>Notifikasi</h3>
        <p>Belum ada notifikasi baru.</p>
    </div>

</div>

        <div class="admin-profile">
            <div class="admin-avatar">
                <?= strtoupper(substr($adminName, 0, 1)); ?>
            </div>

            <div class="admin-profile-info">
                <strong><?= htmlspecialchars($adminName); ?></strong>
                <span>Administrator</span>
            </div>
        </div>

    </div>

</div>
            <!-- WELCOME -->
            <section class="admin-welcome">
                <div>
                    <span>SELAMAT DATANG DI ATTENDIFY</span>
                    <h1>Halo, <?= htmlspecialchars($adminName); ?>!</h1>
                    <p>
                        Kelola aktivitas akademik dan pantau kehadiran
                        mahasiswa dengan lebih mudah.
                    </p>
                </div>

                <div class="admin-welcome-decoration">🎓</div>
            </section>

           
<!-- STATISTIK -->
<section class="admin-stats">

    <div class="admin-stat-card">
        <div class="admin-stat-illustration student-illustration">
            <svg viewBox="0 0 100 90" fill="none">
                <circle cx="50" cy="42" r="38" fill="#EFF6FF"/>
                <circle cx="50" cy="25" r="12" fill="#F5C49A"/>
                <path d="M37 23C37 8 64 8 63 25L59 20H41L37 23Z" fill="#243B70"/>
                <path d="M27 70C27 49 38 41 50 41C62 41 73 49 73 70V77H27V70Z" fill="#2563EB"/>
                <path d="M43 44L50 54L57 44" stroke="white" stroke-width="3"/>
                <circle cx="19" cy="37" r="9" fill="#F5C49A"/>
                <path d="M9 68C9 53 14 46 20 46C27 46 31 53 31 68" fill="#60A5FA"/>
                <circle cx="80" cy="37" r="9" fill="#E9B78E"/>
                <path d="M69 68C69 53 74 46 81 46C88 46 92 53 92 68" fill="#1D4ED8"/>
            </svg>
        </div>
        <div class="admin-stat-information">
            <p>Total Mahasiswa</p>
            <h2><?= (int) $totalStudents; ?></h2>
            <small>Mahasiswa terdaftar</small>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-illustration class-illustration">
            <svg viewBox="0 0 100 90" fill="none">
                <circle cx="50" cy="45" r="39" fill="#EFF6FF"/>
                <rect x="20" y="15" width="60" height="34" rx="4" fill="#2563EB"/>
                <rect x="25" y="20" width="50" height="24" rx="2" fill="#BFDBFE"/>
                <path d="M50 49V58M37 58H63" stroke="#64748B" stroke-width="4"/>
                <path d="M15 66H85L80 73H20L15 66Z" fill="#D97706"/>
                <path d="M24 73V82M76 73V82" stroke="#64748B" stroke-width="3"/>
                <rect x="39" y="60" width="22" height="6" rx="2" fill="#1D4ED8"/>
            </svg>
        </div>
        <div class="admin-stat-information">
            <p>Total Kelas</p>
            <h2><?= (int) $totalClasses; ?></h2>
            <small>Kelas terdaftar</small>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-illustration course-illustration">
            <svg viewBox="0 0 100 90" fill="none">
                <circle cx="50" cy="45" r="39" fill="#EFF6FF"/>
                <path d="M20 20H70C75 20 79 24 79 29V39H29C24 39 20 35 20 30V20Z" fill="#2563EB"/>
                <path d="M20 20V30C20 35 24 39 29 39H79" stroke="#1D4ED8" stroke-width="3"/>
                <path d="M25 43H75C80 43 84 47 84 52V62H34C29 62 25 58 25 53V43Z" fill="#60A5FA"/>
                <path d="M25 43V53C25 58 29 62 34 62H84" stroke="#2563EB" stroke-width="3"/>
                <path d="M16 66H67C72 66 76 70 76 75V80H25C20 80 16 76 16 71V66Z" fill="#F59E0B"/>
            </svg>
        </div>
        <div class="admin-stat-information">
            <p>Total Mata Kuliah</p>
            <h2><?= (int) $totalCourses; ?></h2>
            <small>Mata kuliah tersedia</small>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-illustration attendance-illustration">
            <svg viewBox="0 0 100 90" fill="none">
                <circle cx="50" cy="45" r="39" fill="#EFF6FF"/>
                <rect x="23" y="19" width="54" height="59" rx="8" fill="#2563EB"/>
                <rect x="29" y="29" width="42" height="42" rx="4" fill="white"/>
                <path d="M36 15V25M64 15V25" stroke="#1D4ED8" stroke-width="6" stroke-linecap="round"/>
                <path d="M38 40H44M53 40H61M38 51H44" stroke="#93C5FD" stroke-width="5" stroke-linecap="round"/>
                <circle cx="66" cy="65" r="16" fill="#16A34A"/>
                <path d="M58 65L64 71L75 58" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="admin-stat-information">
            <p>Total Absensi</p>
            <h2><?= (int) $totalAttendances; ?></h2>
            <small>Data kehadiran tercatat</small>
        </div>
    </div>

</section>


            <!-- GRAFIK DAN INFORMASI -->
            <section class="admin-content-grid">

                <div class="admin-section-card">
                    <h3 class="admin-section-title">
                        Statistik Kehadiran
                    </h3>

                    <p class="admin-section-subtitle">
                        Data absensi selama 7 hari terakhir
                    </p>

                    <div id="attendance-chart"
                         style="display:flex; align-items:flex-end; gap:14px;
                         height:190px; padding:20px 5px 0;">

                        <?php
                        $chartDates = [];

                        foreach ($attendanceChart as $item) {
                            $chartDates[$item['attendance_day']] = (int) $item['total'];
                        }

                        $maxAttendance = !empty($chartDates)
                            ? max($chartDates)
                            : 0;
                        ?>

                        <?php for ($i = 6; $i >= 0; $i--): ?>
                            <?php
                            $date = date('Y-m-d', strtotime("-$i days"));
                            $total = $chartDates[$date] ?? 0;

                            $height = $maxAttendance > 0
                                ? max(5, ($total / $maxAttendance) * 130)
                                : 5;
                            ?>

                            <div style="flex:1; display:flex; flex-direction:column;
                                align-items:center; justify-content:flex-end; height:100%;">

                                <strong style="font-size:11px;color:#64748b;margin-bottom:6px;">
                                    <?= $total; ?>
                                </strong>

                                <div style="width:100%; max-width:38px;
                                    height:<?= $height; ?>px;
                                    background:linear-gradient(180deg,#60a5fa,#2563eb);
                                    border-radius:7px 7px 0 0;">
                                </div>

                                <span style="font-size:10px;color:#94a3b8;margin-top:8px;">
                                    <?= date('d/m', strtotime($date)); ?>
                                </span>

                            </div>
                        <?php endfor; ?>

                    </div>
                </div>

                <div class="admin-section-card">
                    <h3 class="admin-section-title">
                        Informasi Penting
                    </h3>

                    <p class="admin-section-subtitle">
                        Ringkasan pengelolaan akademik
                    </p>

                    <div style="background:#eff6ff;padding:18px;
                        border-radius:12px;margin-top:20px;">

                        <strong style="color:#1d4ed8;font-size:14px;">
                            📢 Panel Administrator
                        </strong>

                        <p style="font-size:12px;color:#475569;margin-top:8px;">
                            Pastikan data mahasiswa, kelas, mata kuliah,
                            dan jadwal kuliah selalu diperbarui.
                        </p>

                    </div>

                    <div style="margin-top:18px;">
                        <p style="font-size:12px;color:#64748b;">
                            Total data absensi tercatat:
                        </p>

                        <h2 style="font-size:26px;color:#1e40af;margin-top:5px;">
                            <?= (int) $totalAttendances; ?> Data
                        </h2>
                    </div>
                </div>

            </section>

            <!-- JADWAL HARI INI -->
            <section class="admin-section-card">

                <h3 class="admin-section-title">
                    Jadwal Kuliah Hari Ini
                </h3>

                <p class="admin-section-subtitle">
                    Daftar kegiatan perkuliahan berdasarkan jadwal
                </p>

                <?php if (!empty($todaySchedules)): ?>

                    <div class="admin-table-wrapper">

                        <table>
                            <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Mata Kuliah</th>
                                 <th>Dosen</th>
                                 <th>Kelas</th>
                                 <th>Waktu</th>
                             </tr>
                            </thead>

                            <tbody>
                                <?php $no = 1; ?>

                                <?php foreach ($todaySchedules as $schedule): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($schedule['course_name']); ?>
                                        </td>
                                        
                                        <td>
                                            <?= htmlspecialchars($schedule['lecturer_name'] ?? '-'); ?>
                                        </td>
                                        
                                        <td>
                                            <?= htmlspecialchars($schedule['class_name']); ?>
                                        </td>

                                        <td>
                                            <?= date('H:i', strtotime($schedule['start_time'])); ?>
                                            -
                                            <?= date('H:i', strtotime($schedule['end_time'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>

                <?php else: ?>

                    <div class="admin-empty">
                        📅 Belum ada jadwal kuliah untuk hari ini.
                    </div>

                <?php endif; ?>

            </section>

            <div class="dashboard-footer">
                <span>Attendify © 2026</span>
                <span>Administrator Dashboard</span>
            </div>

        </div>

    </main>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('notificationButton');
    const panel = document.getElementById('notificationPanel');

    button.addEventListener('click', function () {
        panel.hidden = !panel.hidden;
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.admin-notification-wrap')) {
            panel.hidden = true;
        }
    });
});
</script>
</body>
</html>

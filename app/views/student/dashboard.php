<?php
/** @var int $totalSchedules */
/** @var int $totalAttendances */
/** @var string $className */
/** @var array $calendarSchedules */
/** @var int $attendancePercentage */
/** @var int $completedSchedules */
/** @var array $todaySchedules */

$activePage = 'dashboard';

$monthNames = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
];

$currentMonth = (int) date('n');
$currentYear = (int) date('Y');
$totalDays = (int) date('t');
$firstDay = (int) date('N');

$scheduledDates = [];

foreach ($calendarSchedules as $schedule) {
    $scheduledDates[] = date('j', strtotime($schedule['schedule_date']));
}

$attendancePercentage = min(100, max(0, (int) $attendancePercentage));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Attendify</title>
   <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=17">
</head>
<body>

<div class="student-app">

    <?php require 'app/views/layouts/student_sidebar.php'; ?>

    <main class="student-content">
        <?php if (isset($_SESSION['attendance_message'])): ?>

    <?php
    $message = $_SESSION['attendance_message'];

    $notificationClass = str_contains($message, 'berhasil')
        ? 'success'
        : (str_contains($message, 'sudah') ? 'warning' : 'error');
    ?>

    <div class="attendance-notification <?= $notificationClass; ?>">
        <?= htmlspecialchars($message); ?>
    </div>

    <?php unset($_SESSION['attendance_message']); ?>

<?php endif; ?>

<!-- TOP HEADER -->
<div class="app-topbar">

    <div class="profile-topbar">
        <div class="profile-avatar">
            <?= strtoupper(substr($_SESSION['name'] ?? 'M', 0, 1)); ?>
        </div>

        <div class="profile-details">
            <strong><?= htmlspecialchars($_SESSION['name'] ?? 'Mahasiswa'); ?></strong>
            <span>Mahasiswa · <?= htmlspecialchars($className); ?></span>
        </div>
    </div>

<div class="topbar-actions">

    <div class="topbar-date">
        <span>📅</span>
        <?= date('d') . ' ' . $monthNames[$currentMonth] . ' ' . $currentYear; ?>
    </div>

    <a href="/attendify/logout" class="topbar-logout">
        ↪ Logout
    </a>

</div>


</div>
            <!-- WELCOME -->
            <section class="dashboard-welcome">
                <div>
                    <span class="dashboard-label">WELCOME TO ATTENDIFY</span>
                    <h1>Halo, <?= htmlspecialchars($_SESSION['name']); ?>! 👋</h1>
                    <p>Selamat datang kembali di portal akademikmu.</p>
                    <div class="welcome-class">
                        🎓 Mahasiswa <?= htmlspecialchars($className); ?>
                    </div>
                </div>

                <div class="welcome-decoration">🎓</div>
            </section>

            <!-- CALENDAR AND ATTENDANCE -->
            <section class="dashboard-main-grid">

                <div class="calendar-section">
                    <div class="calendar-header">
                        <div>
                            <h2>Kalender Akademik</h2>
                            <p><?= $monthNames[$currentMonth]; ?> <?= $currentYear; ?></p>
                        </div>
                        <span class="calendar-badge">Jadwal Kuliah</span>
                    </div>

                    <div class="calendar-grid">

                        <?php
                        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

                        foreach ($days as $day):
                        ?>
                            <div class="calendar-day-name"><?= $day; ?></div>
                        <?php endforeach; ?>

                        <?php for ($i = 1; $i < $firstDay; $i++): ?>
                            <div class="calendar-date empty"></div>
                        <?php endfor; ?>

                        <?php for ($day = 1; $day <= $totalDays; $day++): ?>
                            <?php
                            $isToday = $day == (int) date('j');
                            $hasSchedule = in_array((string) $day, $scheduledDates);
                            ?>

                            <div class="calendar-date
                                <?= $isToday ? 'today' : ''; ?>
                                <?= $hasSchedule ? 'has-schedule' : ''; ?>">

                                <?= $day; ?>

                                <?php if ($hasSchedule): ?>
                                    <span class="calendar-dot"></span>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>

                    </div>

                    <div class="calendar-legend">
                        <span><i class="today-dot"></i> Hari ini</span>
                        <span><i class="schedule-dot"></i> Ada jadwal</span>
                    </div>
                </div>

                <div class="attendance-summary">
                    <div class="attendance-summary-header">
                        <div>
                            <span class="dashboard-label">STATISTIK</span>
                            <h2>Ringkasan Kehadiran</h2>
                            <p>Rekap kehadiran perkuliahanmu.</p>
                        </div>
                    </div>

                    <div
                        class="attendance-circle"
                        style="--attendance-percentage: <?= $attendancePercentage; ?>%">
                        <div>
                            <strong><?= $attendancePercentage; ?>%</strong>
                            <span>Kehadiran</span>
                        </div>
                    </div>

                    <div class="attendance-progress">
                        <div
                            class="attendance-progress-fill"
                            style="width: <?= $attendancePercentage; ?>%">
                        </div>
                    </div>

                    <div class="attendance-summary-footer">
                        <span><?= (int) $totalAttendances; ?> kali hadir</span>
                        <span><?= (int) $completedSchedules; ?> jadwal berlangsung</span>
                    </div>
                </div>

            </section>

            <!-- TODAY SCHEDULE -->
            <section class="next-schedule">
                <div class="section-heading">
                    <div>
                        <span class="dashboard-label">AKTIVITAS AKADEMIK</span>
                        <h2>Jadwal Kuliah Hari Ini</h2>
                        <p>Informasi perkuliahan yang berlangsung hari ini.</p>
                    </div>
                    <a href="/attendify/student/schedules">Lihat semua →</a>
                </div>

                <?php if (!empty($todaySchedules)): ?>

                    <div class="today-schedules-grid">

                        <?php foreach ($todaySchedules as $schedule): ?>

                            <div class="today-schedule-card">
                                <div class="schedule-card-icon">📖</div>

                                <h3>
                                    <?= htmlspecialchars($schedule['course_name']); ?>
                                </h3>

                                <p>
                                    📅 <?= date('d-m-Y', strtotime($schedule['schedule_date'])); ?>
                                </p>

                                <p>
                                    🕒 <?= substr($schedule['start_time'], 0, 5); ?>
                                    - <?= substr($schedule['end_time'], 0, 5); ?>
                                </p>

                                <p>
                                    📍 <?= htmlspecialchars($schedule['room_name'] ?? '-'); ?>
                                </p>
                                <form action="/attendify/student/attend" method="POST">
    <input
        type="hidden"
        name="schedule_id"
        value="<?= (int) $schedule['id']; ?>"
    >

    <button type="submit" class="btn-attend">
        ✓ Absen Sekarang
    </button>
</form>
                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="dashboard-empty">
                        <span>📭</span>
                        <h3>Tidak ada jadwal hari ini</h3>
                        <p>Belum ada perkuliahan yang dijadwalkan untuk hari ini.</p>
                    </div>

                <?php endif; ?>
            </section>

        
            <!-- ANNOUNCEMENT -->
            <section class="dashboard-announcement">
                <div class="announcement-icon">📢</div>
                <div>
                    <span class="dashboard-label">INFORMASI</span>
                    <h3>Selamat datang di Attendify!</h3>
                    <p>
                        Pantau jadwal perkuliahan dan kehadiranmu secara rutin
                        melalui portal mahasiswa Attendify.
                    </p>
                </div>
            </section>

            <footer class="dashboard-footer">
                <span>Attendify © <?= date('Y'); ?></span>
                <span>Student Academic Portal</span>
            </footer>

        </div>
    </main>

</div>

</body>
</html>
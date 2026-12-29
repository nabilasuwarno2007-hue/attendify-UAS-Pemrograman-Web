<?php
/** @var array $schedules */
/** @var array $classes */
/** @var array $courses */
/** @var string $error */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=11">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Data Jadwal Kuliah</h1>
    <p>Kelola jadwal perkuliahan berdasarkan kelas dan mata kuliah.</p>

    <p style="margin-top: 20px;">
        <a href="/attendify/dashboard">← Kembali ke Dashboard</a>
    </p>

    <h3 style="margin-top: 30px;">Tambah Jadwal</h3>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="/attendify/schedules" class="student-form">
        <label>Kelas</label>
        <select name="class_id" required>
            <option value="">Pilih Kelas</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['id']; ?>">
                    <?= htmlspecialchars($class['class_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Mata Kuliah</label>
        <select name="course_id" required>
            <option value="">Pilih Mata Kuliah</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id']; ?>">
                    <?= htmlspecialchars($course['course_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="schedule_date" required>

        <label>Jam Mulai</label>
        <input type="time" name="start_time" required>

        <label>Jam Selesai</label>
        <input type="time" name="end_time" required>

        <button type="submit">Tambah Jadwal</button>
    </form>


<h3 style="margin-top: 35px;">Daftar Jadwal Per Kelas</h3>

<?php foreach ($classes as $class): ?>
    <?php
    $classSchedules = array_filter($schedules, function ($schedule) use ($class) {
        return $schedule['class_name'] === $class['class_name'];
    });
    ?>

    <section class="schedule-class-group">

        <div class="schedule-class-heading">
            <div>
                <span class="dashboard-label">KELOMPOK KELAS</span>
                <h3><?= htmlspecialchars($class['class_name']); ?></h3>
            </div>
            <span class="schedule-count">
                <?= count($classSchedules); ?> Jadwal
            </span>
        </div>

        <?php if (!empty($classSchedules)): ?>

            <div class="schedule-table-wrapper">
                <table>
                    <tr>
                        <th>No</th>
                        <th>Mata Kuliah</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>

                    <?php $no = 1; ?>
                    <?php foreach ($classSchedules as $schedule): ?>
                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($schedule['course_name']); ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($schedule['schedule_date'])); ?>
                            </td>

                            <td>
                                <?= date('H:i', strtotime($schedule['start_time'])); ?>
                                -
                                <?= date('H:i', strtotime($schedule['end_time'])); ?>
                            </td>

                            <td>
                                <a href="/attendify/schedule/edit?id=<?= $schedule['id']; ?>"
                                   class="btn">Edit</a>

                                <form method="POST"
                                      action="/attendify/schedule/delete"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $schedule['id']; ?>">

                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </div>

        <?php else: ?>

            <p class="schedule-empty">
                Belum ada jadwal untuk kelas ini.
            </p>

        <?php endif; ?>

    </section>

<?php endforeach; ?>

</main>

</body>
</html>
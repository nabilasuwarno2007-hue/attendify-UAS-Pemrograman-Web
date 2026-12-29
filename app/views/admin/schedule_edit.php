<?php
/** @var array $schedule */
/** @var array $classes */
/** @var array $courses */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=12">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Edit Jadwal Kuliah</h1>
    <p>Perbarui informasi jadwal perkuliahan.</p>

    <form method="POST" action="/attendify/schedule/update" class="student-form">
        <input type="hidden" name="id" value="<?= $schedule['id']; ?>">

        <label>Kelas</label>
        <select name="class_id" required>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['id']; ?>"
                    <?= $class['id'] == $schedule['class_id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($class['class_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Mata Kuliah</label>
        <select name="course_id" required>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['id']; ?>"
                    <?= $course['id'] == $schedule['course_id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($course['course_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="schedule_date"
               value="<?= htmlspecialchars($schedule['schedule_date']); ?>" required>

        <label>Jam Mulai</label>
        <input type="time" name="start_time"
               value="<?= htmlspecialchars(substr($schedule['start_time'], 0, 5)); ?>" required>

        <label>Jam Selesai</label>
        <input type="time" name="end_time"
               value="<?= htmlspecialchars(substr($schedule['end_time'], 0, 5)); ?>" required>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="/attendify/schedules">← Kembali ke Data Jadwal</a></p>
</main>

</body>
</html>
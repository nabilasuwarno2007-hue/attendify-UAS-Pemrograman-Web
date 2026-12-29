```php
<?php
/** @var array $attendances */
/** @var string $keyword */
/** @var int $page */
/** @var int $totalPages */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=14">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Data Absensi Mahasiswa</h1>
    <p>Riwayat kehadiran seluruh mahasiswa.</p>

    <p style="margin-top: 20px;">
        <a href="/attendify/dashboard">← Kembali ke Dashboard</a>
    </p>

    <h3 style="margin-top: 30px;">Daftar Absensi</h3>

    <form method="GET" action="/attendify/attendances"
          style="margin: 20px 0;">
        <input
            type="text"
            name="search"
            placeholder="Cari nama, username, atau kelas..."
            value="<?= htmlspecialchars($keyword); ?>"
        >
        <button type="submit">Cari</button>
        <a href="/attendify/attendances" class="btn">Reset</a>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Mahasiswa</th>
            <th>Username</th>
            <th>Kelas</th>
            <th>Mata Kuliah</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
            <th>Waktu Absensi</th>
        </tr>

        <?php if (!empty($attendances)): ?>
            <?php foreach ($attendances as $index => $attendance): ?>
                <tr>
                    <td><?= ($page - 1) * 5 + $index + 1; ?></td>
                    <td><?= htmlspecialchars($attendance['name']); ?></td>
                    <td><?= htmlspecialchars($attendance['username']); ?></td>
                    <td><?= htmlspecialchars($attendance['class_name']); ?></td>
                    <td><?= htmlspecialchars($attendance['course_name']); ?></td>
                    <td><?= date('d-m-Y', strtotime($attendance['schedule_date'])); ?></td>
                    <td>
                        <?= date('H:i', strtotime($attendance['start_time'])); ?>
                        -
                        <?= date('H:i', strtotime($attendance['end_time'])); ?>
                    </td>
                    <td><?= htmlspecialchars(ucfirst($attendance['status'])); ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($attendance['attendance_time'])); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">Belum ada data absensi.</td>
            </tr>
        <?php endif; ?>
    </table>

    <?php if ($totalPages > 1): ?>
        <div style="margin-top: 20px;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a
                    href="/attendify/attendances?search=<?= urlencode($keyword); ?>&page=<?= $i; ?>"
                    class="btn"
                    style="<?= $page == $i ? 'background:#333;' : ''; ?>"
                >
                    <?= $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

</main>

</body>
</html>
```
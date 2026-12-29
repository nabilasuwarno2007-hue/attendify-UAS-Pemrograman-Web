<?php
/** @var array $courses */
/** @var string $error */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=9">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Data Mata Kuliah</h1>
    <p>Kelola daftar mata kuliah.</p>

    <p style="margin-top: 20px;">
        <a href="/attendify/dashboard">← Kembali ke Dashboard</a>
    </p>

    <h3 style="margin-top: 30px;">Tambah Mata Kuliah</h3>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="/attendify/courses" class="student-form">
        <label>Nama Mata Kuliah</label>
        <input type="text" name="course_name"
               placeholder="Contoh: Pemrograman Web" required>

        <label>Kode Mata Kuliah</label>
        <input type="text" name="course_code"
               placeholder="Contoh: PW" required>

        <button type="submit">Tambah Mata Kuliah</button>
    </form>

    <h3 style="margin-top: 35px;">Daftar Mata Kuliah</h3>

    <table>
    <tr>
        <th>No</th>
        <th>Nama Mata Kuliah</th>
        <th>Kode</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $index => $course): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= htmlspecialchars($course['course_name']); ?></td>
                <td><?= htmlspecialchars($course['course_code']); ?></td>
                <td>
                    <a href="/attendify/course/edit?id=<?= $course['id']; ?>"
                       class="btn">Edit</a>

                    <form method="POST" action="/attendify/course/delete"
                          style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?');">
                        <input type="hidden" name="id"
                               value="<?= $course['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Belum ada data mata kuliah.</td>
        </tr>
    <?php endif; ?>
</table>
</main>

</body>
</html>
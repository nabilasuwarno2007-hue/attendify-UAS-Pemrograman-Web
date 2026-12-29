<?php
/** @var array $classes */
/** @var string $error */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=7">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Data Kelas</h1>
    <p>Kelola daftar kelas mahasiswa.</p>

    <p style="margin-top: 20px;">
        <a href="/attendify/dashboard">← Kembali ke Dashboard</a>
    </p>

    <h3 style="margin-top: 30px;">Tambah Kelas</h3>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="/attendify/classes" class="student-form">
        <label>Nama Kelas</label>
        <input type="text" name="class_name"
               placeholder="Contoh: TI-3C" required>

        <button type="submit">Tambah Kelas</button>
    </form>

    <h3 style="margin-top: 35px;">Daftar Kelas</h3>

    <table>
    <tr>
        <th>No</th>
        <th>Nama Kelas</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($classes)): ?>
        <?php foreach ($classes as $index => $class): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= htmlspecialchars($class['class_name']); ?></td>
                <td>
                    <a href="/attendify/class/edit?id=<?= $class['id']; ?>"
                       class="btn">Edit</a>

                    <form method="POST" action="/attendify/class/delete"
                          style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus kelas ini?');">
                        <input type="hidden" name="id"
                               value="<?= $class['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">Belum ada data kelas.</td>
        </tr>
    <?php endif; ?>
</table>
</main>

</body>
</html>
<?php
/** @var array $students */
/** @var array $classes */
/** @var string $error */
/** @var string $keyword */
/** @var int $page */
/** @var int $totalPages */
?>
<?php
if (!isset($classes, $students, $error)) {
    header('Location: /attendify/students');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=5">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">

    <h1>Data Mahasiswa</h1>
    <p>Kelola akun mahasiswa yang terdaftar di Attendify.</p>

    <p style="margin-top: 20px;">
        <a href="/attendify/dashboard">← Kembali ke Dashboard</a>
    </p>

    <h3 style="margin-top: 30px;">Tambah Mahasiswa</h3>

    <?php if (!empty($error)): ?>
        <p class="success-message" style="background:#fff0f0;color:#b42318;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/attendify/students" class="student-form">

        <label>Nama Mahasiswa</label>
        <input type="text" name="name" placeholder="Masukkan nama mahasiswa" required>

        <label>Username</label>
        <input type="text" name="username" placeholder="Buat username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Buat password" required>

        <label>Kelas</label>
        <select name="class_id" required>
            <option value="">Pilih Kelas</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['id']; ?>">
                    <?= htmlspecialchars($class['class_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Tambah Mahasiswa</button>

    </form>

    <h3 style="margin-top: 40px;">Daftar Mahasiswa</h3>
    <form method="GET" action="/attendify/students" style="margin: 20px 0;">
    <input
        type="text"
        name="keyword"
        placeholder="Cari nama atau username mahasiswa..."
        value="<?= htmlspecialchars($keyword ?? ''); ?>"
    >
    <button type="submit">Cari</button>
    <a href="/attendify/students">Reset</a>
</form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($students)): ?>
            <?php foreach ($students as $index => $student): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= htmlspecialchars($student['name']); ?></td>
                    <td><?= htmlspecialchars($student['username']); ?></td>
                    <td><?= htmlspecialchars($student['class_name'] ?? '-'); ?></td>
                 <td>
    <a href="/attendify/student/edit?id=<?= $student['id']; ?>">Edit</a>

    <form method="POST" action="/attendify/student/delete"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?');">

        <input type="hidden" name="id" value="<?= $student['id']; ?>">

        <button type="submit">Hapus</button>
    </form>
</td>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Belum ada data mahasiswa.</td>
            </tr>
        <?php endif; ?>
    </table>
<div style="margin-top: 25px; text-align: center;">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a
            href="/attendify/students?page=<?= $i; ?>&keyword=<?= urlencode($keyword ?? ''); ?>"
            style="
                display: inline-block;
                padding: 8px 14px;
                margin: 3px;
                background: <?= $page == $i ? '#183b66' : '#e8eef6'; ?>;
                color: <?= $page == $i ? 'white' : '#183b66'; ?>;
                border-radius: 6px;
                text-decoration: none;
            "
        >
            <?= $i; ?>
        </a>
    <?php endfor; ?>
</div>
</main>

</body>
</html>

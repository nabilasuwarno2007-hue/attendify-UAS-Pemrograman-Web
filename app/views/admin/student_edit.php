<?php
/** @var array $student */
/** @var array $classes */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=6">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Edit Mahasiswa</h1>
    <p>Perbarui informasi akun mahasiswa.</p>

    <form method="POST" action="/attendify/student/update" class="student-form">

        <input type="hidden" name="id" value="<?= $student['id']; ?>">

        <label>Nama Mahasiswa</label>
        <input type="text" name="name"
            value="<?= htmlspecialchars($student['name']); ?>" required>

        <label>Username</label>
        <input type="text" name="username"
            value="<?= htmlspecialchars($student['username']); ?>" required>

        <label>Kelas</label>
        <select name="class_id" required>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['id']; ?>"
                    <?= $student['class_id'] == $class['id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($class['class_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="/attendify/students">← Kembali ke Data Mahasiswa</a></p>
</main>

</body>
</html>
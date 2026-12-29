<?php
/** @var array $class */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=8">
</head>
<body>
    <header>
        <h2>Attendify</h2>
        <p>Administrator Portal</p>
    </header>

    <main class="container">
        <h1>Edit Kelas</h1>
        <p>Perbarui nama kelas.</p>

        <form method="POST" action="/attendify/class/update" class="student-form">
            <input type="hidden" name="id" value="<?= $class['id']; ?>">

            <label>Nama Kelas</label>
            <input type="text" name="class_name"
                   value="<?= htmlspecialchars($class['class_name']); ?>" required>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <p><a href="/attendify/classes">← Kembali ke Data Kelas</a></p>
    </main>
</body>
</html>
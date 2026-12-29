<?php
/** @var array $course */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=10">
</head>
<body>

<header>
    <h2>Attendify</h2>
    <p>Administrator Portal</p>
</header>

<main class="container">
    <h1>Edit Mata Kuliah</h1>
    <p>Perbarui informasi mata kuliah.</p>

    <form method="POST" action="/attendify/course/update" class="student-form">
        <input type="hidden" name="id" value="<?= $course['id']; ?>">

        <label>Nama Mata Kuliah</label>
        <input type="text" name="course_name"
               value="<?= htmlspecialchars($course['course_name']); ?>" required>

        <label>Kode Mata Kuliah</label>
        <input type="text" name="course_code"
               value="<?= htmlspecialchars($course['course_code']); ?>" required>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="/attendify/courses">← Kembali ke Data Mata Kuliah</a></p>
</main>

</body>
</html>
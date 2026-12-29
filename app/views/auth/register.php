
<?php
/** @var array $classes */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=16">
</head>
<body>

    <div class="login-container">

        <div class="login-brand">
            <div class="attendify-logo">A</div>
            <h1>Attendify</h1>
            <p>Student Attendance Management System</p>
        </div>

        <h2>Create Account!</h2>
        <p>Silakan daftarkan akun mahasiswa Anda</p>

        <form action="/attendify/register" method="POST">

            <label>Nama Lengkap</label>
            <input
                type="text"
                name="name"
                placeholder="Masukkan nama lengkap"
                required
            >

            <label>Username / NIM</label>
            <input
                type="text"
                name="username"
                placeholder="Masukkan username atau NIM"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Masukkan email aktif"
                required
            >

            <label>Kelas</label>
            <select name="class_id" required>
                <option value="">Pilih kelas</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?= $class['id']; ?>">
                        <?= htmlspecialchars($class['class_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Buat password"
                required
            >

            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="confirm_password"
                placeholder="Ulangi password"
                required
            >

            <button type="submit">Daftar Sekarang</button>

        </form>

        <p class="auth-switch">
            Sudah punya akun?
            <a href="/attendify/login">Login sekarang</a>
        </p>

    </div>

</body>
</html>

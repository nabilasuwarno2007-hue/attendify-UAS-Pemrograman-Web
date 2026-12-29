<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Attendify</title>
    <link rel="stylesheet" href="/attendify/public/assets/css/style.css?v=16">
</head>
<body>

    <div class="login-container">

       <div class="login-brand">
    <div class="attendify-logo">
        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 23L32 10L60 23L32 36L4 23Z" fill="#1e40af"/>
            <path d="M17 30V42C17 42 24 49 32 49C40 49 47 42 47 42V30L32 37L17 30Z" fill="#2563eb"/>
            <path d="M58 24V43" stroke="#1e40af" stroke-width="3" stroke-linecap="round"/>
            <circle cx="58" cy="46" r="3" fill="#f59e0b"/>
        </svg>
    </div>
    <h1>Attendify</h1>
    <p>Student Attendance Management System</p>
</div>
        <h2>Welcome Back!</h2>
        <p>Silakan masuk ke akun Anda</p>

        <form action="/attendify/login" method="POST">
            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>
        </form>
<p class="auth-switch">
    Belum punya akun?
    <a href="/attendify/register">Daftar sekarang</a>
</p>
        <div class="login-divider">
            <span>ATAU</span>
        </div>

        <a href="/attendify/google/login" class="google-login">
            <img
                src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                alt="Google"
            >
            Login dengan Google
        </a>

    </div>

</body>
</html>
